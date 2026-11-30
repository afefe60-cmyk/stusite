<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Unified Search Hero Banner -->
<section class="editorial-stream-hero search-hero-banner">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="مسار التنقل">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/">الرئيسية</a>
            <span class="sep">/</span>
            <span class="current">البحث الموحد</span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker">محرك البحث الجامعي الموحد</span>
            <h1 class="stream-title">نتائج البحث عن: &ldquo;<?= htmlspecialchars($query) ?>&rdquo;</h1>
            <p class="stream-subtitle">
                بحث شامل وفوري في بيانات الكليات، البرامج الأكاديمية والتخصصات، والأخبار والفعاليات المنشورة.
            </p>
        </div>
    </div>
</section>

<div class="editorial-stream-content search-results-content">
    <div class="stream-content-container">
        <?php
        $totalFound = count($results['colleges']) + count($results['departments']) + count($results['content']);
        ?>

        <?php if ($totalFound === 0): ?>
            <div class="stream-empty-box">
                <div class="empty-icon">🔍</div>
                <h3>لم يتم العثور على أي نتائج مطابقة لـ &ldquo;<?= htmlspecialchars($query) ?>&rdquo;</h3>
                <p>تأكد من كتابة الكلمات بشكل صحيح، أو جرب استخدام كلمات عامة ومباشرة للوصول للتخصص أو الكلية المطلوبة.</p>
                <div style="display: flex; gap: 12px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
                    <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/">العودة لبوابة الجامعة</a>
                    <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/#colleges">دليل الكليات</a>
                </div>
            </div>
        <?php else: ?>
            <div class="search-summary-pill">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <span>تم العثور على <strong><?= $totalFound ?></strong> نتيجة مطابقة لبحثك</span>
            </div>

            <!-- 1. Matching Colleges -->
            <?php if (!empty($results['colleges'])): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">🏛️</span>
                        <div>
                            <h2>صروح الكليات المعنية</h2>
                            <small>(<?= count($results['colleges']) ?> كلية مطابقة)</small>
                        </div>
                    </div>
                    <div class="curated-colleges-grid search-colleges-grid">
                        <?php foreach ($results['colleges'] as $col): ?>
                            <article class="curated-college-card search-college-card">
                                <div class="ccc-content">
                                    <div class="ccc-meta-top">
                                        <span class="ccc-slug-id">📍 <?= htmlspecialchars((string) ($col['state'] ?? 'ولاية الخرطوم')) ?> &bull; <?= htmlspecialchars((string) ($col['city'] ?? 'الخرطوم')) ?></span>
                                    </div>
                                    <h3><?= htmlspecialchars((string) $col['name']) ?></h3>
                                    <p><?= htmlspecialchars((string) $col['headline']) ?></p>
                                    <div class="ccc-footer-action">
                                        <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $col['slug']) ?>" class="ccc-explore-link">
                                            <span>زيارة صفحة الكلية</span>
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- 2. Academic Departments & Programs -->
            <?php if (!empty($results['departments'])): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">🎓</span>
                        <div>
                            <h2>البرامج والتخصصات الأكاديمية</h2>
                            <small>(<?= count($results['departments']) ?> برنامج أكاديمي)</small>
                        </div>
                    </div>
                    <div class="search-dept-grid">
                        <?php foreach ($results['departments'] as $dept): ?>
                            <div class="search-dept-card">
                                <div class="dept-card-top">
                                    <span class="dept-college-badge"><?= htmlspecialchars((string) ($dept['college_name'] ?? 'الكلية')) ?></span>
                                    <span class="dept-degree-pill"><?= htmlspecialchars((string) ($dept['degree'] ?? 'دبلوم تقني')) ?></span>
                                </div>
                                <h3 class="dept-name"><?= htmlspecialchars((string) $dept['name']) ?></h3>
                                <p class="dept-desc"><?= htmlspecialchars((string) $dept['description']) ?></p>
                                <div class="dept-card-bottom">
                                    <span class="dept-duration">⏱️ مدة الدراسة: <?= htmlspecialchars((string) ($dept['duration'] ?? '3 سنوات')) ?></span>
                                    <?php if (!empty($dept['college_slug'])): ?>
                                        <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $dept['college_slug']) ?>#programs" class="dept-link">
                                            <span>تفاصيل البرنامج &larr;</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- 3. News, Events & Articles -->
            <?php if (!empty($results['content'])): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">📰</span>
                        <div>
                            <h2>المنشورات والأخبار والمقالات</h2>
                            <small>(<?= count($results['content']) ?> منشور)</small>
                        </div>
                    </div>
                    <div class="stream-cards-grid search-content-grid">
                        <?php foreach ($results['content'] as $item): ?>
                            <article class="stream-card">
                                <div class="stream-card-top">
                                    <span class="stream-college-badge"><?= htmlspecialchars((string) $item['college_slug']) ?></span>
                                    <span class="stream-type-pill badge-news">
                                        <span>📌</span>
                                        <span>منشور</span>
                                    </span>
                                </div>
                                <h2 class="stream-card-title"><?= htmlspecialchars((string) $item['title']) ?></h2>
                                <p class="stream-card-excerpt"><?= htmlspecialchars((string) $item['excerpt']) ?></p>
                                <div class="stream-card-footer">
                                    <time class="stream-card-date">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                        <span><?= htmlspecialchars((string) $item['created_at']) ?></span>
                                    </time>
                                    <span class="stream-read-btn">
                                        <span>عرض التفاصيل</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
