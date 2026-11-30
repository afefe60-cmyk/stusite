<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Luxury Deanships Hero Stage -->
<section class="portal-luxury-hero">
    <div class="portal-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/">الرئيسية</a>
            <span class="sep">/</span>
            <span class="current">عمادات الجامعة</span>
        </div>
        
        <div class="portal-hero-badge">
            <span>جامعة السودان التقانية</span>
            <span class="badge-dot">•</span>
            <span>بوابة العمادات الأكاديمية والطلابية</span>
        </div>

        <h1 class="portal-main-title">عمادات جامعة السودان التقانية</h1>
        <p class="portal-subtitle">
            الصروح الأكاديمية والرقابية والتنفيذية المسؤولة عن رعاية شؤون الطلاب، تنظيم القبول والتسجيل، قيادة البحث العلمي والابتكار، وضمان معايير الجودة والاعتماد المؤسسي.
        </p>

        <div class="portal-stats-bar">
            <div class="portal-stat-item">
                <span class="stat-number"><?= count($deanships ?? []) ?></span>
                <span class="stat-txt">عمادات معتمدة</span>
            </div>
            <div class="portal-stat-item">
                <span class="stat-number">20+</span>
                <span class="stat-txt">خدمة إلكترونية للطلاب</span>
            </div>
            <div class="portal-stat-item">
                <span class="stat-number">100%</span>
                <span class="stat-txt">حوكمة واعتماد أكاديمي</span>
            </div>
        </div>
    </div>
</section>

<!-- Deanships Directory Showcase -->
<section class="portal-content-section">
    <div class="portal-container">
        <div class="portal-section-intro">
            <div>
                <span class="portal-subkicker">الدليل الشامل</span>
                <h2>تصفح عمادات الجامعة والخدمات التابعة</h2>
                <p>اختر العمادة للدخول إلى بوابتها الرقمية المستقلة، الاطلاع على اللوائح، تحميل النماذج، والوصول المباشر للخدمات.</p>
            </div>
        </div>

        <div class="deanships-portal-grid">
            <?php foreach (($deanships ?? []) as $d): ?>
                <div class="deanship-portal-card">
                    <div class="deanship-card-head">
                        <div class="deanship-avatar-icon">
                            <span><?= htmlspecialchars((string) ($d['icon'] ?? '🎓')) ?></span>
                        </div>
                        <div class="deanship-head-meta">
                            <span class="deanship-status-pill">عمادة معتمدة</span>
                            <h3 class="deanship-portal-title"><?= htmlspecialchars((string) $d['name']) ?></h3>
                            <span class="dean-name-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                عميد العمادة: <?= htmlspecialchars((string) $d['dean_name']) ?>
                            </span>
                        </div>
                    </div>

                    <p class="deanship-portal-desc">
                        <?= htmlspecialchars((string) $d['description']) ?>
                    </p>

                    <?php if (!empty($d['duties'])): ?>
                        <div class="deanship-portal-duties">
                            <strong>المهام والمسؤوليات الرئيسية:</strong>
                            <ul>
                                <?php 
                                $duties = array_slice(array_filter(array_map('trim', explode('•', (string) $d['duties']))), 0, 3);
                                foreach ($duties as $duty):
                                ?>
                                    <li><?= htmlspecialchars($duty) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="deanship-portal-footer">
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $d['slug']) ?>" class="btn-deanship-explore">
                            <span>بوابة العمادة والخدمات المستقلة</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                        <a href="mailto:<?= htmlspecialchars((string) ($d['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="deanship-mail-quick" title="مراسلة العمادة">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
