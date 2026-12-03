<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Unified Search Hero Banner -->
<section class="editorial-stream-hero search-hero-banner">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('البحث الموحد', 'Unified Search')) ?></span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker"><?= htmlspecialchars(__t('محرك البحث الجامعي الموحد', 'STU Unified Search Engine')) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars(__t('نتائج البحث عن:', 'Search Results for:')) ?> &ldquo;<?= htmlspecialchars($query) ?>&rdquo;</h1>
            <p class="stream-subtitle">
                <?= htmlspecialchars(__t('بحث شامل وفوري في بيانات الكليات، البرامج الأكاديمية، أعضاء هيئة التدريس، العمادات والإدارات، والأخبار والفعاليات.', 'Instant search across colleges, academic programs, faculty members, deanships, administrations, and publications.')) ?>
            </p>
        </div>
    </div>
</section>

<div class="editorial-stream-content search-results-content">
    <div class="stream-content-container">
        <?php
        $facultyResults = $results['faculty'] ?? [];
        $deanshipResults = $results['deanships'] ?? [];
        $adminResults = $results['administrations'] ?? [];
        $totalFound = count($results['colleges'])
            + count($results['departments'])
            + count($results['content'])
            + count($facultyResults)
            + count($deanshipResults)
            + count($adminResults);
        ?>

        <?php if ($totalFound === 0): ?>
            <div class="stream-empty-box">
                <div class="empty-icon">🔍</div>
                <h3><?= htmlspecialchars(__t('لم يتم العثور على أي نتائج مطابقة لـ', 'No matching results found for')) ?> &ldquo;<?= htmlspecialchars($query) ?>&rdquo;</h3>
                <p><?= htmlspecialchars(__t('تأكد من كتابة الكلمات بشكل صحيح، أو جرب استخدام كلمات عامة ومباشرة للوصول للتخصص أو الكلية المطلوبة.', 'Verify your spelling or try broader keywords to find the desired college, program, or publication.')) ?></p>
                <div style="display: flex; gap: 12px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
                    <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('العودة لبوابة الجامعة', 'Back to University Portal')) ?></a>
                    <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/#colleges"><?= htmlspecialchars(__t('دليل الكليات', 'Colleges Directory')) ?></a>
                </div>
            </div>
        <?php else: ?>
            <div class="search-summary-pill">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <span><?= htmlspecialchars(__t('تم العثور على', 'Found')) ?> <strong><?= $totalFound ?></strong> <?= htmlspecialchars(__t('نتيجة مطابقة لبحثك', 'matching results')) ?></span>
            </div>

            <!-- 1. Matching Colleges -->
            <?php if (!empty($results['colleges'])): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">🏛️</span>
                        <div>
                            <h2><?= htmlspecialchars(__t('صروح الكليات المعنية', 'Matching Colleges')) ?></h2>
                            <small>(<?= count($results['colleges']) ?> <?= htmlspecialchars(__t('كلية مطابقة', 'colleges')) ?>)</small>
                        </div>
                    </div>
                    <div class="curated-colleges-grid search-colleges-grid">
                        <?php foreach ($results['colleges'] as $col): ?>
                            <?php $colDisplayName = Lang::collegeName((string) $col['slug'], (string) $col['name']); ?>
                            <article class="curated-college-card search-college-card">
                                <div class="ccc-content">
                                    <div class="ccc-meta-top">
                                        <span class="ccc-slug-id">📍 <?= htmlspecialchars(Lang::term((string) ($col['state'] ?? 'ولاية الخرطوم'))) ?> &bull; <?= htmlspecialchars(Lang::term((string) ($col['city'] ?? 'الخرطوم'))) ?></span>
                                    </div>
                                    <h3><?= htmlspecialchars($colDisplayName) ?></h3>
                                    <p><?= htmlspecialchars(Lang::isEnglish() ? $colDisplayName : (string) $col['headline']) ?></p>
                                    <div class="ccc-footer-action">
                                        <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $col['slug']) ?>" class="ccc-explore-link">
                                            <span><?= htmlspecialchars(__t('زيارة صفحة الكلية', 'Visit College Page')) ?></span>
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
                            <h2><?= htmlspecialchars(__t('البرامج والتخصصات الأكاديمية', 'Academic Departments & Programs')) ?></h2>
                            <small>(<?= count($results['departments']) ?> <?= htmlspecialchars(__t('برنامج أكاديمي', 'programs')) ?>)</small>
                        </div>
                    </div>
                    <div class="search-dept-grid">
                        <?php foreach ($results['departments'] as $dept): ?>
                            <div class="search-dept-card">
                                <div class="dept-card-top">
                                    <span class="dept-college-badge"><?= htmlspecialchars(Lang::collegeName((string) ($dept['college_slug'] ?? ''), (string) ($dept['college_name'] ?? 'الكلية'))) ?></span>
                                    <span class="dept-degree-pill"><?= htmlspecialchars(Lang::term((string) ($dept['degree'] ?? 'دبلوم تقني'))) ?></span>
                                </div>
                                <h3 class="dept-name"><?= htmlspecialchars((string) $dept['name']) ?></h3>
                                <p class="dept-desc"><?= htmlspecialchars((string) $dept['description']) ?></p>
                                <div class="dept-card-bottom">
                                    <span class="dept-duration">⏱️ <?= htmlspecialchars(__t('مدة الدراسة:', 'Duration:')) ?> <?= htmlspecialchars(Lang::term((string) ($dept['duration'] ?? '3 سنوات'))) ?></span>
                                    <?php if (!empty($dept['college_slug'])): ?>
                                        <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $dept['college_slug']) ?>#programs" class="dept-link">
                                            <span><?= htmlspecialchars(__t('تفاصيل البرنامج ←', 'Program Details →')) ?></span>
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
                            <h2><?= htmlspecialchars(__t('المنشورات والأخبار والمقالات', 'News, Events & Articles')) ?></h2>
                            <small>(<?= count($results['content']) ?> <?= htmlspecialchars(__t('منشور', 'posts')) ?>)</small>
                        </div>
                    </div>
                    <div class="stream-cards-grid search-content-grid">
                        <?php foreach ($results['content'] as $item): ?>
                            <?php $item = Lang::contentItem($item); ?>
                            <article class="stream-card">
                                <div class="stream-card-top">
                                    <span class="stream-college-badge"><?= htmlspecialchars(Lang::collegeName((string) ($item['college_slug'] ?? ''), (string) ($collegeMap[$item['college_slug'] ?? ''] ?? $item['college_slug']))) ?></span>
                                    <span class="stream-type-pill badge-news">
                                        <span>📌</span>
                                        <span><?= htmlspecialchars(__t('منشور', 'Post')) ?></span>
                                    </span>
                                </div>
                                <h2 class="stream-card-title">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="color: inherit; text-decoration: none;">
                                        <?= htmlspecialchars((string) $item['title']) ?>
                                    </a>
                                </h2>
                                <p class="stream-card-excerpt"><?= htmlspecialchars((string) $item['excerpt']) ?></p>
                                <div class="stream-card-footer">
                                    <time class="stream-card-date">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                        <span><?= htmlspecialchars((string) $item['created_at']) ?></span>
                                    </time>
                                    <a class="stream-read-btn" href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="text-decoration: none;">
                                        <span><?= htmlspecialchars(__t('عرض التفاصيل', 'Read Details')) ?></span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- 4. Faculty Members -->
            <?php if (!empty($facultyResults)): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">👨‍🏫</span>
                        <div>
                            <h2><?= htmlspecialchars(__t('أعضاء هيئة التدريس', 'Faculty Members')) ?></h2>
                            <small>(<?= count($facultyResults) ?> <?= htmlspecialchars(__t('عضو هيئة تدريس', 'members')) ?>)</small>
                        </div>
                    </div>
                    <div class="search-dept-grid">
                        <?php foreach ($facultyResults as $member): ?>
                            <div class="search-dept-card">
                                <div class="dept-card-top">
                                    <span class="dept-college-badge"><?= htmlspecialchars(Lang::collegeName((string) ($member['college_slug'] ?? ''), (string) ($member['college_name'] ?? $member['college_slug'] ?? 'الجامعة'))) ?></span>
                                    <span class="dept-degree-pill"><?= htmlspecialchars(Lang::term((string) ($member['title'] ?? 'عضو هيئة تدريس'))) ?></span>
                                </div>
                                <h3 class="dept-name"><?= htmlspecialchars(Lang::personName((string) $member['name'])) ?></h3>
                                <p class="dept-desc">
                                    <?= htmlspecialchars(Lang::term((string) ($member['degree'] ?? ''))) ?>
                                    <?= !empty($member['specialization']) ? ' — ' . htmlspecialchars((string) $member['specialization']) : '' ?>
                                </p>
                                <div class="dept-card-bottom">
                                    <span class="dept-duration">📚 <?= htmlspecialchars((string) ($member['department_name'] ?? __t('القسم الأكاديمي', 'Department'))) ?></span>
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/faculty/<?= (int) $member['id'] ?>" class="dept-link">
                                        <span><?= htmlspecialchars(__t('الملف الأكاديمي ←', 'Academic Profile →')) ?></span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- 5. Deanships & Administrations -->
            <?php if (!empty($deanshipResults) || !empty($adminResults)): ?>
                <section class="search-group-section">
                    <div class="search-group-head">
                        <span class="group-icon">🏢</span>
                        <div>
                            <h2><?= htmlspecialchars(__t('العمادات والإدارات', 'Deanships & Administrations')) ?></h2>
                            <small>(<?= count($deanshipResults) + count($adminResults) ?> <?= htmlspecialchars(__t('وحدة إدارية', 'units')) ?>)</small>
                        </div>
                    </div>
                    <div class="search-dept-grid">
                        <?php foreach ($deanshipResults as $d): ?>
                            <div class="search-dept-card">
                                <div class="dept-card-top">
                                    <span class="dept-college-badge"><?= htmlspecialchars(__t('عمادة أكاديمية', 'Academic Deanship')) ?></span>
                                    <span class="dept-degree-pill"><?= htmlspecialchars((string) ($d['icon'] ?? '🎓')) ?></span>
                                </div>
                                <h3 class="dept-name"><?= htmlspecialchars(Lang::deanshipName((string) $d['slug'], (string) $d['name'])) ?></h3>
                                <p class="dept-desc"><?= htmlspecialchars(Lang::deanshipDesc((string) $d['slug'], (string) ($d['description'] ?? ''))) ?></p>
                                <div class="dept-card-bottom">
                                    <span class="dept-duration"><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?> <?= htmlspecialchars(Lang::personName((string) ($d['dean_name'] ?? ''))) ?></span>
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $d['slug']) ?>" class="dept-link">
                                        <span><?= htmlspecialchars(__t('صفحة العمادة ←', 'Deanship Page →')) ?></span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach ($adminResults as $adm): ?>
                            <div class="search-dept-card">
                                <div class="dept-card-top">
                                    <span class="dept-college-badge"><?= htmlspecialchars(!empty($adm['college_name']) ? Lang::collegeName((string) ($adm['college_slug'] ?? ''), (string) $adm['college_name']) : __t('إدارة مركزية', 'Central Directorate')) ?></span>
                                    <span class="dept-degree-pill"><?= htmlspecialchars(Lang::term((string) ($adm['role_title'] ?? 'إدارة'))) ?></span>
                                </div>
                                <h3 class="dept-name"><?= htmlspecialchars(Lang::term((string) $adm['name'])) ?></h3>
                                <p class="dept-desc"><?= htmlspecialchars(Lang::adminDesc((string) ($adm['description'] ?? ''))) ?></p>
                                <div class="dept-card-bottom">
                                    <span class="dept-duration"><?= htmlspecialchars(__t('المسؤول:', 'Manager:')) ?> <?= htmlspecialchars(Lang::personName((string) ($adm['manager_name'] ?? ''))) ?></span>
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $adm['id'] ?>" class="dept-link">
                                        <span><?= htmlspecialchars(__t('تفاصيل الإدارة ←', 'Unit Details →')) ?></span>
                                    </a>
                                </div>
                            </div>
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
