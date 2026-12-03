<?php
$collegeMap = [];
if (!empty($colleges) && is_array($colleges)) {
    foreach ($colleges as $cItem) {
        $collegeMap[$cItem['slug']] = Lang::collegeName((string) $cItem['slug'], (string) $cItem['name']);
    }
}
unset($college); // Ensure no college context leaks to header

$typeBadges = [
    'news' => ['label' => __t('خبر رسمي', 'Official News'), 'icon' => '📰', 'class' => 'badge-news'],
    'event' => ['label' => __t('فعالية أكاديمية', 'Academic Event'), 'icon' => '🎯', 'class' => 'badge-event'],
    'article' => ['label' => __t('مقال تقني', 'Technical Article'), 'icon' => '✍️', 'class' => 'badge-article'],
];

$activeType = $type ?? 'news';
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Luxury Editorial Stream Hero -->
<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($title) ?></span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker"><?= htmlspecialchars(__t('المركز الإعلامي والتوثيق الجامعي', 'Media Center & University Documentation')) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars($title) ?></h1>
            <p class="stream-subtitle">
                <?= htmlspecialchars(__t('تغطية شاملة وموثقة لكافة أخبار وفعاليات ومقالات كليات جامعة السودان التقانية في مختلف الولايات.', 'Comprehensive coverage of news, events, and technical articles across STU colleges in all states.')) ?>
            </p>
        </div>

        <!-- Filter Tabs -->
        <div class="stream-tabs-nav">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/news" class="stream-tab <?= $activeType === 'news' ? 'is-active' : '' ?>">
                <span>📰 <?= htmlspecialchars(__t('الأخبار الرسمية', 'Official News')) ?></span>
            </a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/events" class="stream-tab <?= $activeType === 'event' ? 'is-active' : '' ?>">
                <span>🎯 <?= htmlspecialchars(__t('الفعاليات والأنشطة', 'Events & Activities')) ?></span>
            </a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/articles" class="stream-tab <?= $activeType === 'article' ? 'is-active' : '' ?>">
                <span>✍️ <?= htmlspecialchars(__t('المقالات والدراسات', 'Articles & Studies')) ?></span>
            </a>
        </div>
    </div>
</section>

<!-- Content Stream Main Grid -->
<div class="editorial-stream-content">
    <div class="stream-content-container">
        <div class="stream-results-bar">
            <span class="results-count"><?= htmlspecialchars(__t('إجمالي المنشورات:', 'Total Publications:')) ?> <strong><?= $totalItems ?? count($items) ?></strong></span>
            <?php if (isset($totalPages) && $totalPages > 1): ?>
                <span class="results-page"><?= htmlspecialchars(__t('الصفحة', 'Page')) ?> <strong><?= $currentPage ?? 1 ?></strong> <?= htmlspecialchars(__t('من', 'of')) ?> <strong><?= $totalPages ?? 1 ?></strong></span>
            <?php endif; ?>
        </div>

        <?php if (empty($items)): ?>
            <div class="stream-empty-box">
                <div class="empty-icon">📂</div>
                <h3><?= htmlspecialchars(__t('لا توجد منشورات حالياً في هذا القسم', 'No publications currently in this section')) ?></h3>
                <p><?= htmlspecialchars(__t('تابعنا لاحقاً للاطلاع على أحدث الإصدارات والتغطيات الصادرة عن الجامعة.', 'Check back later for the latest university updates and publications.')) ?></p>
                <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('العودة لبوابة الجامعة', 'Back to University Portal')) ?></a>
            </div>
        <?php else: ?>
            <div class="stream-cards-grid">
                <?php foreach ($items as $item): ?>
                    <?php
                    $item = Lang::contentItem($item);
                    $itemType = (string) ($item['type'] ?? $activeType);
                    $badge = $typeBadges[$itemType] ?? ['label' => __t('منشور', 'Post'), 'icon' => '📌', 'class' => 'badge-general'];
                    $cSlug = (string) ($item['college_slug'] ?? '');
                    $cName = $collegeMap[$cSlug] ?? $cSlug;
                    ?>
                    <article class="stream-card">
                        <div class="stream-card-top">
                            <span class="stream-college-badge"><?= htmlspecialchars($cName) ?></span>
                            <span class="stream-type-pill <?= $badge['class'] ?>">
                                <span><?= $badge['icon'] ?></span>
                                <span><?= $badge['label'] ?></span>
                            </span>
                        </div>

                        <h2 class="stream-card-title">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="color: inherit; text-decoration: none;">
                                <?= htmlspecialchars((string) ($item['title'] ?? '')) ?>
                            </a>
                        </h2>

                        <p class="stream-card-excerpt">
                            <?= htmlspecialchars((string) ($item['excerpt'] ?? '')) ?>
                        </p>

                        <div class="stream-card-footer">
                            <time class="stream-card-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span><?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?></span>
                            </time>
                            <a class="stream-read-btn" href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="text-decoration: none;">
                                <span><?= htmlspecialchars(__t('عرض التفاصيل', 'Read Details')) ?></span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Modern Pagination -->
            <?php if (isset($totalPages) && $totalPages > 1): ?>
                <nav class="stream-pagination" aria-label="<?= htmlspecialchars(__t('ترقيم الصفحات', 'Pagination')) ?>">
                    <?php if ($currentPage > 1): ?>
                        <a class="page-link prev-link" href="?page=<?= $currentPage - 1 ?>" aria-label="<?= htmlspecialchars(__t('الصفحة السابقة', 'Previous Page')) ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span><?= htmlspecialchars(__t('السابق', 'Previous')) ?></span>
                        </a>
                    <?php endif; ?>

                    <div class="page-numbers">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a class="page-num <?= $i === $currentPage ? 'is-active' : '' ?>" href="?page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </div>

                    <?php if ($currentPage < $totalPages): ?>
                        <a class="page-link next-link" href="?page=<?= $currentPage + 1 ?>" aria-label="<?= htmlspecialchars(__t('الصفحة التالية', 'Next Page')) ?>">
                            <span><?= htmlspecialchars(__t('التالي', 'Next')) ?></span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
