<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$education = !empty($member['education_json']) ? json_decode((string) $member['education_json'], true) : [];
$courses = !empty($member['courses_json']) ? json_decode((string) $member['courses_json'], true) : [];
$pubs = !empty($member['publications_json']) ? json_decode((string) $member['publications_json'], true) : [];

$memberName = Lang::personName((string) ($member['name'] ?? ''));
$memberRank = Lang::term((string) ($member['title'] ?? 'عضو هيئة تدريس'));
$deptName = (string) ($member['department_name'] ?? '');
$collegeDisplayName = !empty($college) ? Lang::collegeName((string) $college['slug'], (string) $college['name']) : '';
$rawAvatar = (string) ($member['avatar_image'] ?? '');
$fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($memberName) . '&background=082B4C&color=fff&size=180';
$avatarSrc = !empty($rawAvatar) ? $rawAvatar : $fallbackAvatar;
?>

<!-- Faculty Profile Luxury Hero Stage -->
<section class="faculty-profile-hero">
    <div class="faculty-hero-container">
        
        <!-- Breadcrumbs -->
        <div class="portal-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <?php if (!empty($college)): ?>
                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>"><?= htmlspecialchars($collegeDisplayName) ?></a>
                <span class="sep">/</span>
                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>#faculty"><?= htmlspecialchars(__t('هيئة التدريس', 'Faculty')) ?></a>
            <?php else: ?>
                <span><?= htmlspecialchars(__t('هيئة التدريس', 'Faculty')) ?></span>
            <?php endif; ?>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($memberName) ?></span>
        </div>

        <div class="faculty-hero-card">
            <div class="faculty-hero-avatar-box">
                <img src="<?= htmlspecialchars($avatarSrc) ?>" 
                     alt="<?= htmlspecialchars($memberName) ?>" 
                     class="profile-main-avatar"
                     onerror="this.src='<?= htmlspecialchars($fallbackAvatar) ?>';">
                <span class="profile-rank-badge"><?= htmlspecialchars($memberRank) ?></span>
            </div>

            <div class="faculty-hero-info">
                <div class="faculty-badges-row">
                    <span class="dept-badge">🏛️ <?= htmlspecialchars($deptName) ?></span>
                    <?php if (!empty($college)): ?>
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>" class="college-ref-badge">
                            📍 <?= htmlspecialchars($collegeDisplayName) ?>
                        </a>
                    <?php endif; ?>
                    <span class="status-verified-badge">✓ <?= htmlspecialchars(__t('ملف أكاديمي معتمد', 'Verified Academic Profile')) ?></span>
                </div>

                <h1 class="faculty-profile-name"><?= htmlspecialchars($memberName) ?></h1>
                
                <p class="faculty-profile-lead-degree">
                    <strong><?= htmlspecialchars(__t('المؤهل الأكاديمي:', 'Academic Degree:')) ?></strong> <?= htmlspecialchars(Lang::term((string) ($member['degree'] ?? ''))) ?>
                </p>

                <p class="faculty-profile-lead-spec">
                    <strong><?= htmlspecialchars(__t('التخصص الدقيق:', 'Specialization:')) ?></strong> <?= htmlspecialchars((string) ($member['specialization'] ?? '')) ?>
                </p>

                <div class="faculty-hero-actions">
                    <?php if (!empty($member['email'])): ?>
                        <a href="mailto:<?= htmlspecialchars((string) $member['email']) ?>" class="btn-faculty-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <span><?= htmlspecialchars(__t('مراسلة البريد الجامعي', 'Send University Email')) ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($member['google_scholar'])): ?>
                        <a href="<?= htmlspecialchars((string) $member['google_scholar']) ?>" target="_blank" rel="noopener noreferrer" class="btn-faculty-secondary">
                            🎓 Google Scholar
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($member['research_gate'])): ?>
                        <a href="<?= htmlspecialchars((string) $member['research_gate']) ?>" target="_blank" rel="noopener noreferrer" class="btn-faculty-secondary">
                            🔬 ResearchGate
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($member['linkedin'])): ?>
                        <a href="<?= htmlspecialchars((string) $member['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn-faculty-secondary">
                            💼 LinkedIn
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Profile Body Section -->
<section class="faculty-body-section">
    <div class="faculty-body-container">
        
        <!-- Main Academic Record -->
        <main class="faculty-main-col">
            
            <!-- 1. Biography -->
            <?php if (!empty($member['bio'])): ?>
                <div class="faculty-card-block">
                    <h2 class="block-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"></circle><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"></path></svg>
                        <?= htmlspecialchars(__t('النبذة الأكاديمية والمهنية', 'Academic & Professional Biography')) ?>
                    </h2>
                    <p class="faculty-bio-paragraph"><?= htmlspecialchars((string) $member['bio']) ?></p>
                </div>
            <?php endif; ?>

            <!-- 2. Academic Degrees & Education Timeline -->
            <?php if (!empty($education) && is_array($education)): ?>
                <div class="faculty-card-block">
                    <h2 class="block-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        <?= htmlspecialchars(__t('المؤهلات العلمية والشهادات', 'Academic Qualifications & Degrees')) ?>
                    </h2>
                    <div class="education-timeline">
                        <?php foreach ($education as $edu): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <h3 class="timeline-degree"><?= htmlspecialchars((string) ($edu['degree'] ?? '')) ?></h3>
                                        <?php if (!empty($edu['year'])): ?>
                                            <span class="timeline-year"><?= htmlspecialchars((string) $edu['year']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <strong class="timeline-uni"><?= htmlspecialchars((string) ($edu['university'] ?? '')) ?></strong>
                                    <p class="timeline-field"><?= htmlspecialchars((string) ($edu['field'] ?? '')) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 3. Research Interests -->
            <?php if (!empty($member['research_interests'])): ?>
                <div class="faculty-card-block">
                    <h2 class="block-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <?= htmlspecialchars(__t('الاهتمامات والمجالات البحثية', 'Research Interests')) ?>
                    </h2>
                    <p class="faculty-interests-paragraph"><?= htmlspecialchars((string) $member['research_interests']) ?></p>
                </div>
            <?php endif; ?>

            <!-- 4. Taught Courses -->
            <?php if (!empty($courses) && is_array($courses)): ?>
                <div class="faculty-card-block">
                    <h2 class="block-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        <?= htmlspecialchars(__t('المقررات الدراسية الحالية', 'Current Taught Courses')) ?>
                    </h2>
                    <div class="courses-cards-grid">
                        <?php foreach ($courses as $c): ?>
                            <div class="course-profile-card">
                                <div class="course-card-top">
                                    <span class="course-code-pill"><?= htmlspecialchars((string) ($c['code'] ?? 'STU')) ?></span>
                                    <span class="course-hours"><?= htmlspecialchars((string) ($c['hours'] ?? __t('3 ساعات', '3 Credits'))) ?></span>
                                </div>
                                <h3 class="course-title"><?= htmlspecialchars((string) ($c['title'] ?? '')) ?></h3>
                                <span class="course-level"><?= htmlspecialchars((string) ($c['level'] ?? __t('مقرر معتمد', 'Accredited Course'))) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 5. Research Publications -->
            <?php if (!empty($pubs) && is_array($pubs)): ?>
                <div class="faculty-card-block">
                    <h2 class="block-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <?= htmlspecialchars(__t('الإنتاج العلمي والأوراق المنشورة', 'Scientific Publications')) ?>
                    </h2>
                    <div class="publications-list">
                        <?php foreach ($pubs as $idx => $pub): ?>
                            <div class="publication-item">
                                <span class="pub-number"><?= sprintf('%02d', $idx + 1) ?></span>
                                <div class="pub-content">
                                    <h3 class="pub-title"><?= htmlspecialchars((string) ($pub['title'] ?? '')) ?></h3>
                                    <span class="pub-journal"><?= htmlspecialchars((string) ($pub['journal'] ?? '')) ?></span>
                                    <?php if (!empty($pub['year'])): ?>
                                        <span class="pub-year">&bull; <?= htmlspecialchars((string) $pub['year']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <!-- Sidebar: Office Hours, Advisory, and Department Colleagues -->
        <aside class="faculty-sidebar-col">
            
            <!-- Advisory & Office Hours Box -->
            <div class="faculty-side-card">
                <h3><?= htmlspecialchars(__t('الساعات المكتبية والإرشاد', 'Office Hours & Advising')) ?></h3>
                <ul class="side-info-list">
                    <?php if (!empty($member['office_hours'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('مواعيد التواجد المكتبي:', 'Office Hours:')) ?></span>
                                <strong><?= htmlspecialchars((string) $member['office_hours']) ?></strong>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($member['office_location'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('المكتب والمقر:', 'Office Location:')) ?></span>
                                <span><?= htmlspecialchars((string) $member['office_location']) ?></span>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($member['email'])): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <div>
                                <span class="label"><?= htmlspecialchars(__t('البريد الإلكتروني:', 'Email:')) ?></span>
                                <a href="mailto:<?= htmlspecialchars((string) $member['email']) ?>" dir="ltr"><?= htmlspecialchars((string) $member['email']) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <a href="mailto:<?= htmlspecialchars((string) ($member['email'] ?? '')) ?>" class="btn-side-action">
                    <span><?= htmlspecialchars(__t('حجز موعد إرشاد أكاديمي', 'Book Academic Advising')) ?></span>
                    <?= __t('&larr;', '&rarr;') ?>
                </a>
            </div>

            <!-- Colleagues in College -->
            <?php if (!empty($colleagues)): ?>
                <div class="faculty-side-card">
                    <h3><?= htmlspecialchars(__t('أساتذة آخرون في الكلية', 'College Colleagues')) ?></h3>
                    <div class="colleagues-list">
                        <?php foreach (array_slice($colleagues, 0, 4) as $colleague): ?>
                            <?php 
                            $cName = Lang::personName((string) ($colleague['name'] ?? ''));
                            $cRank = Lang::term((string) ($colleague['title'] ?? 'عضو هيئة تدريس'));
                            $cAvatar = !empty($colleague['avatar_image']) ? $colleague['avatar_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($cName) . '&background=082B4C&color=fff&size=80';
                            ?>
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/faculty/<?= (int) $colleague['id'] ?>" class="colleague-item-pill">
                                <img src="<?= htmlspecialchars($cAvatar) ?>" alt="<?= htmlspecialchars($cName) ?>" class="colleague-img">
                                <div class="colleague-meta">
                                    <strong><?= htmlspecialchars($cName) ?></strong>
                                    <small><?= htmlspecialchars($cRank) ?></small>
                                </div>
                                <span class="colleague-arrow"><?= __t('&larr;', '&rarr;') ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </aside>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
