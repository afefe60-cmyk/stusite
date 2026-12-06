<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$resps = !empty($admin['responsibilities_json']) ? json_decode((string) $admin['responsibilities_json'], true) : [];
$divs = !empty($admin['divisions_json']) ? json_decode((string) $admin['divisions_json'], true) : [];
$servs = !empty($admin['services_json']) ? json_decode((string) $admin['services_json'], true) : [];
$isCollegeAdmin = !empty($admin['college_slug']);
$adminDisplayName = Lang::term((string) ($admin['name'] ?? ''));
$adminRoleDisplay = Lang::term((string) ($admin['role_title'] ?? 'مدير الإدارة'));
$collegeDisplayName = !empty($college) ? Lang::collegeName((string) $college['slug'], (string) $college['name']) : '';
$supervisorKey = (string) ($admin['supervisor_office'] ?? 'president');
$leadershipMap = is_array($leadershipMap ?? null) ? $leadershipMap : [];
$supervisorOffice = $leadershipMap[$supervisorKey] ?? null;
$supervisorFallbackLabels = [
    'president' => ['ar' => 'تتبع لمدير الجامعة', 'en' => 'Reports to University President'],
    'deputy_president' => ['ar' => 'تتبع لنائب مدير الجامعة', 'en' => 'Reports to Deputy President'],
    'provost' => ['ar' => 'تتبع لوكيل الجامعة', 'en' => 'Reports to University Provost'],
];
$supervisorTitle = is_array($supervisorOffice)
    ? __t(
        'تتبع لـ: ' . (string) ($supervisorOffice['office_title'] ?? 'مدير الجامعة'),
        'Reports to: ' . (string) ($supervisorOffice['office_title_en'] ?: Lang::term((string) ($supervisorOffice['office_title'] ?? 'University President')))
    )
    : __t(
        $supervisorFallbackLabels[$supervisorKey]['ar'] ?? 'تتبع لمدير الجامعة',
        $supervisorFallbackLabels[$supervisorKey]['en'] ?? 'Reports to University President'
    );
?>

<!-- Administration Single Luxury Hero -->
<section class="admin-single-hero">
    <div class="admin-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/administrations"><?= htmlspecialchars(__t('إدارات الجامعة', 'Administrations')) ?></a>
            <?php if ($isCollegeAdmin && !empty($college)): ?>
                <span class="sep">/</span>
                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>"><?= htmlspecialchars($collegeDisplayName) ?></a>
            <?php endif; ?>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($adminDisplayName) ?></span>
        </div>

        <div class="admin-hero-main-card">
            <div class="admin-hero-icon-box">
                <span><?= htmlspecialchars((string) ($admin['icon'] ?? '🏛️')) ?></span>
            </div>
            <div class="admin-hero-content">
                <div class="admin-affiliation-pill">
                    <?php if ($isCollegeAdmin && !empty($college)): ?>
                        <span><?= htmlspecialchars(__t('وحدة تابعة لـ:', 'Unit of:')) ?> <?= htmlspecialchars($collegeDisplayName) ?></span>
                    <?php else: ?>
                        <span><?= htmlspecialchars(__t('إدارة مركزية • ', 'Central Directorate • ') . $supervisorTitle) ?></span>
                    <?php endif; ?>
                </div>

                <h1 class="admin-hero-title"><?= htmlspecialchars($adminDisplayName) ?></h1>
                <p class="admin-hero-desc"><?= htmlspecialchars(Lang::adminDesc((string) $admin['description'])) ?></p>

                <div class="admin-lead-badge-strip">
                    <div class="lead-pill">
                        <?php if (!empty($admin['manager_photo'])): ?>
                            <img src="<?= htmlspecialchars((string) $admin['manager_photo']) ?>" alt="<?= htmlspecialchars(Lang::personName((string) ($admin['manager_name'] ?? ''))) ?>" style="width:28px;height:28px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1px solid rgba(255,255,255,0.6);">
                        <?php else: ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($adminRoleDisplay) ?>: <strong><?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?></strong></span>
                    </div>
                    <?php if (!empty($admin['location'])): ?>
                        <div class="lead-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span><?= htmlspecialchars((string) $admin['location']) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($admin['office_hours'])): ?>
                        <div class="lead-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <span><?= htmlspecialchars((string) $admin['office_hours']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Administration Main Content -->
<section class="admin-body-section">
    <div class="admin-body-container">
        
        <!-- Right Column: Details -->
        <main class="admin-main-col">
            
            <!-- 1. Vision & Objectives -->
            <?php if (!empty($admin['vision'])): ?>
                <div class="admin-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('الرؤية والهدف الاستراتيجي', 'Vision & Strategic Goal')) ?></h2>
                    <p class="admin-vision-text"><?= htmlspecialchars((string) $admin['vision']) ?></p>
                </div>
            <?php endif; ?>

            <!-- 2. Responsibilities and Tasks -->
            <?php if (!empty($resps) && is_array($resps)): ?>
                <div class="admin-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('المهام والمسؤوليات التشغيلية', 'Operational Duties & Responsibilities')) ?></h2>
                    <div class="admin-resps-list">
                        <?php foreach ($resps as $idx => $resp): ?>
                            <div class="resp-item">
                                <span class="resp-badge"><?= sprintf('%02d', $idx + 1) ?></span>
                                <p><?= htmlspecialchars((string) $resp) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 3. Divisions / Sections -->
            <?php if (!empty($divs) && is_array($divs)): ?>
                <div class="admin-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('الأقسام والشعب التابعة للإدارة', 'Affiliated Divisions')) ?></h2>
                    <div class="admin-divisions-grid">
                        <?php foreach ($divs as $d): ?>
                            <div class="division-card">
                                <span class="division-tag"><?= htmlspecialchars(__t('شعبة تنفيذية', 'Executive Division')) ?></span>
                                <h4><?= htmlspecialchars((string) ($d['name'] ?? '')) ?></h4>
                                <?php if (!empty($d['head'])): ?>
                                    <div class="division-head-text">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span><?= htmlspecialchars((string) $d['head']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 4. Services Offered -->
            <?php if (!empty($servs) && is_array($servs)): ?>
                <div class="admin-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('الخدمات الإدارية المقدمة', 'Administrative Services')) ?></h2>
                    <div class="services-list-container">
                        <?php foreach ($servs as $srv): ?>
                            <div class="service-row-card">
                                <div class="service-main-info">
                                    <span class="service-type-tag"><?= htmlspecialchars((string) ($srv['beneficiary'] ?? __t('خدمة عامة', 'General Service'))) ?></span>
                                    <h4><?= htmlspecialchars((string) ($srv['title'] ?? '')) ?></h4>
                                    <p><?= htmlspecialchars((string) ($srv['desc'] ?? '')) ?></p>
                                </div>
                                <div class="service-action">
                                    <span class="service-status-pill"><?= htmlspecialchars(__t('متاحة رسمياً', 'Officially Available')) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <!-- Left Column: Sidebar & Contact -->
        <aside class="admin-sidebar-col">
            
            <div class="admin-side-card admin-contact-box">
                <h3><?= htmlspecialchars(__t('بيانات الاتصال والمراجعة', 'Contact Information')) ?></h3>
                <ul class="side-contact-list">
                    <?php if (!empty($admin['email'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('البريد الرسمي:', 'Official Email:')) ?></span>
                                <a href="mailto:<?= htmlspecialchars((string) $admin['email']) ?>" dir="ltr"><?= htmlspecialchars((string) $admin['email']) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($admin['phone'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('الهاتف والتحويلة:', 'Phone & Ext:')) ?></span>
                                <span dir="ltr"><?= htmlspecialchars((string) $admin['phone']) ?></span>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($admin['location'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('الموقع والمكتب:', 'Office Location:')) ?></span>
                                <span><?= htmlspecialchars((string) $admin['location']) ?></span>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <a href="mailto:<?= htmlspecialchars((string) ($admin['email'] ?? 'info@stu.edu.sd')) ?>" class="btn-side-action">
                    <span><?= htmlspecialchars(__t('تواصل مع الإدارة', 'Contact Administration')) ?></span>
                    <?= __t('&larr;', '&rarr;') ?>
                </a>
            </div>

            <?php if (!empty($relatedAdmins)): ?>
                <div class="admin-side-card">
                    <h3><?= htmlspecialchars(__t('إدارات عامة أخرى', 'Other Directorates')) ?></h3>
                    <div class="other-deanships-links">
                        <?php foreach (array_slice($relatedAdmins, 0, 5) as $radm): ?>
                            <?php if ((int) $radm['id'] !== (int) $admin['id']): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $radm['id'] ?>" class="other-deanship-pill">
                                    <span class="od-icon"><?= htmlspecialchars((string) ($radm['icon'] ?? '🏛️')) ?></span>
                                    <span class="od-name"><?= htmlspecialchars(Lang::term((string) $radm['name'])) ?></span>
                                    <span class="od-arrow"><?= __t('&larr;', '&rarr;') ?></span>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </aside>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
