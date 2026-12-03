<?php

declare(strict_types=1);

/**
 * Repository for STU Pass student records, pass tokens, and verification logs.
 */
final class StuPassRepository
{
    public function __construct(private Database $database)
    {
    }

    public function findStudentByNumber(string $studentNumber): ?array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT s.*, c.name AS college_name, c.logo_image AS college_logo
             FROM students s
             LEFT JOIN colleges c ON s.college_slug = c.slug
             WHERE s.student_number = :num
             LIMIT 1'
        );
        $stmt->execute(['num' => strtoupper(trim($studentNumber))]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function findStudentById(int $id): ?array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT s.*, c.name AS college_name, c.logo_image AS college_logo
             FROM students s
             LEFT JOIN colleges c ON s.college_slug = c.slug
             WHERE s.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function listStudents(?string $collegeSlug = null, string $search = '', int $limit = 100): array
    {
        $sql = 'SELECT s.*, c.name AS college_name,
                       (SELECT t.card_code FROM stu_pass_tokens t WHERE t.student_id = s.id AND t.status = "active" ORDER BY t.id DESC LIMIT 1) AS active_card_code,
                       (SELECT t.status FROM stu_pass_tokens t WHERE t.student_id = s.id ORDER BY t.id DESC LIMIT 1) AS latest_token_status
                FROM students s
                LEFT JOIN colleges c ON s.college_slug = c.slug
                WHERE 1=1';
        $params = [];

        if ($collegeSlug !== null && $collegeSlug !== '') {
            $sql .= ' AND s.college_slug = :college_slug';
            $params['college_slug'] = $collegeSlug;
        }

        if (trim($search) !== '') {
            $sql .= ' AND (s.student_number LIKE :term OR s.full_name LIKE :term OR s.full_name_en LIKE :term OR s.department_name LIKE :term)';
            $params['term'] = '%' . trim($search) . '%';
        }

        $sql .= ' ORDER BY s.id DESC LIMIT ' . max(1, min(500, $limit));
        $stmt = $this->database->pdo()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function createStudent(array $data, ?int $issuedBy = null): int
    {
        $pdo = $this->database->pdo();
        $pdo->beginTransaction();

        try {
            $studentNumber = strtoupper(trim((string) ($data['student_number'] ?? '')));
            $pin = (string) ($data['password'] ?? '123456');
            $passwordHash = password_hash($pin !== '' ? $pin : '123456', PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO students (student_number, full_name, full_name_en, college_slug, department_name, academic_level, semester, phone, email, photo_path, password_hash, enrollment_status, issued_at, expires_at)
                 VALUES (:student_number, :full_name, :full_name_en, :college_slug, :department_name, :academic_level, :semester, :phone, :email, :photo_path, :password_hash, :enrollment_status, :issued_at, :expires_at)'
            );
            $stmt->execute([
                'student_number' => $studentNumber,
                'full_name' => trim((string) ($data['full_name'] ?? '')),
                'full_name_en' => trim((string) ($data['full_name_en'] ?? '')),
                'college_slug' => trim((string) ($data['college_slug'] ?? '')),
                'department_name' => trim((string) ($data['department_name'] ?? '')),
                'academic_level' => trim((string) ($data['academic_level'] ?? 'المستوى الأول')) ?: 'المستوى الأول',
                'semester' => trim((string) ($data['semester'] ?? 'الفصل الأول')) ?: 'الفصل الأول',
                'phone' => trim((string) ($data['phone'] ?? '')),
                'email' => trim((string) ($data['email'] ?? '')),
                'photo_path' => (string) ($data['photo_path'] ?? ''),
                'password_hash' => $passwordHash,
                'enrollment_status' => $this->sanitizeStatus((string) ($data['enrollment_status'] ?? 'active')),
                'issued_at' => !empty($data['issued_at']) ? (string) $data['issued_at'] : date('Y-m-d'),
                'expires_at' => !empty($data['expires_at']) ? (string) $data['expires_at'] : date('Y-m-d', strtotime('+1 year')),
            ]);

            $studentId = (int) $pdo->lastInsertId();
            $this->insertToken($pdo, $studentId, $issuedBy);
            $pdo->commit();

            return $studentId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function updateStudent(int $id, array $data, ?string $collegeSlugScope = null): void
    {
        $sql = 'UPDATE students
                SET full_name = :full_name,
                    full_name_en = :full_name_en,
                    college_slug = :college_slug,
                    department_name = :department_name,
                    academic_level = :academic_level,
                    semester = :semester,
                    phone = :phone,
                    email = :email,
                    photo_path = :photo_path,
                    enrollment_status = :enrollment_status,
                    expires_at = :expires_at
                WHERE id = :id';
        $params = [
            'id' => $id,
            'full_name' => trim((string) ($data['full_name'] ?? '')),
            'full_name_en' => trim((string) ($data['full_name_en'] ?? '')),
            'college_slug' => trim((string) ($data['college_slug'] ?? '')),
            'department_name' => trim((string) ($data['department_name'] ?? '')),
            'academic_level' => trim((string) ($data['academic_level'] ?? 'المستوى الأول')),
            'semester' => trim((string) ($data['semester'] ?? 'الفصل الأول')),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'photo_path' => (string) ($data['photo_path'] ?? ''),
            'enrollment_status' => $this->sanitizeStatus((string) ($data['enrollment_status'] ?? 'active')),
            'expires_at' => !empty($data['expires_at']) ? (string) $data['expires_at'] : date('Y-m-d', strtotime('+1 year')),
        ];

        if ($collegeSlugScope !== null && $collegeSlugScope !== '') {
            $sql .= ' AND college_slug = :scope_college';
            $params['scope_college'] = $collegeSlugScope;
        }

        $stmt = $this->database->pdo()->prepare($sql);
        $stmt->execute($params);
    }

    public function updateStudentPassword(int $id, string $newPassword): void
    {
        $stmt = $this->database->pdo()->prepare('UPDATE students SET password_hash = :hash WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    }

    public function getActiveTokenForStudent(int $studentId): ?array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT * FROM stu_pass_tokens WHERE student_id = :sid AND status = "active" ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute(['sid' => $studentId]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function findTokenByCardCode(string $cardCode): ?array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT t.*, s.id AS s_id, s.student_number, s.full_name, s.full_name_en, s.college_slug,
                    s.department_name, s.academic_level, s.semester, s.photo_path, s.enrollment_status,
                    s.issued_at, s.expires_at, c.name AS college_name, c.logo_image AS college_logo,
                    c.state AS college_state, c.city AS college_city
             FROM stu_pass_tokens t
             INNER JOIN students s ON t.student_id = s.id
             LEFT JOIN colleges c ON s.college_slug = c.slug
             WHERE t.card_code = :code
             LIMIT 1'
        );
        $stmt->execute(['code' => trim($cardCode)]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function reissuePassToken(int $studentId, ?int $issuedBy = null): string
    {
        $pdo = $this->database->pdo();
        $pdo->beginTransaction();

        try {
            $revoke = $pdo->prepare('UPDATE stu_pass_tokens SET status = "revoked", revoked_reason = "reissued" WHERE student_id = :sid AND status = "active"');
            $revoke->execute(['sid' => $studentId]);

            $code = $this->insertToken($pdo, $studentId, $issuedBy);
            $pdo->commit();
            return $code;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function revokePassToken(int $studentId, string $reason = 'revoked_by_admin'): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE stu_pass_tokens SET status = "revoked", revoked_reason = :reason WHERE student_id = :sid AND status = "active"'
        );
        $stmt->execute([
            'sid' => $studentId,
            'reason' => $reason !== '' ? $reason : 'revoked_by_admin',
        ]);
    }

    public function logVerification(
        int $studentId,
        string $cardCode,
        string $checkpointType,
        string $checkpointName,
        string $result,
        ?int $verifiedByUserId,
        string $ipAddress
    ): void {
        $allowedTypes = ['campus_gate', 'lab', 'library', 'exam_hall'];
        $safeType = in_array($checkpointType, $allowedTypes, true) ? $checkpointType : 'campus_gate';
        $safeResult = in_array($result, ['valid', 'denied'], true) ? $result : 'denied';

        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO stu_pass_logs (student_id, card_code, checkpoint_type, checkpoint_name, result, verified_by_user_id, ip_address)
             VALUES (:student_id, :card_code, :checkpoint_type, :checkpoint_name, :result, :verified_by_user_id, :ip_address)'
        );
        $stmt->execute([
            'student_id' => $studentId,
            'card_code' => $cardCode,
            'checkpoint_type' => $safeType,
            'checkpoint_name' => trim($checkpointName),
            'result' => $safeResult,
            'verified_by_user_id' => $verifiedByUserId,
            'ip_address' => $ipAddress,
        ]);
    }

    public function getStudentLogs(int $studentId, int $limit = 10): array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT l.*, u.name AS verifier_name
             FROM stu_pass_logs l
             LEFT JOIN users u ON l.verified_by_user_id = u.id
             WHERE l.student_id = :sid
             ORDER BY l.verified_at DESC, l.id DESC
             LIMIT ' . max(1, min(100, $limit))
        );
        $stmt->execute(['sid' => $studentId]);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function getRecentLogs(?string $collegeSlug = null, int $limit = 30): array
    {
        $sql = 'SELECT l.*, s.student_number, s.full_name, s.full_name_en, s.college_slug, c.name AS college_name, u.name AS verifier_name
                FROM stu_pass_logs l
                INNER JOIN students s ON l.student_id = s.id
                LEFT JOIN colleges c ON s.college_slug = c.slug
                LEFT JOIN users u ON l.verified_by_user_id = u.id
                WHERE 1=1';
        $params = [];

        if ($collegeSlug !== null && $collegeSlug !== '') {
            $sql .= ' AND s.college_slug = :college_slug';
            $params['college_slug'] = $collegeSlug;
        }

        $sql .= ' ORDER BY l.verified_at DESC, l.id DESC LIMIT ' . max(1, min(200, $limit));
        $stmt = $this->database->pdo()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function getStats(?string $collegeSlug = null): array
    {
        $where = ($collegeSlug !== null && $collegeSlug !== '') ? ' WHERE college_slug = :slug' : '';
        $params = ($collegeSlug !== null && $collegeSlug !== '') ? ['slug' => $collegeSlug] : [];

        $totalStmt = $this->database->pdo()->prepare("SELECT COUNT(*) FROM students{$where}");
        $totalStmt->execute($params);
        $total = (int) $totalStmt->fetchColumn();

        $activeWhere = $where !== '' ? "{$where} AND enrollment_status = 'active'" : " WHERE enrollment_status = 'active'";
        $activeStmt = $this->database->pdo()->prepare("SELECT COUNT(*) FROM students{$activeWhere}");
        $activeStmt->execute($params);
        $active = (int) $activeStmt->fetchColumn();

        $tokensSql = 'SELECT COUNT(*) FROM stu_pass_tokens t INNER JOIN students s ON t.student_id = s.id WHERE t.status = "active"'
            . (($collegeSlug !== null && $collegeSlug !== '') ? ' AND s.college_slug = :slug' : '');
        $tokensStmt = $this->database->pdo()->prepare($tokensSql);
        $tokensStmt->execute($params);
        $activeCards = (int) $tokensStmt->fetchColumn();

        $logsSql = 'SELECT COUNT(*) FROM stu_pass_logs l INNER JOIN students s ON l.student_id = s.id WHERE DATE(l.verified_at) = CURDATE()'
            . (($collegeSlug !== null && $collegeSlug !== '') ? ' AND s.college_slug = :slug' : '');
        $logsStmt = $this->database->pdo()->prepare($logsSql);
        $logsStmt->execute($params);
        $todayScans = (int) $logsStmt->fetchColumn();

        return [
            'total_students' => $total,
            'active_students' => $active,
            'active_cards' => $activeCards,
            'today_scans' => $todayScans,
        ];
    }

    private function insertToken(PDO $pdo, int $studentId, ?int $issuedBy): string
    {
        $cardCode = 'PASS-' . strtoupper(bin2hex(random_bytes(8)));
        $stmt = $pdo->prepare(
            'INSERT INTO stu_pass_tokens (student_id, card_code, status, issued_by)
             VALUES (:student_id, :card_code, "active", :issued_by)'
        );
        $stmt->execute([
            'student_id' => $studentId,
            'card_code' => $cardCode,
            'issued_by' => $issuedBy,
        ]);

        return $cardCode;
    }

    private function sanitizeStatus(string $status): string
    {
        return in_array($status, ['active', 'suspended', 'graduated'], true) ? $status : 'active';
    }
}
