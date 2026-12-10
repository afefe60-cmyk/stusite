<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$units = !empty($deanship['units_json']) ? json_decode((string) $deanship['units_json'], true) : [];
$services = !empty($deanship['services_json']) ? json_decode((string) $deanship['services_json'], true) : [];
$dutiesList = array_filter(array_map('trim', explode('•', Lang::deanshipDuties((string) ($deanship['slug'] ?? ''), (string) ($deanship['duties'] ?? '')))));
$deanshipDisplayName = Lang::deanshipName((string) ($deanship['slug'] ?? ''), (string) ($deanship['name'] ?? ''));
$deanshipDescDisplay = Lang::deanshipDesc((string) ($deanship['slug'] ?? ''), (string) ($deanship['description'] ?? ''));
$deanshipDeanDisplay = Lang::personName((string) ($deanship['dean_name'] ?? ''));
?>

<style>
/* Responsive Design for Deanship Page */
@media (max-width: 1024px) {
    /* Tablet: 2 columns for grids */
    .deanship-duties-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
    .units-cards-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
    .services-list-container {
        grid-template-columns: 1fr !important;
    }
}

@media (max-width: 768px) {
    .deanship-top-section-grid {
        grid-template-columns: 1fr !important;
        gap: 1rem !important;
    }
    
    .deanship-dean-photo {
        width: 50px !important;
        height: 50px !important;
    }
    
    .deanship-vision-mission-grid {
        grid-template-columns: 1fr !important;
    }
    
    .deanship-hero-main-card {
        padding: 0.75rem !important;
    }
    
    .deanship-top-section {
        padding: 0.75rem 0 !important;
    }
    
    .deanship-dean-card {
        padding: 1rem !important;
    }
    
    .deanship-contact-card {
        padding: 1rem !important;
    }
    
    .deanship-vision-card {
        padding: 1rem !important;
    }
    
    /* Hero mobile layout */
    .deanship-hero-main-card > div {
        flex-wrap: wrap !important;
    }
    
    .deanship-hero-main-card .lead-pill {
        width: 100% !important;
        text-align: center !important;
        margin-top: 0.5rem !important;
    }
    
    /* Hide sidebar on mobile */
    .deanship-sidebar-col {
        display: none !important;
    }
    
    /* Adjust main column on mobile */
    .deanship-main-col {
        grid-column: 1 / -1 !important;
    }
    
    /* Dean's message mobile layout */
    .dean-message-mobile {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }
    
    .dean-message-mobile p {
        text-align: center !important;
    }
    
    /* Mobile: 1 column for all grids */
    .deanship-duties-grid {
        grid-template-columns: 1fr !important;
        gap: 0.75rem !important;
    }
    
    .units-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 0.75rem !important;
    }
    
    .services-list-container {
        grid-template-columns: 1fr !important;
    }
    
    /* Reduce padding on mobile */
    .deanship-section-box {
        padding: 1rem !important;
    }
    
    /* Manager photo size on mobile */
    .unit-head-row img {
        width: 35px !important;
        height: 35px !important;
    }
    
    /* Icon size on mobile */
    .unit-head-row svg {
        width: 16px !important;
        height: 16px !important;
    }
}

@media (max-width: 480px) {
    .deanship-hero-main-card {
        padding: 0.6rem !important;
    }
    
    .deanship-hero-main-card > div {
        gap: 0.4rem !important;
    }
    
    .deanship-hero-main-card > div > div:first-child {
        font-size: 1.25rem !important;
    }
    
    .deanship-hero-title {
        font-size: 1rem !important;
    }
    
    .deanship-hero-desc {
        font-size: 0.75rem !important;
    }
    
    .deanship-hero-main-card .lead-pill {
        padding: 0.3rem 0.5rem !important;
    }
    
    .deanship-hero-main-card .lead-pill span {
        font-size: 0.7rem !important;
    }
    
    .deanship-dean-photo {
        width: 45px !important;
        height: 45px !important;
    }
    
    /* Smaller padding on small mobile */
    .deanship-top-section {
        padding: 0.5rem 0 !important;
    }
    
    .deanship-dean-card {
        padding: 0.75rem !important;
    }
    
    .deanship-contact-card {
        padding: 0.75rem !important;
    }
    
    .deanship-vision-card {
        padding: 0.75rem !important;
    }
    
    .deanship-section-box {
        padding: 0.75rem !important;
    }
    
    /* Smaller gaps on small mobile */
    .deanship-top-section-grid {
        gap: 0.75rem !important;
    }
    
    /* Smaller fonts on small mobile */
    .section-subheading {
        font-size: 1rem !important;
    }
    
    /* Manager photo smaller on small mobile */
    .unit-head-row img {
        width: 30px !important;
        height: 30px !important;
    }
    
    /* Contact list items smaller padding */
    .deanship-contact-card li {
        padding: 0.25rem 0 !important;
    }
    
    /* Other deanships links smaller padding */
    .deanship-contact-card a {
        padding: 0.25rem 0.4rem !important;
    }
}
</style>

<!-- Minimal Hero (Top) -->
<section class="deanship-single-hero">
    <div class="deanship-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/deanships"><?= htmlspecialchars(__t('عمادات الجامعة', 'University Deanships')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($deanshipDisplayName) ?></span>
        </div>

        <div class="deanship-hero-main-card" style="padding:0.75rem 1rem;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.03);">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <div style="display:flex;align-items:center;gap:0.5rem;flex:1;">
                    <span style="font-size:1.1rem;"><?= htmlspecialchars((string) ($deanship['icon'] ?? '🎓')) ?></span>
                    <h1 class="deanship-hero-title" style="margin:0;font-size:1rem;line-height:1.3;color:#082B4C;"><?= htmlspecialchars($deanshipDisplayName) ?></h1>
                </div>
                <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.75rem;color:#64748b;">
                    <span><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?></span>
                    <strong style="color:#082B4C;"><?= htmlspecialchars($deanshipDeanDisplay) ?></strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Two Column Layout: Right (Dean's Message + Vision/Mission) & Left (Contact + Other Deanships) -->
<section class="deanship-top-section" style="background:#f8fafc;padding:1.5rem 0;border-bottom:1px solid #eef2f7;">
    <div style="max-width:1200px;margin:0 auto;padding:0 1.5rem;">
        <div class="deanship-top-section-grid" style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
            
            <!-- Right Column: Dean's Message & Vision/Mission -->
            <div style="display:flex;flex-direction:column;gap:1rem;">
                
                <!-- Dean's Message -->
                <?php if (!empty($deanship['dean_message'])): ?>
                <div class="deanship-dean-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:1.25rem;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                    <div style="display:flex;flex-direction:column;gap:0.75rem;">
                        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:0.5rem;border-bottom:1px solid #eef2f7;padding-bottom:0.5rem;">
                            <div>
                                <span class="sub-kicker" style="display:inline-block;font-size:0.65rem;font-weight:700;color:#0086BF;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.2rem;"><?= htmlspecialchars(__t('كلمة العميد', "Dean's Message")) ?></span>
                                <h3 style="margin:0.2rem 0 0;font-size:1rem;color:#082B4C;line-height:1.3;"><?= htmlspecialchars(__t('رسالة ترحيبية من العميد', 'Welcome Message from the Dean')) ?></h3>
                            </div>
                            <span style="font-size:1.25rem;line-height:1;color:#C79939;font-family:Georgia,serif;" aria-hidden="true">❝</span>
                        </div>
                        <div class="dean-message-mobile" style="display:flex;gap:0.75rem;align-items:flex-start;">
                            <?php if (!empty($deanship['dean_photo'])): ?>
                                <div class="deanship-dean-photo" style="width:60px;height:60px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#082B4C,#0086BF);box-shadow:0 3px 8px rgba(8,43,76,0.12);">
                                    <img src="<?= htmlspecialchars((string) $deanship['dean_photo']) ?>" alt="<?= htmlspecialchars($deanshipDeanDisplay) ?>" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block;">
                                </div>
                            <?php else: ?>
                                <div class="deanship-dean-photo" style="width:60px;height:60px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#082B4C,#0086BF);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 3px 8px rgba(8,43,76,0.12);">
                                    <span>🎓</span>
                                </div>
                            <?php endif; ?>
                            <div style="flex:1;">
                                <p style="margin:0;font-size:0.85rem;line-height:1.5;color:#334155;word-wrap:break-word;overflow-wrap:break-word;">&ldquo;<?= htmlspecialchars((string) $deanship['dean_message']) ?>&rdquo;</p>
                                <div style="margin-top:0.5rem;">
                                    <strong style="color:#082B4C;font-size:0.8rem;"><?= htmlspecialchars($deanshipDeanDisplay) ?></strong>
                                    <?php if (!empty($deanship['contact_email'])): ?>
                                        <span style="color:#64748b;margin-right:0.5rem;">•</span>
                                        <a href="mailto:<?= htmlspecialchars((string) $deanship['contact_email']) ?>" style="color:#0086BF;text-decoration:none;font-size:0.8rem;word-break:break-all;"><?= htmlspecialchars((string) $deanship['contact_email']) ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Vision & Mission -->
                <?php if (!empty($deanship['vision']) || !empty($deanship['mission'])): ?>
                <div class="deanship-vision-mission-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0.75rem;">
                    <?php if (!empty($deanship['vision'])): ?>
                        <div class="deanship-vision-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size:1.5rem;margin-bottom:0.4rem;">👁️</div>
                            <h3 style="margin:0 0 0.4rem;color:#082B4C;font-size:0.9rem;"><?= htmlspecialchars(__t('رؤية العمادة', 'Deanship Vision')) ?></h3>
                            <p style="margin:0;color:#64748b;line-height:1.5;font-size:0.8rem;word-wrap:break-word;"><?= htmlspecialchars((string) $deanship['vision']) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($deanship['mission'])): ?>
                        <div class="deanship-vision-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size:1.5rem;margin-bottom:0.4rem;">🎯</div>
                            <h3 style="margin:0 0 0.4rem;color:#082B4C;font-size:0.9rem;"><?= htmlspecialchars(__t('رسالة العمادة', 'Deanship Mission')) ?></h3>
                            <p style="margin:0;color:#64748b;line-height:1.5;font-size:0.8rem;word-wrap:break-word;"><?= htmlspecialchars((string) $deanship['mission']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <!-- Left Column: Contact Info & Other Deanships -->
            <div style="display:flex;flex-direction:column;gap:1rem;">
                
                <!-- Contact Info (Vertical) -->
                <div class="deanship-contact-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                    <h3 style="margin:0 0 0.6rem;color:#082B4C;font-size:0.9rem;"><?= htmlspecialchars(__t('معلومات الاتصال', 'Contact Information')) ?></h3>
                    <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:0.4rem;">
                        <?php if (!empty($deanship['dean_name'])): ?>
                            <li style="display:flex;align-items:center;gap:0.5rem;padding:0.3rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span style="color:#334155;font-size:0.8rem;"><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?> <strong><?= htmlspecialchars($deanshipDeanDisplay) ?></strong></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['contact_email'])): ?>
                            <li style="display:flex;align-items:center;gap:0.5rem;padding:0.3rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                <a href="mailto:<?= htmlspecialchars((string) $deanship['contact_email']) ?>" style="color:#0086BF;text-decoration:none;word-break:break-all;font-size:0.8rem;" dir="ltr"><?= htmlspecialchars((string) $deanship['contact_email']) ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['phone'])): ?>
                            <li style="display:flex;align-items:center;gap:0.5rem;padding:0.3rem 0;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                <span style="color:#334155;word-break:break-all;font-size:0.8rem;" dir="ltr"><?= htmlspecialchars((string) $deanship['phone']) ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Other Deanships -->
                <?php if (!empty($allDeanships)): ?>
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                    <h3 style="margin:0 0 0.6rem;color:#082B4C;font-size:0.9rem;"><?= htmlspecialchars(__t('عمادات الجامعة الأخرى', 'Other University Deanships')) ?></h3>
                    <div style="display:flex;flex-direction:column;gap:0.3rem;">
                        <?php foreach ($allDeanships as $od): ?>
                            <?php if ($od['slug'] !== $deanship['slug']): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $od['slug']) ?>" style="display:flex;align-items:center;gap:0.5rem;padding:0.35rem 0.5rem;background:#f8fafc;border-radius:6px;text-decoration:none;color:inherit;transition:background 0.2s;">
                                    <span style="font-size:1rem;"><?= htmlspecialchars((string) ($od['icon'] ?? '🎓')) ?></span>
                                    <span style="flex:1;color:#334155;font-size:0.8rem;"><?= htmlspecialchars(Lang::deanshipName((string) $od['slug'], (string) $od['name'])) ?></span>
                                    <span style="color:#0086BF;"><?= __t('&larr;', '&rarr;') ?></span>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<!-- Deanship Main Content (Bottom) -->
<section class="deanship-body-section">
    <div class="deanship-body-container">
        
        <!-- Main Column -->
        <main class="deanship-main-col">
            
            <!-- Duties and Responsibilities -->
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

            <!-- Sub-units and Divisions -->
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

            <!-- Affiliated Administrations -->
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

            <!-- Electronic Services & Downloads -->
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

        <!-- Right Sidebar: Quick Links (Hidden on Mobile) -->
        <aside class="deanship-sidebar-col">
            
            <!-- Student Pass Link -->
            <?php if (($deanship['slug'] ?? '') === 'student-affairs'): ?>
                <div class="deanship-side-card">
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass" class="btn-side-action" style="background:#0f766e;color:#fff;border-color:#0f766e;">
                        <span>🎓 <?= htmlspecialchars(__t('بوابة بطاقة الطالب (STU Pass)', 'STU Pass Digital ID Portal')) ?></span>
                        <?= __t('&larr;', '&rarr;') ?>
                    </a>
                </div>
            <?php endif; ?>

            <!-- Email Contact -->
            <div class="deanship-side-card">
                <a href="mailto:<?= htmlspecialchars((string) ($deanship['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="btn-side-action">
                    <span><?= htmlspecialchars(__t('مراسلة العمادة إلكترونياً', 'Email Deanship')) ?></span>
                    <?= __t('&larr;', '&rarr;') ?>
                </a>
            </div>

        </aside>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
