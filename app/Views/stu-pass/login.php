<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current">STU Pass</span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker">🎓 <?= htmlspecialchars(__t('بطاقة الطالب الرقمية الذكية • جامعة السودان التقانية', 'Smart Digital Student ID • Sudan Technological University')) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars(__t('بوابة STU Pass الرقمية', 'STU Pass Digital Portal')) ?></h1>
            <p class="stream-subtitle">
                <?= htmlspecialchars(__t('بطاقة جامعية موحدة مزودة برمز QR مشفّر للتحقق الفوري من القيد الأكاديمي والدخول للمعامل والمكتبات وقاعات الاختبارات.', 'Unified digital student ID equipped with an encrypted QR code for instant enrollment verification and access to labs, libraries, and exam halls.')) ?>
            </p>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container" style="max-width: 960px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 24px; align-items: start;">
            <form class="auth-card" method="post" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/login" style="margin: 0; width: 100%;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <span class="eyebrow"><?= htmlspecialchars(__t('دخول الطالب', 'Student Access')) ?></span>
                <h2 style="margin-top: 6px;"><?= htmlspecialchars(__t('عرض بطاقة STU Pass', 'Access Your STU Pass')) ?></h2>
                <p><?= htmlspecialchars(__t('أدخل رقمك الجامعي ورمز المرور لاستعراض وطباعة بطاقتك الرقمية.', 'Enter your University ID number and PIN/password to view or print your digital ID.')) ?></p>

                <?php if (!empty($message)): ?><div class="flash success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
                <?php if (!empty($error)): ?><div class="flash error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                <label><?= htmlspecialchars(__t('الرقم الجامعي', 'University ID Number')) ?>
                    <input type="text" name="student_number" placeholder="STU-2026-ALJ-0001" dir="ltr" required>
                </label>
                <label><?= htmlspecialchars(__t('رمز المرور (PIN)', 'PIN / Password')) ?>
                    <input type="password" name="password" placeholder="••••••" required>
                </label>
                <button class="button button-primary" type="submit" style="width: 100%;"><?= htmlspecialchars(__t('دخول واستعراض البطاقة', 'Sign In & View Pass')) ?></button>

                <div style="margin-top: 16px; padding: 12px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; font-size: 0.84rem; color: #475569;">
                    <strong><?= htmlspecialchars(__t('للتجربة السريعة:', 'Demo Student Account:')) ?></strong><br>
                    <?= htmlspecialchars(__t('الرقم الجامعي:', 'ID:')) ?> <code dir="ltr">STU-2026-ALJ-0001</code> &bull;
                    <?= htmlspecialchars(__t('الرمز:', 'PIN:')) ?> <code dir="ltr">123456</code>
                </div>
            </form>

            <div class="stream-card" style="padding: 28px;">
                <span class="stream-type-pill badge-news" style="margin-bottom: 14px;">🔐 <?= htmlspecialchars(__t('مزايا البطاقة المشفرة', 'Encrypted ID Features')) ?></span>
                <h3 style="margin-top: 0;"><?= htmlspecialchars(__t('كيف تعمل بطاقة STU Pass؟', 'How STU Pass Works')) ?></h3>
                <ul style="padding-inline-start: 20px; line-height: 1.9; color: #334155;">
                    <li><?= htmlspecialchars(__t('رمز QR موقع رقمياً بتقنية HMAC-SHA256 يمنع التزوير أو النسخ.', 'HMAC-SHA256 signed QR code preventing forgery or tampering.')) ?></li>
                    <li><?= htmlspecialchars(__t('تحقق فوري عند مسح الرمز في المعامل التخصصية والمكتبات وقاعات الاختبارات.', 'Instant verification when scanned at labs, libraries, and exam halls.')) ?></li>
                    <li><?= htmlspecialchars(__t('إمكانية إيقاف البطاقة المفقودة أو إعادة إصدارها فوراً من شؤون الطلاب.', 'Immediate revocation and reissue for lost cards via Student Affairs.')) ?></li>
                    <li><?= htmlspecialchars(__t('سجل دخول مباشر يظهر للطالب والمشرفين مع توقيت كل نقطة عبور.', 'Live checkpoint history visible to both students and authorized staff.')) ?></li>
                </ul>

                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 18px 0;">
                <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 12px;">
                    <?= htmlspecialchars(__t('هل أنت مشرف معمل أو بوابة أو مراقب اختبارات؟', 'Are you a lab supervisor, gate officer, or exam proctor?')) ?>
                </p>
                <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/scanner" class="button button-secondary" style="width: 100%; text-align: center;">
                    📷 <?= htmlspecialchars(__t('فتح ماسح التحقق للمشرفين', 'Open Staff QR Scanner')) ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
