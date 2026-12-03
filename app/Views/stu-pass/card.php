<?php
$studentName = Lang::isEnglish() && !empty($student['full_name_en'])
    ? (string) $student['full_name_en']
    : (string) ($student['full_name'] ?? '');
$collegeName = Lang::collegeName((string) ($student['college_slug'] ?? ''), (string) ($student['college_name'] ?? $student['college_slug'] ?? ''));
$isCardActive = ($token !== null)
    && (($student['enrollment_status'] ?? '') === 'active')
    && (empty($student['expires_at']) || $student['expires_at'] >= date('Y-m-d'));
$avatarSrc = !empty($student['photo_path'])
    ? (string) $student['photo_path']
    : 'https://ui-avatars.com/api/?name=' . urlencode((string) ($student['full_name_en'] ?: $student['full_name'])) . '&background=0B5DAA&color=fff&size=180';

$checkpointLabels = [
    'campus_gate' => __t('بوابة الجامعة', 'Campus Gate'),
    'lab' => __t('معمل تخصصي', 'Specialized Lab'),
    'library' => __t('المكتبة', 'Library'),
    'exam_hall' => __t('قاعة الاختبارات', 'Exam Hall'),
];
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<style>
@media print {
    .topbar, .site-header, .slim-university-footer, .rafiq-widget, .no-print {
        display: none !important;
    }
    body, .editorial-stream-content {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .stu-pass-card-shell {
        box-shadow: none !important;
        border: 2px solid #082B4C !important;
        margin: 0 auto !important;
    }
}
</style>

<section class="editorial-stream-hero no-print">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current">STU Pass</span>
        </nav>

        <div class="stream-hero-head" style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap;">
            <div>
                <span class="stream-kicker">🎓 <?= htmlspecialchars(__t('الهوية الجامعية الرقمية المعتمدة', 'Verified Digital University ID')) ?></span>
                <h1 class="stream-title"><?= htmlspecialchars($studentName) ?></h1>
                <p class="stream-subtitle"><?= htmlspecialchars($collegeName) ?> &bull; <span dir="ltr"><?= htmlspecialchars((string) $student['student_number']) ?></span></p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="button button-primary" onclick="window.print()">
                    🖨️ <?= htmlspecialchars(__t('طباعة / حفظ PDF', 'Print / Save PDF')) ?>
                </button>
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/logout" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="button button-secondary" style="background: rgba(255,255,255,0.14); color: #ffffff; border: 1px solid rgba(255,255,255,0.35);"><?= htmlspecialchars(__t('تسجيل الخروج', 'Sign Out')) ?></button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container" style="max-width: 1060px; margin: 0 auto;">
        <?php if (!empty($message)): ?><div class="flash success no-print" style="margin-bottom: 18px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="flash error no-print" style="margin-bottom: 18px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 28px; align-items: start;">
            <!-- Digital ID Card -->
            <div class="stu-pass-card-shell" style="background: linear-gradient(145deg, #061b31 0%, #082B4C 55%, #0B5DAA 100%); color: #ffffff; border-radius: 24px; padding: 26px; box-shadow: 0 24px 50px rgba(8, 43, 76, 0.28); border: 1px solid rgba(255,255,255,0.16); position: relative; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.14); padding-bottom: 16px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/stu-emblem.png" alt="STU" style="width: 44px; height: 44px; border-radius: 50%; background: #fff; padding: 3px; object-fit: contain;">
                        <div>
                            <strong style="display: block; font-size: 0.98rem;"><?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></strong>
                            <small style="color: #93c5fd; font-size: 0.78rem; letter-spacing: 0.5px;">STU PASS &bull; OFFICIAL DIGITAL ID</small>
                        </div>
                    </div>
                    <span style="padding: 5px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 800; background: <?= $isCardActive ? 'rgba(0, 184, 107, 0.22)' : 'rgba(239, 68, 68, 0.22)' ?>; color: <?= $isCardActive ? '#4ade80' : '#fca5a5' ?>; border: 1px solid <?= $isCardActive ? 'rgba(74, 222, 128, 0.45)' : 'rgba(252, 165, 165, 0.45)' ?>;">
                        <?= $isCardActive ? htmlspecialchars(__t('● ساري المفعول', '● ACTIVE')) : htmlspecialchars(__t('● موقوف / منتهي', '● INACTIVE')) ?>
                    </span>
                </div>

                <div style="display: flex; gap: 18px; align-items: center; flex-wrap: wrap; margin-bottom: 22px;">
                    <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="<?= htmlspecialchars($studentName) ?>" style="width: 88px; height: 88px; border-radius: 18px; object-fit: cover; border: 3px solid #00B86B; background: #fff;">
                    <div style="flex: 1; min-width: 190px;">
                        <h2 style="margin: 0 0 6px; font-size: 1.25rem; color: #ffffff;"><?= htmlspecialchars($studentName) ?></h2>
                        <div style="font-size: 0.9rem; color: #cbd5e1; margin-bottom: 4px;"><?= htmlspecialchars($collegeName) ?></div>
                        <div style="font-size: 0.85rem; color: #93c5fd;"><?= htmlspecialchars((string) ($student['department_name'] ?? '')) ?></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: rgba(255,255,255,0.08); border-radius: 14px; padding: 14px; margin-bottom: 22px; font-size: 0.85rem;">
                    <div>
                        <span style="display: block; color: #94a3b8; font-size: 0.75rem;"><?= htmlspecialchars(__t('الرقم الجامعي', 'Student ID')) ?></span>
                        <strong dir="ltr" style="font-family: monospace; font-size: 0.92rem;"><?= htmlspecialchars((string) $student['student_number']) ?></strong>
                    </div>
                    <div>
                        <span style="display: block; color: #94a3b8; font-size: 0.75rem;"><?= htmlspecialchars(__t('المستوى / الفصل', 'Level / Term')) ?></span>
                        <strong><?= htmlspecialchars((string) ($student['academic_level'] ?? '')) ?></strong>
                    </div>
                    <div>
                        <span style="display: block; color: #94a3b8; font-size: 0.75rem;"><?= htmlspecialchars(__t('تاريخ الإصدار', 'Issued Date')) ?></span>
                        <strong dir="ltr"><?= htmlspecialchars((string) ($student['issued_at'] ?? '')) ?></strong>
                    </div>
                    <div>
                        <span style="display: block; color: #94a3b8; font-size: 0.75rem;"><?= htmlspecialchars(__t('صالحة حتى', 'Valid Until')) ?></span>
                        <strong dir="ltr"><?= htmlspecialchars((string) ($student['expires_at'] ?? '')) ?></strong>
                    </div>
                </div>

                <!-- QR Code Box -->
                <div style="background: #ffffff; color: #0f172a; border-radius: 16px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <?php if ($qrSvg !== ''): ?>
                        <div style="padding: 6px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; line-height: 0;">
                            <?= $qrSvg ?>
                        </div>
                        <div style="flex: 1; min-width: 150px;">
                            <strong style="display: block; font-size: 0.95rem; color: #082B4C; margin-bottom: 4px;">
                                <?= htmlspecialchars(__t('رمز التحقق المشفّر', 'Encrypted Verification QR')) ?>
                            </strong>
                            <p style="margin: 0 0 8px; font-size: 0.8rem; color: #475569; line-height: 1.5;">
                                <?= htmlspecialchars(__t('امسح الرمز عند بوابات المعامل، المكتبات، وقاعات الاختبارات.', 'Scan at specialized labs, libraries, and exam halls.')) ?>
                            </p>
                            <code dir="ltr" style="display: inline-block; font-size: 0.75rem; background: #f1f5f9; padding: 3px 8px; border-radius: 6px; color: #0f172a;">
                                <?= htmlspecialchars((string) ($token['card_code'] ?? '')) ?>
                            </code>
                            <div class="no-print" style="margin-top: 8px;">
                                <a href="<?= htmlspecialchars($verifyUrl) ?>" target="_blank" style="font-size: 0.8rem; font-weight: 700; color: #0B5DAA; text-decoration: none;">
                                    🔍 <?= htmlspecialchars(__t('معاينة صفحة التحقق', 'Open Verification Page')) ?>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <p style="margin: 0; color: #b91c1c; font-weight: 700;">
                            <?= htmlspecialchars(__t('لا توجد بطاقة فعالة حالياً. يرجى مراجعة شؤون الطلاب بالكلية.', 'No active STU Pass found. Please contact Student Affairs.')) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Logs & Security Column -->
            <div class="no-print" style="display: grid; gap: 20px;">
                <div class="stream-card" style="padding: 24px;">
                    <h3 style="margin-top: 0;"><?= htmlspecialchars(__t('سجل التحقق ونقاط العبور', 'Recent Checkpoint Logs')) ?></h3>
                    <?php if (empty($logs)): ?>
                        <p style="color: #64748b; margin: 0;">
                            <?= htmlspecialchars(__t('لم يتم تسجيل أي عمليات مسح للبطاقة بعد.', 'No verification scans recorded yet.')) ?>
                        </p>
                    <?php else: ?>
                        <div style="display: grid; gap: 10px;">
                            <?php foreach ($logs as $log): ?>
                                <?php $ok = ($log['result'] ?? '') === 'valid'; ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 12px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <div>
                                        <strong style="display: block; font-size: 0.9rem;">
                                            <?= htmlspecialchars($checkpointLabels[$log['checkpoint_type'] ?? ''] ?? (string) ($log['checkpoint_type'] ?? '')) ?>
                                            <?= !empty($log['checkpoint_name']) ? ' — ' . htmlspecialchars((string) $log['checkpoint_name']) : '' ?>
                                        </strong>
                                        <small style="color: #64748b;" dir="ltr"><?= htmlspecialchars((string) ($log['verified_at'] ?? '')) ?></small>
                                    </div>
                                    <span class="status-badge" style="background: <?= $ok ? '#dcfce7' : '#fee2e2' ?>; color: <?= $ok ? '#166534' : '#991b1b' ?>;">
                                        <?= $ok ? htmlspecialchars(__t('مقبول', 'Valid')) : htmlspecialchars(__t('مرفوض', 'Denied')) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="stream-card" style="padding: 24px;">
                    <h3 style="margin-top: 0;"><?= htmlspecialchars(__t('تحديث رمز المرور (PIN)', 'Change Password / PIN')) ?></h3>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/password" style="display: grid; gap: 10px;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <label><?= htmlspecialchars(__t('الرمز الحالي', 'Current PIN')) ?>
                            <input type="password" name="current_password" required>
                        </label>
                        <label><?= htmlspecialchars(__t('الرمز الجديد (6 أحرف على الأقل)', 'New PIN (min 6 chars)')) ?>
                            <input type="password" name="new_password" minlength="6" required>
                        </label>
                        <label><?= htmlspecialchars(__t('تأكيد الرمز الجديد', 'Confirm New PIN')) ?>
                            <input type="password" name="confirm_password" minlength="6" required>
                        </label>
                        <button type="submit" class="button button-primary"><?= htmlspecialchars(__t('تحديث الرمز', 'Update PIN')) ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
