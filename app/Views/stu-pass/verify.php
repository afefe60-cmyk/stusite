<?php
$studentName = '';
$collegeName = '';
$avatarSrc = '';
if (!empty($record)) {
    $studentName = Lang::isEnglish() && !empty($record['full_name_en'])
        ? (string) $record['full_name_en']
        : (string) ($record['full_name'] ?? '');
    $collegeName = Lang::collegeName((string) ($record['college_slug'] ?? ''), (string) ($record['college_name'] ?? $record['college_slug'] ?? ''));
    $avatarSrc = !empty($record['photo_path'])
        ? (string) $record['photo_path']
        : 'https://ui-avatars.com/api/?name=' . urlencode((string) ($record['full_name_en'] ?: $record['full_name'])) . '&background=082B4C&color=fff&size=180';
}
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass">STU Pass</a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('التحقق الفوري', 'Instant Verification')) ?></span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker">🛡️ <?= htmlspecialchars(__t('بوابة التحقق الإلكتروني • STU Pass', 'Electronic Verification Portal • STU Pass')) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars(__t('نتيجة التحقق من الهوية الجامعية', 'University ID Verification Result')) ?></h1>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container" style="max-width: 760px; margin: 0 auto;">
        <?php if (!empty($message)): ?><div class="flash success" style="margin-bottom: 18px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>

        <div class="stream-card" style="padding: 30px; border: 2px solid <?= $isValid ? '#10b981' : '#ef4444' ?>;">
            <div style="display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-radius: 14px; margin-bottom: 24px; background: <?= $isValid ? '#ecfdf5' : '#fef2f2' ?>; color: <?= $isValid ? '#065f46' : '#991b1b' ?>;">
                <span style="font-size: 2rem;"><?= $isValid ? '✅' : '⛔' ?></span>
                <div>
                    <strong style="display: block; font-size: 1.2rem;">
                        <?= $isValid ? htmlspecialchars(__t('مصرح بالدخول — بطاقة سارية', 'ACCESS GRANTED — VALID STU PASS')) : htmlspecialchars(__t('مرفوض — تعذر اعتماد البطاقة', 'ACCESS DENIED — INVALID PASS')) ?>
                    </strong>
                    <span><?= htmlspecialchars($reason) ?></span>
                </div>
            </div>

            <?php if (!empty($record)): ?>
                <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap; margin-bottom: 24px;">
                    <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="<?= htmlspecialchars($studentName) ?>" style="width: 96px; height: 96px; border-radius: 18px; object-fit: cover; border: 3px solid <?= $isValid ? '#10b981' : '#ef4444' ?>;">
                    <div>
                        <h2 style="margin: 0 0 6px;"><?= htmlspecialchars($studentName) ?></h2>
                        <p style="margin: 0 0 4px; color: #334155; font-weight: 600;"><?= htmlspecialchars($collegeName) ?></p>
                        <p style="margin: 0; color: #64748b;"><?= htmlspecialchars((string) ($record['department_name'] ?? '')) ?></p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; background: #f8fafc; border-radius: 12px; padding: 16px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                    <div>
                        <small style="color: #64748b; display: block;"><?= htmlspecialchars(__t('الرقم الجامعي', 'Student ID')) ?></small>
                        <strong dir="ltr"><?= htmlspecialchars((string) $record['student_number']) ?></strong>
                    </div>
                    <div>
                        <small style="color: #64748b; display: block;"><?= htmlspecialchars(__t('رمز البطاقة', 'Card Code')) ?></small>
                        <strong dir="ltr"><?= htmlspecialchars((string) $record['card_code']) ?></strong>
                    </div>
                    <div>
                        <small style="color: #64748b; display: block;"><?= htmlspecialchars(__t('المستوى الدراسي', 'Academic Level')) ?></small>
                        <strong><?= htmlspecialchars((string) ($record['academic_level'] ?? '')) ?></strong>
                    </div>
                    <div>
                        <small style="color: #64748b; display: block;"><?= htmlspecialchars(__t('تاريخ الانتهاء', 'Expires At')) ?></small>
                        <strong dir="ltr"><?= htmlspecialchars((string) ($record['expires_at'] ?? '')) ?></strong>
                    </div>
                </div>

                <?php if (!empty($staffUser) && !empty($verifiedToken)): ?>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/log" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 14px; padding: 18px; display: grid; gap: 12px;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="t" value="<?= htmlspecialchars($verifiedToken) ?>">
                        <strong style="color: #1e3a8a;">📋 <?= htmlspecialchars(__t('تسجيل عبور نقطة تفتيش (للمشرفين)', 'Log Checkpoint Scan (Staff Only)')) ?></strong>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <label><?= htmlspecialchars(__t('نوع النقطة', 'Checkpoint Type')) ?>
                                <select name="checkpoint_type">
                                    <option value="lab"><?= htmlspecialchars(__t('معمل تخصصي', 'Specialized Lab')) ?></option>
                                    <option value="exam_hall"><?= htmlspecialchars(__t('قاعة اختبارات', 'Exam Hall')) ?></option>
                                    <option value="library"><?= htmlspecialchars(__t('المكتبة المركزية', 'Central Library')) ?></option>
                                    <option value="campus_gate"><?= htmlspecialchars(__t('بوابة المجمع', 'Campus Gate')) ?></option>
                                </select>
                            </label>
                            <label><?= htmlspecialchars(__t('اسم القاعة / المعمل', 'Hall / Lab Name')) ?>
                                <input type="text" name="checkpoint_name" placeholder="<?= htmlspecialchars(__t('مثال: معمل الشبكات 2', 'e.g. Networks Lab 2')) ?>">
                            </label>
                        </div>
                        <button type="submit" class="button button-primary"><?= htmlspecialchars(__t('تسجيل عملية التحقق الآن', 'Record Verification Now')) ?></button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <div style="margin-top: 22px; display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass" class="button button-secondary"><?= htmlspecialchars(__t('بوابة STU Pass', 'STU Pass Portal')) ?></a>
                <?php if (!empty($staffUser)): ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/scanner" class="button button-primary">📷 <?= htmlspecialchars(__t('العودة إلى الماسح', 'Back to Scanner')) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
