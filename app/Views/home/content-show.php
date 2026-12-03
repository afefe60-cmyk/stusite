<?php
$typeBadges = [
    'news' => ['label' => __t('خبر رسمي', 'Official News'), 'icon' => '📰', 'class' => 'badge-news', 'back' => '/news', 'backLabel' => __t('الأخبار الرسمية', 'Official News')],
    'event' => ['label' => __t('فعالية أكاديمية', 'Academic Event'), 'icon' => '🎯', 'class' => 'badge-event', 'back' => '/events', 'backLabel' => __t('الفعاليات والأنشطة', 'Events & Activities')],
    'article' => ['label' => __t('مقال تقني', 'Technical Article'), 'icon' => '✍️', 'class' => 'badge-article', 'back' => '/articles', 'backLabel' => __t('المقالات والدراسات', 'Articles & Studies')],
];

$item = Lang::contentItem($item);
$itemType = (string) ($item['type'] ?? 'news');
$badge = $typeBadges[$itemType] ?? ['label' => __t('منشور جامعي', 'University Post'), 'icon' => '📌', 'class' => 'badge-general', 'back' => '/news', 'backLabel' => __t('المركز الإعلامي', 'Media Center')];
$collegeSlug = (string) ($item['college_slug'] ?? '');
$collegeName = !empty($college) ? Lang::collegeName($collegeSlug, (string) $college['name']) : ($collegeSlug !== '' ? Lang::collegeName($collegeSlug, $collegeSlug) : __t('جامعة السودان التقانية', 'Sudan Technological University'));
$bodyText = trim((string) ($item['body'] ?? ''));
$excerptText = trim((string) ($item['excerpt'] ?? ''));
$fullText = $bodyText !== '' ? $bodyText : $excerptText;
$paragraphs = array_values(array_filter(preg_split('/\R{2,}/', $fullText) ?: [], static fn (string $p): bool => trim($p) !== ''));
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url'] . $badge['back']) ?>"><?= htmlspecialchars($badge['backLabel']) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('تفاصيل المنشور', 'Publication Details')) ?></span>
        </nav>

        <div class="stream-hero-head">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
                <span class="stream-type-pill <?= $badge['class'] ?>">
                    <span><?= $badge['icon'] ?></span>
                    <span><?= $badge['label'] ?></span>
                </span>
                <?php if (!empty($college)): ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($collegeSlug) ?>" class="stream-college-badge" style="text-decoration: none;">
                        🏛️ <?= htmlspecialchars((string) $collegeName) ?>
                    </a>
                <?php else: ?>
                    <span class="stream-college-badge">🏛️ <?= htmlspecialchars((string) $collegeName) ?></span>
                <?php endif; ?>
                <time class="stream-card-date" style="color: #cbd5e1;">
                    📅 <?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?>
                </time>
            </div>

            <h1 class="stream-title"><?= htmlspecialchars((string) ($item['title'] ?? '')) ?></h1>
            <?php if ($excerptText !== '' && $bodyText !== '' && $excerptText !== $bodyText): ?>
                <p class="stream-subtitle"><?= htmlspecialchars($excerptText) ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container">
        <article class="stream-card" style="padding: 32px; max-width: 900px; margin: 0 auto 36px;">
            <?php if (!empty($item['image'])): ?>
                <div style="margin-bottom: 24px; border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <img src="<?= htmlspecialchars((string) $item['image']) ?>" alt="<?= htmlspecialchars((string) ($item['title'] ?? '')) ?>" style="width: 100%; max-height: 440px; object-fit: cover; display: block;">
                </div>
            <?php endif; ?>

            <div style="font-size: 1.08rem; line-height: 1.95; color: #1e293b;">
                <?php if ($paragraphs === []): ?>
                    <p><?= nl2br(htmlspecialchars($fullText)) ?></p>
                <?php else: ?>
                    <?php foreach ($paragraphs as $paragraph): ?>
                        <p style="margin-bottom: 16px;"><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="stream-card-footer" style="margin-top: 28px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url'] . $badge['back']) ?>">
                        <?= htmlspecialchars(__t('→ العودة إلى ', '← Back to ')) . htmlspecialchars($badge['backLabel']) ?>
                    </a>
                    <?php if (!empty($college)): ?>
                        <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($collegeSlug) ?>">
                            <?= htmlspecialchars(__t('زيارة ', 'Visit ')) . htmlspecialchars((string) $collegeName) ?>
                        </a>
                    <?php endif; ?>
                </div>
                <button type="button" class="button button-secondary" onclick="navigator.clipboard?.writeText(window.location.href).then(() => { this.textContent = <?= json_encode(__t('✓ تم نسخ الرابط', '✓ Link Copied')) ?>; })">
                    🔗 <?= htmlspecialchars(__t('نسخ رابط المنشور', 'Copy Link')) ?>
                </button>
            </div>
        </article>

        <?php if (!empty($relatedItems)): ?>
            <section class="search-group-section" style="max-width: 1100px; margin: 0 auto;">
                <div class="search-group-head">
                    <span class="group-icon"><?= $badge['icon'] ?></span>
                    <div>
                        <h2><?= htmlspecialchars(__t('منشورات ذات صلة', 'Related Publications')) ?></h2>
                        <small>(<?= htmlspecialchars(__t('أحدث ما نُشر في ', 'Latest in ')) . htmlspecialchars($badge['label']) ?>)</small>
                    </div>
                </div>
                <div class="stream-cards-grid">
                    <?php foreach ($relatedItems as $rel): ?>
                        <?php $rel = Lang::contentItem($rel); ?>
                        <article class="stream-card">
                            <div class="stream-card-top">
                                <span class="stream-college-badge"><?= htmlspecialchars((string) ($collegeMap[$rel['college_slug'] ?? ''] ?? ($rel['college_slug'] ?? __t('الجامعة', 'University')))) ?></span>
                                <span class="stream-type-pill <?= $badge['class'] ?>">
                                    <span><?= $badge['icon'] ?></span>
                                    <span><?= $badge['label'] ?></span>
                                </span>
                            </div>
                            <h2 class="stream-card-title">
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) $rel['id']) ?>" style="color: inherit; text-decoration: none;">
                                    <?= htmlspecialchars((string) ($rel['title'] ?? '')) ?>
                                </a>
                            </h2>
                            <p class="stream-card-excerpt"><?= htmlspecialchars((string) ($rel['excerpt'] ?? '')) ?></p>
                            <div class="stream-card-footer">
                                <time class="stream-card-date"><?= htmlspecialchars((string) ($rel['created_at'] ?? '')) ?></time>
                                <a class="stream-read-btn" href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) $rel['id']) ?>">
                                    <span><?= htmlspecialchars(__t('عرض التفاصيل', 'Read Details')) ?></span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
