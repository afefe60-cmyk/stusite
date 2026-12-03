<?php

declare(strict_types=1);

final class StuPassController extends Controller
{
    public function index(): void
    {
        if (Session::get('stu_pass_student_id') !== null) {
            $this->redirect('/stu-pass/card');
        }

        $this->render('stu-pass/login', [
            'message' => Session::flash('stu_pass_message'),
            'error' => Session::flash('stu_pass_error'),
        ]);
    }

    public function login(): void
    {
        $this->validateCsrf();

        $studentNumber = strtoupper(trim($this->input('student_number')));
        $password = $this->input('password');
        $rateKey = 'stu_pass_login:' . RateLimiter::clientIp() . ':' . $studentNumber;

        if (RateLimiter::tooManyAttempts($rateKey, 5, 300)) {
            $wait = RateLimiter::remainingSeconds($rateKey, 300);
            Session::flash('stu_pass_error', __t(
                "تم تجاوز الحد المسموح لمحاولات الدخول. يرجى المحاولة بعد {$wait} ثانية.",
                "Too many login attempts. Please try again in {$wait} seconds."
            ));
            $this->redirect('/stu-pass');
        }

        $student = $studentNumber !== '' ? $this->storage->stuPass()->findStudentByNumber($studentNumber) : null;
        if ($student === null || !password_verify($password, (string) ($student['password_hash'] ?? ''))) {
            RateLimiter::hit($rateKey, 300);
            Session::flash('stu_pass_error', __t(
                'الرقم الجامعي أو رمز المرور غير صحيح.',
                'Invalid University ID number or PIN/password.'
            ));
            $this->redirect('/stu-pass');
        }

        RateLimiter::clear($rateKey);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        Session::put('stu_pass_student_id', (int) $student['id']);
        Session::flash('stu_pass_message', __t('مرحباً بك في بطاقتك الجامعية الرقمية.', 'Welcome to your STU Pass digital card.'));
        $this->redirect('/stu-pass/card');
    }

    public function logout(): void
    {
        $this->validateCsrf();
        Session::forget('stu_pass_student_id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        Session::flash('stu_pass_message', __t('تم تسجيل الخروج من STU Pass.', 'Signed out of STU Pass.'));
        $this->redirect('/stu-pass');
    }

    public function card(): void
    {
        $studentId = (int) Session::get('stu_pass_student_id', 0);
        if ($studentId <= 0) {
            $this->redirect('/stu-pass');
        }

        $student = $this->storage->stuPass()->findStudentById($studentId);
        if ($student === null) {
            Session::forget('stu_pass_student_id');
            $this->redirect('/stu-pass');
        }

        $token = $this->storage->stuPass()->getActiveTokenForStudent($studentId);
        $signedToken = '';
        $verifyUrl = '';
        $qrSvg = '';

        if ($token !== null) {
            $signedToken = StuPassSigner::sign(
                (string) $token['card_code'],
                (string) $student['student_number'],
                $this->config
            );
            $verifyUrl = $this->absoluteVerifyUrl($signedToken);
            $qrSvg = QrCode::svg($verifyUrl, 190, '#082B4C', '#FFFFFF');
        }

        $logs = $this->storage->stuPass()->getStudentLogs($studentId, 10);

        $this->render('stu-pass/card', [
            'student' => $student,
            'token' => $token,
            'signedToken' => $signedToken,
            'verifyUrl' => $verifyUrl,
            'qrSvg' => $qrSvg,
            'logs' => $logs,
            'message' => Session::flash('stu_pass_message'),
            'error' => Session::flash('stu_pass_error'),
        ]);
    }

    public function changePassword(): void
    {
        $this->validateCsrf();
        $studentId = (int) Session::get('stu_pass_student_id', 0);
        if ($studentId <= 0) {
            $this->redirect('/stu-pass');
        }

        $student = $this->storage->stuPass()->findStudentById($studentId);
        if ($student === null) {
            $this->redirect('/stu-pass');
        }

        $current = $this->input('current_password');
        $new = $this->input('new_password');
        $confirm = $this->input('confirm_password');

        if (!password_verify($current, (string) ($student['password_hash'] ?? ''))) {
            Session::flash('stu_pass_error', __t('كلمة المرور الحالية غير صحيحة.', 'Current password/PIN is incorrect.'));
            $this->redirect('/stu-pass/card');
        }

        if (strlen($new) < 6 || $new !== $confirm) {
            Session::flash('stu_pass_error', __t('يجب أن تكون كلمة المرور الجديدة 6 أحرف على الأقل ومتطابقة.', 'New PIN/password must be at least 6 characters and match.'));
            $this->redirect('/stu-pass/card');
        }

        $this->storage->stuPass()->updateStudentPassword($studentId, $new);
        Session::flash('stu_pass_message', __t('تم تحديث رمز المرور بنجاح.', 'Password/PIN updated successfully.'));
        $this->redirect('/stu-pass/card');
    }

    public function verify(): void
    {
        $rawToken = trim($this->input('t'));
        $staffUser = Auth::user();
        $lookupStudentNumber = strtoupper(trim($this->input('student')));

        $isValid = false;
        $statusCode = 'invalid_signature';
        $reasonAr = 'رمز التحقق غير صالح أو تالف أو تم التلاعب به.';
        $reasonEn = 'Invalid, malformed, or tampered verification token.';
        $record = null;
        $verifiedToken = $rawToken;

        // If a QR URL was pasted directly into scanner input, extract ?t=
        if ($rawToken !== '' && str_contains($rawToken, 't=')) {
            $parsedQuery = [];
            $qStr = parse_url($rawToken, PHP_URL_QUERY);
            if (is_string($qStr)) {
                parse_str($qStr, $parsedQuery);
                if (!empty($parsedQuery['t'])) {
                    $rawToken = (string) $parsedQuery['t'];
                    $verifiedToken = $rawToken;
                }
            }
        }

        if ($rawToken !== '') {
            $payload = StuPassSigner::verify($rawToken, $this->config);
            if ($payload !== null) {
                $record = $this->storage->stuPass()->findTokenByCardCode($payload['card_code']);
                if ($record === null || strtoupper((string) ($record['student_number'] ?? '')) !== $payload['student_number']) {
                    $statusCode = 'not_found';
                    $reasonAr = 'لم يتم العثور على سجل بطاقة مطابق في قاعدة البيانات.';
                    $reasonEn = 'No matching card record was found in the university database.';
                    $record = null;
                }
            }
        } elseif ($staffUser !== null && $lookupStudentNumber !== '') {
            // Staff-only lookup by university ID number
            $stu = $this->storage->stuPass()->findStudentByNumber($lookupStudentNumber);
            if ($stu !== null) {
                $tok = $this->storage->stuPass()->getActiveTokenForStudent((int) $stu['id']);
                if ($tok !== null) {
                    $record = $this->storage->stuPass()->findTokenByCardCode((string) $tok['card_code']);
                    $verifiedToken = StuPassSigner::sign((string) $tok['card_code'], (string) $stu['student_number'], $this->config);
                } else {
                    $statusCode = 'revoked';
                    $reasonAr = 'لا توجد بطاقة فعالة لهذا الطالب (قد تكون ملغاة أو موقوفة).';
                    $reasonEn = 'No active STU Pass exists for this student (card may be revoked).';
                }
            } else {
                $statusCode = 'not_found';
                $reasonAr = 'لم يتم العثور على طالب بهذا الرقم الجامعي.';
                $reasonEn = 'No student found with this University ID.';
            }
        }

        if ($record !== null) {
            $tokenStatus = (string) ($record['status'] ?? 'revoked');
            $enrollStatus = (string) ($record['enrollment_status'] ?? 'suspended');
            $expiresAt = (string) ($record['expires_at'] ?? '');

            if ($tokenStatus !== 'active') {
                $statusCode = 'revoked';
                $reasonAr = 'تم إيقاف هذه البطاقة أو إعادة إصدار بطاقة أحدث منها.';
                $reasonEn = 'This card has been revoked or replaced by a newer issuance.';
            } elseif ($enrollStatus !== 'active') {
                $statusCode = 'inactive_student';
                $reasonAr = 'حالة قيد الطالب غير نشطة حالياً (' . $enrollStatus . ').';
                $reasonEn = 'Student enrollment status is not active (' . $enrollStatus . ').';
            } elseif ($expiresAt !== '' && $expiresAt < date('Y-m-d')) {
                $statusCode = 'expired';
                $reasonAr = 'انتهت صلاحية هذه البطاقة بتاريخ ' . $expiresAt . '.';
                $reasonEn = 'This STU Pass expired on ' . $expiresAt . '.';
            } else {
                $isValid = true;
                $statusCode = 'valid';
                $reasonAr = 'بطاقة جامعية سارية ومعتمدة للدخول.';
                $reasonEn = 'Valid and active STU Pass verified.';
            }
        }

        $this->render('stu-pass/verify', [
            'isValid' => $isValid,
            'statusCode' => $statusCode,
            'reason' => __t($reasonAr, $reasonEn),
            'record' => $record,
            'verifiedToken' => $verifiedToken,
            'staffUser' => $staffUser,
            'message' => Session::flash('stu_pass_message'),
        ]);
    }

    public function logCheckpoint(): void
    {
        $this->validateCsrf();
        $staffUser = Auth::requireLogin();

        $token = trim($this->input('t'));
        $checkpointType = $this->input('checkpoint_type', 'campus_gate');
        $checkpointName = trim($this->input('checkpoint_name'));
        $payload = $token !== '' ? StuPassSigner::verify($token, $this->config) : null;

        if ($payload === null) {
            $this->renderError(400, __t('رمز غير صالح', 'Invalid Token'), __t('تعذر تسجيل العبور لعدم صحة التوقيع الرقمي.', 'Unable to log checkpoint due to invalid signature.'));
            return;
        }

        $record = $this->storage->stuPass()->findTokenByCardCode($payload['card_code']);
        if ($record === null) {
            $this->renderError(404, __t('البطاقة غير موجودة', 'Card Not Found'), __t('تعذر العثور على البطاقة.', 'Card not found.'));
            return;
        }

        $isValid = ($record['status'] ?? '') === 'active'
            && ($record['enrollment_status'] ?? '') === 'active'
            && (empty($record['expires_at']) || $record['expires_at'] >= date('Y-m-d'));

        $this->storage->stuPass()->logVerification(
            (int) $record['student_id'],
            (string) $record['card_code'],
            $checkpointType,
            $checkpointName !== '' ? $checkpointName : $checkpointType,
            $isValid ? 'valid' : 'denied',
            (int) ($staffUser['id'] ?? 0) ?: null,
            RateLimiter::clientIp()
        );

        Session::flash('stu_pass_message', __t(
            'تم تسجيل عملية التحقق والعبور بنجاح.',
            'Checkpoint verification logged successfully.'
        ));
        $this->redirect('/stu-pass/verify?t=' . urlencode($token));
    }

    public function scanner(): void
    {
        $staffUser = Auth::requireLogin();
        $collegeScope = in_array($staffUser['role'] ?? '', ['college_editor', 'stu_pass_scanner'], true) && !empty($staffUser['college_slug'])
            ? (string) $staffUser['college_slug']
            : null;
        $recentLogs = $this->storage->stuPass()->getRecentLogs($collegeScope, 20);
        $stats = $this->storage->stuPass()->getStats($collegeScope);

        $this->render('stu-pass/scanner', [
            'staffUser' => $staffUser,
            'recentLogs' => $recentLogs,
            'stats' => $stats,
        ]);
    }

    public function adminCreateStudent(): void
    {
        $this->validateCsrf();
        $ctx = $this->requireStaffScope();

        $studentNumber = strtoupper(trim($this->input('student_number')));
        $fullName = trim($this->input('full_name'));
        $collegeSlug = $ctx['collegeScope'] !== null
            ? $ctx['collegeScope']
            : trim($this->input('college_slug'));

        if ($studentNumber === '' || $fullName === '' || $collegeSlug === '') {
            Session::flash('error', 'يرجى إدخال الرقم الجامعي والاسم والكلية.');
            Session::flash('message', 'يرجى إدخال الرقم الجامعي والاسم والكلية.');
            $this->redirect($ctx['redirectBase']);
        }

        if ($this->storage->stuPass()->findStudentByNumber($studentNumber) !== null) {
            Session::flash('error', 'الرقم الجامعي مسجل مسبقاً.');
            Session::flash('message', 'الرقم الجامعي مسجل مسبقاً.');
            $this->redirect($ctx['redirectBase']);
        }

        $this->storage->stuPass()->createStudent([
            'student_number' => $studentNumber,
            'full_name' => $fullName,
            'full_name_en' => $this->input('full_name_en'),
            'college_slug' => $collegeSlug,
            'department_name' => $this->input('department_name'),
            'academic_level' => $this->input('academic_level', 'المستوى الأول'),
            'semester' => $this->input('semester', 'الفصل الأول'),
            'phone' => $this->input('phone'),
            'email' => $this->input('email'),
            'password' => $this->input('pin', '123456'),
            'expires_at' => $this->input('expires_at', date('Y-m-d', strtotime('+1 year'))),
        ], (int) ($ctx['user']['id'] ?? 0) ?: null);

        Session::flash('message', "تم إنشاء الطالب وإصدار بطاقة STU Pass للرقم {$studentNumber} بنجاح.");
        $this->redirect($ctx['redirectBase']);
    }

    public function adminUpdateStatus(): void
    {
        $this->validateCsrf();
        $ctx = $this->requireStaffScope();
        $studentId = (int) $this->input('student_id');
        $student = $studentId > 0 ? $this->storage->stuPass()->findStudentById($studentId) : null;

        if ($student === null || ($ctx['collegeScope'] !== null && ($student['college_slug'] ?? '') !== $ctx['collegeScope'])) {
            Session::flash('message', 'تعذر الوصول إلى سجل الطالب.');
            $this->redirect($ctx['redirectBase']);
        }

        $this->storage->stuPass()->updateStudent($studentId, [
            'full_name' => (string) $student['full_name'],
            'full_name_en' => (string) ($student['full_name_en'] ?? ''),
            'college_slug' => (string) $student['college_slug'],
            'department_name' => (string) ($student['department_name'] ?? ''),
            'academic_level' => (string) ($student['academic_level'] ?? ''),
            'semester' => (string) ($student['semester'] ?? ''),
            'phone' => (string) ($student['phone'] ?? ''),
            'email' => (string) ($student['email'] ?? ''),
            'photo_path' => (string) ($student['photo_path'] ?? ''),
            'enrollment_status' => $this->input('enrollment_status', 'active'),
            'expires_at' => (string) ($student['expires_at'] ?? ''),
        ], $ctx['collegeScope']);

        Session::flash('message', 'تم تحديث حالة قيد الطالب بنجاح.');
        $this->redirect($ctx['redirectBase']);
    }

    public function adminReissue(): void
    {
        $this->validateCsrf();
        $ctx = $this->requireStaffScope();
        $studentId = (int) $this->input('student_id');
        $student = $studentId > 0 ? $this->storage->stuPass()->findStudentById($studentId) : null;

        if ($student === null || ($ctx['collegeScope'] !== null && ($student['college_slug'] ?? '') !== $ctx['collegeScope'])) {
            Session::flash('message', 'تعذر الوصول إلى سجل الطالب.');
            $this->redirect($ctx['redirectBase']);
        }

        $newCode = $this->storage->stuPass()->reissuePassToken($studentId, (int) ($ctx['user']['id'] ?? 0) ?: null);
        Session::flash('message', "تم إصدار بطاقة STU Pass جديدة برمز {$newCode} وإلغاء البطاقة السابقة.");
        $this->redirect($ctx['redirectBase']);
    }

    public function adminRevoke(): void
    {
        $this->validateCsrf();
        $ctx = $this->requireStaffScope();
        $studentId = (int) $this->input('student_id');
        $student = $studentId > 0 ? $this->storage->stuPass()->findStudentById($studentId) : null;

        if ($student === null || ($ctx['collegeScope'] !== null && ($student['college_slug'] ?? '') !== $ctx['collegeScope'])) {
            Session::flash('message', 'تعذر الوصول إلى سجل الطالب.');
            $this->redirect($ctx['redirectBase']);
        }

        $this->storage->stuPass()->revokePassToken($studentId, $this->input('reason', 'revoked_by_admin'));
        Session::flash('message', 'تم إيقاف بطاقة STU Pass لهذا الطالب.');
        $this->redirect($ctx['redirectBase']);
    }

    public function adminImportCsv(): void
    {
        $this->validateCsrf();
        $ctx = $this->requireStaffScope();

        if (!isset($_FILES['csv_file']) || (int) $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('message', 'يرجى اختيار ملف CSV صالح.');
            $this->redirect($ctx['redirectBase']);
        }

        $ext = strtolower(pathinfo((string) $_FILES['csv_file']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'csv' && $ext !== 'txt') {
            Session::flash('message', 'صيغة الملف غير مدعومة، يرجى رفع ملف CSV.');
            $this->redirect($ctx['redirectBase']);
        }

        $handle = fopen((string) $_FILES['csv_file']['tmp_name'], 'rb');
        if ($handle === false) {
            Session::flash('message', 'تعذر قراءة الملف المرفوع.');
            $this->redirect($ctx['redirectBase']);
        }

        $imported = 0;
        $skipped = 0;
        $rowIdx = 0;
        $userId = (int) ($ctx['user']['id'] ?? 0) ?: null;

        while (($row = fgetcsv($handle)) !== false) {
            $rowIdx++;
            if ($rowIdx === 1 && isset($row[0]) && str_contains(strtolower((string) $row[0]), 'student_number')) {
                continue;
            }
            $studentNumber = strtoupper(trim((string) ($row[0] ?? '')));
            $fullName = trim((string) ($row[1] ?? ''));
            if ($studentNumber === '' || $fullName === '') {
                continue;
            }

            if ($this->storage->stuPass()->findStudentByNumber($studentNumber) !== null) {
                $skipped++;
                continue;
            }

            $collegeSlug = $ctx['collegeScope'] !== null
                ? $ctx['collegeScope']
                : trim((string) ($row[6] ?? $this->input('default_college_slug')));
            if ($collegeSlug === '') {
                $skipped++;
                continue;
            }

            $this->storage->stuPass()->createStudent([
                'student_number' => $studentNumber,
                'full_name' => $fullName,
                'full_name_en' => trim((string) ($row[2] ?? '')),
                'department_name' => trim((string) ($row[3] ?? '')),
                'academic_level' => trim((string) ($row[4] ?? 'المستوى الأول')) ?: 'المستوى الأول',
                'password' => trim((string) ($row[5] ?? '123456')) ?: '123456',
                'college_slug' => $collegeSlug,
            ], $userId);
            $imported++;
        }
        fclose($handle);

        Session::flash('message', "اكتمل الاستيراد: تمت إضافة {$imported} طالب/بطاقة وتخطي {$skipped} صفوف مكررة أو ناقصة.");
        $this->redirect($ctx['redirectBase']);
    }

    /**
     * @return array{user: array, collegeScope: ?string, redirectBase: string}
     */
    private function requireStaffScope(): array
    {
        $user = Auth::requireLogin();
        $role = (string) ($user['role'] ?? '');
        if ($role === 'stu_pass_scanner') {
            $this->renderError(403, __t('غير مصرح بالوصول', 'Access Denied'), __t('حساب مراقب البوابة مخصص للمسح والتحقق فقط.', 'Gate scanner accounts may only access verification and scanning.'));
            exit;
        }
        $isSiteAdmin = $role === 'site_admin';

        return [
            'user' => $user,
            'collegeScope' => $isSiteAdmin ? null : (string) ($user['college_slug'] ?? ''),
            'redirectBase' => $isSiteAdmin ? '/site-admin#stu-pass-manager' : '/admin#stu-pass-manager',
        ];
    }

    private function absoluteVerifyUrl(string $signedToken): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        return $scheme . '://' . $host . $this->url('/stu-pass/verify?t=' . urlencode($signedToken));
    }
}
