<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$units = !empty($deanship['units_json']) ? json_decode((string) $deanship['units_json'], true) : [];
$services = !empty($deanship['services_json']) ? json_decode((string) $deanship['services_json'], true) : [];
$dutiesList = array_filter(array_map('trim', explode('•', Lang::deanshipDuties((string) ($deanship['slug'] ?? ''), (string) ($deanship['duties'] ?? '')))));
$deanshipDisplayName = Lang::deanshipName((string) ($deanship['slug'] ?? ''), (string) ($deanship['name'] ?? ''));
$deanshipDescDisplay = Lang::deanshipDesc((string) ($deanship['slug'] ?? ''), (string) ($deanship['description'] ?? ''));
$deanshipDeanDisplay = Lang::personName((string) ($deanship['dean_name'] ?? ''));
?>

<!-- Deanship Dedicated Luxury Hero -->
<section class="deanship-single-hero">
    <div class="deanship-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/deanships"><?= htmlspecialchars(__t('عمادات الجامعة', 'University Deanships')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($deanshipDisplayName) ?></span>
        </div>

        <div class="deanship-hero-main-card">
            <div class="deanship-hero-icon-box">
                <span><?= htmlspecialchars((string) ($deanship['icon'] ?? '🎓')) ?></span>
            </div>
            <div class="deanship-hero-content">
                <span class="deanship-hero-kicker"><?= htmlspecialchars(__t('عمادة مستقلة • جامعة السودان التقانية', 'Independent Deanship • Sudan Technological University')) ?></span>
                <h1 class="deanship-hero-title"><?= htmlspecialchars($deanshipDisplayName) ?></h1>
                <p class="deanship-hero-desc"><?= htmlspecialchars($deanshipDescDisplay) ?></p>

                <div class="deanship-lead-badge-strip">
                    <div class="lead-pill">
                        <?php if (!empty($deanship['dean_photo'])): ?>
                            <img src="<?= htmlspecialchars((string) $deanship['dean_photo']) ?>" alt="<?= htmlspecialchars($deanshipDeanDisplay) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;object-position:center 20%;border:2px solid rgba(255,255,255,0.8);">
                        <?php else: ?>
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <?php endif; ?>
                        <span><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?> <strong><?= htmlspecialchars($deanshipDeanDisplay) ?></strong></span>
                    </div>
                    <?php if (!empty($deanship['location'])): ?>
                        <div class="lead-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span><?= htmlspecialchars((string) $deanship['location']) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($deanship['office_hours'])): ?>
                        <div class="lead-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <span><?= htmlspecialchars((string) $deanship['office_hours']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deanship Main Two-Column Layout -->
<section class="deanship-body-section">
    <div class="deanship-body-container">
        
        <!-- Right Column: Core Details & Services -->
        <main class="deanship-main-col">
            
            <!-- 1. Dean's Message -->
            <?php if (!empty($deanship['dean_message'])): ?>
                <div class="deanship-section-box deanship-dean-quote-box">
                    <div class="quote-header">
                        <div class="quote-dean-badge">
                            <?php if (!empty($deanship['dean_photo'])): ?>
                                <img src="<?= htmlspecialchars((string) $deanship['dean_photo']) ?>" alt="<?= htmlspecialchars($deanshipDeanDisplay) ?>" style="width:100px;height:100px;border-radius:50%;object-fit:cover;object-position:center 20%;border:3px solid #0086BF;flex-shrink:0;">
                            <?php else: ?>
                                <span class="dean-avatar-letter" style="width:100px;height:100px;font-size:2.5rem;"><?= mb_substr((string) $deanship['dean_name'], 0, 1) ?></span>
                            <?php endif; ?>
                            <div>
                                <strong><?= htmlspecialchars(__t('كلمة عمادة الكيان', 'Dean’s Word')) ?></strong>
                                <small><?= htmlspecialchars((string) $deanship['dean_name']) ?></small>
                            </div>
                        </div>
                    </div>
                    <blockquote class="deanship-quote-text">
                        &ldquo;<?= htmlspecialchars((string) $deanship['dean_message']) ?>&rdquo;
                    </blockquote>
                </div>
            <?php endif; ?>

            <!-- 2. Vision & Mission -->
            <?php if (!empty($deanship['vision']) || !empty($deanship['mission'])): ?>
                <div class="vision-mission-grid">
                    <?php if (!empty($deanship['vision'])): ?>
                        <div class="vm-card vm-vision">
                            <div class="vm-icon">👁️</div>
                            <h3><?= htmlspecialchars(__t('رؤية العمادة', 'Deanship Vision')) ?></h3>
                            <p><?= htmlspecialchars((string) $deanship['vision']) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($deanship['mission'])): ?>
                        <div class="vm-card vm-mission">
                            <div class="vm-icon">🎯</div>
                            <h3><?= htmlspecialchars(__t('رسالة العمادة', 'Deanship Mission')) ?></h3>
                            <p><?= htmlspecialchars((string) $deanship['mission']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- 3. Duties and Responsibilities -->
            <?php if (!empty($dutiesList)): ?>
                <div class="deanship-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('المهام والاختصاصات التنفيذية', 'Executive Duties & Mandate')) ?></h2>
                    <div class="deanship-duties-grid">
                        <?php foreach ($dutiesList as $idx => $duty): ?>
                            <div class="duty-item">
                                <span class="duty-num"><?= sprintf('%02d', $idx + 1) ?></span>
                                <p><?= htmlspecialchars($duty) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 4. Sub-units and Divisions -->
            <?php if (!empty($units) && is_array($units)): ?>
                <div class="deanship-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('الأقسام والشعب التابعة للعمادة', 'Affiliated Divisions & Sections')) ?></h2>
                    <div class="units-cards-grid">
                        <?php foreach ($units as $u): ?>
                            <div class="unit-detail-card">
                                <div class="unit-card-top">
                                    <span class="unit-badge"><?= htmlspecialchars(__t('قسم تنفيذي', 'Executive Section')) ?></span>
                                    <h4><?= htmlspecialchars((string) ($u['name'] ?? '')) ?></h4>
                                </div>
                                <?php if (!empty($u['head'])): ?>
                                    <div class="unit-head-row">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span><?= htmlspecialchars(__t('مسؤول القسم:', 'Section Head:')) ?> <strong><?= htmlspecialchars((string) $u['head']) ?></strong></span>
                                    </div>
                                <?php endif; ?>
                                <p class="unit-desc"><?= htmlspecialchars((string) ($u['desc'] ?? '')) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 5. Affiliated Administrations -->
            <?php if (!empty($administrations) && is_array($administrations)): ?>
                <div class="deanship-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('الإدارات التابعة للعمادة', 'Affiliated Administrations')) ?></h2>
                    <div class="units-cards-grid">
                        <?php foreach ($administrations as $admin): ?>
                            <div class="unit-detail-card">
                                <div class="unit-card-top">
                                    <span class="unit-badge" style="background:#e8f0fe;color:#0b5daa;border-color:#bfdbfe;"><?= htmlspecialchars(__t('إدارة تابعة', 'Affiliated Administration')) ?></span>
                                    <h4><?= htmlspecialchars((string) ($admin['name'] ?? '')) ?></h4>
                                </div>
                                <?php if (!empty($admin['manager_name'])): ?>
                                    <div class="unit-head-row" style="align-items:center;gap:8px;">
                                        <?php if (!empty($admin['manager_photo'])): ?>
                                            <img src="<?= htmlspecialchars((string) $admin['manager_photo']) ?>" alt="<?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1px solid #cbd5e1;">
                                        <?php else: ?>
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars(__t('المدير:', 'Manager:')) ?> <strong><?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?></strong></span>
                                    </div>
                                <?php endif; ?>
                                <p class="unit-desc"><?= htmlspecialchars((string) ($admin['description'] ?? '')) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 6. Electronic Services & Downloads -->
            <?php if (!empty($services) && is_array($services)): ?>
                <div class="deanship-section-box">
                    <h2 class="section-subheading"><?= htmlspecialchars(__t('دليل الخدمات والنماذج الطلابية', 'Services & Student Forms')) ?></h2>
                    <div class="services-list-container">
                        <?php foreach ($services as $srv): ?>
                            <div class="service-row-card">
                                <div class="service-main-info">
                                    <span class="service-type-tag"><?= htmlspecialchars((string) ($srv['type'] ?? __t('خدمة', 'Service'))) ?></span>
                                    <h4><?= htmlspecialchars((string) ($srv['title'] ?? '')) ?></h4>
                                    <p><?= htmlspecialchars((string) ($srv['desc'] ?? '')) ?></p>
                                </div>
                                <div class="service-action">
                                    <a href="mailto:<?= htmlspecialchars((string) ($deanship['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="btn-service-request">
                                        <span><?= htmlspecialchars(__t('طلب الخدمة', 'Request Service')) ?></span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <!-- Left Sidebar: Contact & Quick Links -->
        <aside class="deanship-sidebar-col">
            
            <!-- Direct Contact Card -->
            <div class="deanship-side-card deanship-contact-box">
                <h3><?= htmlspecialchars(__t('معلومات الاتصال المباشر', 'Direct Contact Info')) ?></h3>
                <ul class="side-contact-list">
                    <?php if (!empty($deanship['contact_email'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('البريد الإلكتروني:', 'Email:')) ?></span>
                                <a href="mailto:<?= htmlspecialchars((string) $deanship['contact_email']) ?>" dir="ltr"><?= htmlspecialchars((string) $deanship['contact_email']) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($deanship['phone'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('الهاتف والتحويلة:', 'Phone & Ext:')) ?></span>
                                <span dir="ltr"><?= htmlspecialchars((string) $deanship['phone']) ?></span>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($deanship['location'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('المقر والمكتب:', 'Office Location:')) ?></span>
                                <span><?= htmlspecialchars((string) $deanship['location']) ?></span>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if (($deanship['slug'] ?? '') === 'student-affairs'): ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass" class="btn-side-action" style="margin-bottom:10px;background:#0f766e;color:#fff;border-color:#0f766e;">
                        <span>🎓 <?= htmlspecialchars(__t('بوابة بطاقة الطالب (STU Pass)', 'STU Pass Digital ID Portal')) ?></span>
                        <?= __t('&larr;', '&rarr;') ?>
                    </a>
                <?php endif; ?>

                <a href="mailto:<?= htmlspecialchars((string) ($deanship['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="btn-side-action">
                    <span><?= htmlspecialchars(__t('مراسلة العمادة إلكترونياً', 'Email Deanship')) ?></span>
                    <?= __t('&larr;', '&rarr;') ?>
                </a>
            </div>

            <!-- Other Deanships Quick Switcher -->
            <?php if (!empty($allDeanships)): ?>
                <div class="deanship-side-card">
                    <h3><?= htmlspecialchars(__t('عمادات الجامعة الأخرى', 'Other University Deanships')) ?></h3>
                    <div class="other-deanships-links">
                        <?php foreach ($allDeanships as $od): ?>
                            <?php if ($od['slug'] !== $deanship['slug']): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $od['slug']) ?>" class="other-deanship-pill">
                                    <span class="od-icon"><?= htmlspecialchars((string) ($od['icon'] ?? '🎓')) ?></span>
                                    <span class="od-name"><?= htmlspecialchars(Lang::deanshipName((string) $od['slug'], (string) $od['name'])) ?></span>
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
