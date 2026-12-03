<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Luxury Administrations Hero Stage -->
<section class="portal-luxury-hero">
    <div class="portal-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('إدارات الجامعة', 'University Administrations')) ?></span>
        </div>
        
        <div class="portal-hero-badge">
            <span><?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></span>
            <span class="badge-dot">•</span>
            <span><?= htmlspecialchars(__t('الهيكل الإداري والتنفيذي', 'Administrative & Executive Structure')) ?></span>
        </div>

        <h1 class="portal-main-title"><?= htmlspecialchars(__t('إدارات ووحدات جامعة السودان التقانية', 'University Administrations & Units')) ?></h1>
        <p class="portal-subtitle">
            <?= htmlspecialchars(__t('المنظومة الإدارية والتشغيلية المكرسة لتسيير العمل الأكاديمي، شؤون الموظفين والأساتذة، المشروعات التنموية، والتحول الرقمي بكافة مجمعات الجامعة وفروعها.', 'Administrative and operational units supporting academic workflows, HR, development projects, and digital transformation across all campuses.')) ?>
        </p>

        <!-- Category Tabs -->
        <div class="portal-tabs-wrapper">
            <button type="button" class="portal-tab is-active" data-target="#uni-admins">
                🏛️ <?= htmlspecialchars(__t('إدارات رئاسة الجامعة المركزية', 'Central University Directorates')) ?> (<?= count($uniAdmins ?? []) ?>)
            </button>
            <button type="button" class="portal-tab" data-target="#college-admins">
                🏢 <?= htmlspecialchars(__t('إدارات ووحدات الكليات الميدانية', 'College Administrative Units')) ?> (<?= count($collegeAdmins ?? []) ?>)
            </button>
        </div>
    </div>
</section>

<!-- Administrations Showcase -->
<section class="portal-content-section">
    <div class="portal-container">
        
        <!-- Tab 1: University Central Administrations -->
        <div class="admin-tab-pane" id="uni-admins">
            <div class="portal-section-intro">
                <div>
                    <span class="portal-subkicker"><?= htmlspecialchars(__t('الهيكل المركزي', 'Central Structure')) ?></span>
                    <h2><?= htmlspecialchars(__t('إدارات رئاسة الجامعة العامة', 'University Central Administrations')) ?></h2>
                    <p><?= htmlspecialchars(__t('الإدارات التنفيذية والرقابية التي تشرف على رسم السياسات وتوفير الخدمات المشتركة لكافة الكليات والمراكز.', 'Executive directorates overseeing policy and shared services across all colleges and centers.')) ?></p>
                </div>
            </div>

            <div class="administrations-portal-grid">
                <?php foreach (($uniAdmins ?? []) as $adm): ?>
                    <div class="admin-portal-card">
                        <div class="admin-portal-card-top">
                            <div class="admin-portal-icon">
                                <span><?= htmlspecialchars((string) ($adm['icon'] ?? '🏛️')) ?></span>
                            </div>
                            <div class="admin-portal-meta">
                                <span class="role-badge"><?= htmlspecialchars(Lang::term((string) ($adm['role_title'] ?? 'مدير الإدارة'))) ?></span>
                                <h4 class="manager-name"><?= htmlspecialchars(Lang::personName((string) $adm['manager_name'])) ?></h4>
                            </div>
                        </div>

                        <h3 class="admin-portal-name"><?= htmlspecialchars(Lang::term((string) $adm['name'])) ?></h3>
                        <p class="admin-portal-desc"><?= htmlspecialchars(Lang::adminDesc((string) $adm['description'])) ?></p>

                        <div class="admin-portal-footer">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $adm['id'] ?>" class="btn-admin-details">
                                <span><?= htmlspecialchars(__t('عرض تفاصيل واختصاصات الإدارة', 'View Directorate Details')) ?></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tab 2: College Level Units -->
        <div class="admin-tab-pane" id="college-admins" style="display: none;">
            <div class="portal-section-intro">
                <div>
                    <span class="portal-subkicker"><?= htmlspecialchars(__t('الوحدات التنفيذية الميدانية', 'Campus Units')) ?></span>
                    <h2><?= htmlspecialchars(__t('إدارات ووحدات الكليات بالولايات', 'College Units Across States')) ?></h2>
                    <p><?= htmlspecialchars(__t('أمانات الشؤون العلمية، المعامل، والتدريب الميداني المباشر المكرسة لخدمة طلاب وأساتذة كل كلية.', 'Academic registration, lab management, and field training units serving each college.')) ?></p>
                </div>
            </div>

            <div class="administrations-portal-grid">
                <?php foreach (($collegeAdmins ?? []) as $cadm): ?>
                    <div class="admin-portal-card">
                        <div class="admin-portal-card-top">
                            <div class="admin-portal-icon">
                                <span><?= htmlspecialchars((string) ($cadm['icon'] ?? '🏢')) ?></span>
                            </div>
                            <div class="admin-portal-meta">
                                <span class="role-badge" style="color: #00B86B; background: #F0FDF4; border-color: #DCFCE7;">
                                    <?= htmlspecialchars(Lang::term((string) ($cadm['role_title'] ?? 'مسؤول الوحدة'))) ?>
                                </span>
                                <h4 class="manager-name"><?= htmlspecialchars(Lang::personName((string) $cadm['manager_name'])) ?></h4>
                            </div>
                        </div>

                        <div class="college-affiliation-tag">
                            <?php 
                            $cName = __t('الكلية التقانية', 'Technical College');
                            foreach ($colleges as $c) {
                                if ($c['slug'] === $cadm['college_slug']) {
                                    $cName = Lang::collegeName((string) $c['slug'], (string) $c['name']);
                                    break;
                                }
                            }
                            ?>
                            <span>📍 <?= htmlspecialchars(__t('تابعة لـ:', 'College:')) ?> <?= htmlspecialchars($cName) ?></span>
                        </div>

                        <h3 class="admin-portal-name"><?= htmlspecialchars(Lang::term((string) $cadm['name'])) ?></h3>
                        <p class="admin-portal-desc"><?= htmlspecialchars(Lang::adminDesc((string) $cadm['description'])) ?></p>

                        <div class="admin-portal-footer">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $cadm['id'] ?>" class="btn-admin-details">
                                <span><?= htmlspecialchars(__t('عرض صفحة الوحدة والخدمات', 'View Unit Page & Services')) ?></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.portal-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('is-active'));
            this.classList.add('is-active');

            const targetId = this.getAttribute('data-target');
            document.querySelectorAll('.admin-tab-pane').forEach(pane => {
                pane.style.display = 'none';
            });
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                targetPane.style.display = 'block';
            }
        });
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
