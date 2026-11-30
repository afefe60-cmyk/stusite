<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Luxury Administrations Hero Stage -->
<section class="portal-luxury-hero">
    <div class="portal-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/">الرئيسية</a>
            <span class="sep">/</span>
            <span class="current">إدارات الجامعة</span>
        </div>
        
        <div class="portal-hero-badge">
            <span>جامعة السودان التقانية</span>
            <span class="badge-dot">•</span>
            <span>الهيكل الإداري والتنفيذي</span>
        </div>

        <h1 class="portal-main-title">إدارات ووحدات جامعة السودان التقانية</h1>
        <p class="portal-subtitle">
            المنظومة الإدارية والتشغيلية المكرسة لتسيير العمل الأكاديمي، شؤون الموظفين والأساتذة، المشروعات التنموية، والتحول الرقمي بكافة مجمعات الجامعة وفروعها.
        </p>

        <!-- Category Tabs -->
        <div class="portal-tabs-wrapper">
            <button type="button" class="portal-tab is-active" data-target="#uni-admins">
                🏛️ إدارات رئاسة الجامعة المركزية (<?= count($uniAdmins ?? []) ?>)
            </button>
            <button type="button" class="portal-tab" data-target="#college-admins">
                🏢 إدارات ووحدات الكليات الميدانية (<?= count($collegeAdmins ?? []) ?>)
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
                    <span class="portal-subkicker">الهيكل المركزي</span>
                    <h2>إدارات رئاسة الجامعة العامة</h2>
                    <p>الإدارات التنفيذية والرقابية التي تشرف على رسم السياسات وتوفير الخدمات المشتركة لكافة الكليات والمراكز.</p>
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
                                <span class="role-badge"><?= htmlspecialchars((string) ($adm['role_title'] ?? 'مدير الإدارة')) ?></span>
                                <h4 class="manager-name"><?= htmlspecialchars((string) $adm['manager_name']) ?></h4>
                            </div>
                        </div>

                        <h3 class="admin-portal-name"><?= htmlspecialchars((string) $adm['name']) ?></h3>
                        <p class="admin-portal-desc"><?= htmlspecialchars((string) $adm['description']) ?></p>

                        <div class="admin-portal-footer">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $adm['id'] ?>" class="btn-admin-details">
                                <span>عرض تفاصيل واختصاصات الإدارة</span>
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
                    <span class="portal-subkicker">الوحدات التنفيذية الميدانية</span>
                    <h2>إدارات ووحدات الكليات بالولايات</h2>
                    <p>أمانات الشؤون العلمية، المعامل، والتدريب الميداني المباشر المكرسة لخدمة طلاب وأساتذة كل كلية.</p>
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
                                    <?= htmlspecialchars((string) ($cadm['role_title'] ?? 'مسؤول الوحدة')) ?>
                                </span>
                                <h4 class="manager-name"><?= htmlspecialchars((string) $cadm['manager_name']) ?></h4>
                            </div>
                        </div>

                        <div class="college-affiliation-tag">
                            <?php 
                            $cName = 'الكلية التقانية';
                            foreach ($colleges as $c) {
                                if ($c['slug'] === $cadm['college_slug']) {
                                    $cName = $c['name'];
                                    break;
                                }
                            }
                            ?>
                            <span>📍 تابعة لـ: <?= htmlspecialchars($cName) ?></span>
                        </div>

                        <h3 class="admin-portal-name"><?= htmlspecialchars((string) $cadm['name']) ?></h3>
                        <p class="admin-portal-desc"><?= htmlspecialchars((string) $cadm['description']) ?></p>

                        <div class="admin-portal-footer">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $cadm['id'] ?>" class="btn-admin-details">
                                <span>عرض صفحة الوحدة والخدمات</span>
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
