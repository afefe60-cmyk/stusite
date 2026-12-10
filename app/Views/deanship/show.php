<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$units = !empty($deanship['units_json']) ? json_decode((string) $deanship['units_json'], true) : [];
$services = !empty($deanship['services_json']) ? json_decode((string) $deanship['services_json'], true) : [];
$dutiesList = array_filter(array_map('trim', explode('•', Lang::deanshipDuties((string) ($deanship['slug'] ?? ''), (string) ($deanship['duties'] ?? '')))));
$deanshipDisplayName = Lang::deanshipName((string) ($deanship['slug'] ?? ''), (string) ($deanship['name'] ?? ''));
$deanshipDescDisplay = Lang::deanshipDesc((string) ($deanship['slug'] ?? ''), (string) ($deanship['description'] ?? ''));
$deanshipDeanDisplay = Lang::personName((string) ($deanship['dean_name'] ?? ''));
?>

<!-- Deanship Dedicated Luxury Hero (Top) -->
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
                        <span><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?> <strong><?= htmlspecialchars($deanshipDeanDisplay) ?></strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Two Column Layout: Right (Dean's Message + Vision/Mission) & Left (Contact + Other Deanships) -->
<section style="background:#f8fafc;padding:2rem 0;border-bottom:1px solid #eef2f7;">
    <div style="max-width:1200px;margin:0 auto;padding:0 1.5rem;">
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:2rem;align-items:start;">
            
            <!-- Right Column: Dean's Message & Vision/Mission -->
            <div style="display:flex;flex-direction:column;gap:1.5rem;">
                
                <!-- Dean's Message -->
                <?php if (!empty($deanship['dean_message'])): ?>
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:0.5rem;border-bottom:1px solid #eef2f7;padding-bottom:0.75rem;">
                            <div>
                                <span class="sub-kicker" style="display:inline-block;font-size:0.7rem;font-weight:700;color:#0086BF;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;"><?= htmlspecialchars(__t('كلمة العميد', "Dean's Message")) ?></span>
                                <h3 style="margin:0.25rem 0 0;font-size:1.2rem;color:#082B4C;line-height:1.35;"><?= htmlspecialchars(__t('رسالة ترحيبية من العميد', 'Welcome Message from the Dean')) ?></h3>
                            </div>
                            <span style="font-size:1.5rem;line-height:1;color:#C79939;font-family:Georgia,serif;" aria-hidden="true">❝</span>
                        </div>
                        <div style="display:flex;gap:1rem;align-items:flex-start;">
                            <?php if (!empty($deanship['dean_photo'])): ?>
                                <div style="width:80px;height:80px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#082B4C,#0086BF);box-shadow:0 4px 12px rgba(8,43,76,0.15);">
                                    <img src="<?= htmlspecialchars((string) $deanship['dean_photo']) ?>" alt="<?= htmlspecialchars($deanshipDeanDisplay) ?>" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block;">
                                </div>
                            <?php else: ?>
                                <div style="width:80px;height:80px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#082B4C,#0086BF);color:#fff;display:flex;align-items:center;justify-content:center;font-size:2rem;box-shadow:0 4px 12px rgba(8,43,76,0.15);">
                                    <span>🎓</span>
                                </div>
                            <?php endif; ?>
                            <div style="flex:1;">
                                <p style="margin:0;font-size:0.95rem;line-height:1.7;color:#334155;">&ldquo;<?= htmlspecialchars((string) $deanship['dean_message']) ?>&rdquo;</p>
                                <div style="margin-top:0.75rem;">
                                    <strong style="color:#082B4C;"><?= htmlspecialchars($deanshipDeanDisplay) ?></strong>
                                    <?php if (!empty($deanship['contact_email'])): ?>
                                        <span style="color:#64748b;margin-right:0.5rem;">•</span>
                                        <a href="mailto:<?= htmlspecialchars((string) $deanship['contact_email']) ?>" style="color:#0086BF;text-decoration:none;font-size:0.9rem;"><?= htmlspecialchars((string) $deanship['contact_email']) ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Vision & Mission -->
                <?php if (!empty($deanship['vision']) || !empty($deanship['mission'])): ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1rem;">
                    <?php if (!empty($deanship['vision'])): ?>
                        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.25rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                            <div style="font-size:1.75rem;margin-bottom:0.5rem;">👁️</div>
                            <h3 style="margin:0 0 0.5rem;color:#082B4C;font-size:1rem;"><?= htmlspecialchars(__t('رؤية العمادة', 'Deanship Vision')) ?></h3>
                            <p style="margin:0;color:#64748b;line-height:1.6;font-size:0.9rem;"><?= htmlspecialchars((string) $deanship['vision']) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($deanship['mission'])): ?>
                        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.25rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                            <div style="font-size:1.75rem;margin-bottom:0.5rem;">🎯</div>
                            <h3 style="margin:0 0 0.5rem;color:#082B4C;font-size:1rem;"><?= htmlspecialchars(__t('رسالة العمادة', 'Deanship Mission')) ?></h3>
                            <p style="margin:0;color:#64748b;line-height:1.6;font-size:0.9rem;"><?= htmlspecialchars((string) $deanship['mission']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <!-- Left Column: Contact Info & Other Deanships -->
            <div style="display:flex;flex-direction:column;gap:1.5rem;">
                
                <!-- Contact Info (Vertical) -->
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                    <h3 style="margin:0 0 1rem;color:#082B4C;font-size:1.1rem;"><?= htmlspecialchars(__t('معلومات الاتصال', 'Contact Information')) ?></h3>
                    <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:0.75rem;">
                        <?php if (!empty($deanship['dean_name'])): ?>
                            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span style="color:#334155;"><?= htmlspecialchars(__t('العميد:', 'Dean:')) ?> <strong><?= htmlspecialchars($deanshipDeanDisplay) ?></strong></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['contact_email'])): ?>
                            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                <a href="mailto:<?= htmlspecialchars((string) $deanship['contact_email']) ?>" style="color:#0086BF;text-decoration:none;" dir="ltr"><?= htmlspecialchars((string) $deanship['contact_email']) ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['phone'])): ?>
                            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                <span style="color:#334155;" dir="ltr"><?= htmlspecialchars((string) $deanship['phone']) ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['location'])): ?>
                            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                <span style="color:#334155;"><?= htmlspecialchars((string) $deanship['location']) ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($deanship['office_hours'])): ?>
                            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0086BF" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span style="color:#334155;"><?= htmlspecialchars((string) $deanship['office_hours']) ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Other Deanships -->
                <?php if (!empty($allDeanships)): ?>
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                    <h3 style="margin:0 0 1rem;color:#082B4C;font-size:1.1rem;"><?= htmlspecialchars(__t('عمادات الجامعة الأخرى', 'Other University Deanships')) ?></h3>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <?php foreach ($allDeanships as $od): ?>
                            <?php if ($od['slug'] !== $deanship['slug']): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $od['slug']) ?>" style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;background:#f8fafc;border-radius:8px;text-decoration:none;color:inherit;transition:background 0.2s;">
                                    <span style="font-size:1.25rem;"><?= htmlspecialchars((string) ($od['icon'] ?? '🎓')) ?></span>
                                    <span style="flex:1;color:#334155;"><?= htmlspecialchars(Lang::deanshipName((string) $od['slug'], (string) $od['name'])) ?></span>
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

        <!-- Right Sidebar: Quick Links -->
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
