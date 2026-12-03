<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('خطأ', 'Error')) ?> <?= (int) ($statusCode ?? 404) ?></span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker"><?= htmlspecialchars(__t('تنبيه النظام • رمز الحالة', 'System Notice • Status Code')) ?> <?= (int) ($statusCode ?? 404) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars((string) ($title ?? __t('الصفحة غير موجودة', 'Page Not Found'))) ?></h1>
            <p class="stream-subtitle">
                <?= htmlspecialchars((string) ($message ?? __t('تعذر العثور على الصفحة المطلوبة أو ربما تم نقلها.', 'The requested page could not be found or may have been moved.'))) ?>
            </p>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container">
        <div class="stream-empty-box" style="max-width: 680px; margin: 0 auto;">
            <div class="empty-icon"><?= (int) ($statusCode ?? 404) === 403 ? '🔒' : '🧭' ?></div>
            <h3><?= htmlspecialchars((string) ($title ?? __t('الصفحة غير متاحة', 'Page Unavailable'))) ?></h3>
            <p><?= htmlspecialchars((string) ($message ?? __t('يمكنك العودة إلى البوابة الرئيسية للجامعة أو البحث مباشرة عن المطلوب.', 'Return to the university portal or browse the directory below.'))) ?></p>
            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 22px; flex-wrap: wrap;">
                <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('العودة لبوابة الجامعة', 'Back to University Portal')) ?></a>
                <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/#colleges"><?= htmlspecialchars(__t('دليل الكليات', 'Colleges Directory')) ?></a>
                <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/news"><?= htmlspecialchars(__t('المركز الإعلامي', 'Media Center')) ?></a>
            </div>
        </div>
    </div>
</div>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
