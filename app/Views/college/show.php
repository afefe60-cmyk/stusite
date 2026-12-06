<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$deptCount = count($departments ?? []);
$facultyCount = count($faculty ?? []);
$adminCount = count($administrations ?? []);
$itemsCount = count($items ?? []);
$newsCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'news'));
$eventsCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'event'));
$articlesCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'article'));

$typeBadges = [
    'news' => ['label' => __t('خبر', 'News'), 'class' => 'badge-news'],
    'event' => ['label' => __t('فعالية', 'Event'), 'class' => 'badge-event'],
    'article' => ['label' => __t('مقال', 'Article'), 'class' => 'badge-article'],
];

$collegeDisplayName = Lang::collegeName((string) ($college['slug'] ?? ''), (string) ($college['name'] ?? ''));
$collegeStateDisplay = Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'));
$collegeCityDisplay = Lang::term((string) ($college['city'] ?? 'الخرطوم'));
$coverImg = !empty($college['cover_image']) ? $college['cover_image'] : $config['base_url'] . '/public/assets/images/hero/slide1.jpg';
$galleryImg = !empty($college['gallery_image']) ? $college['gallery_image'] : $config['base_url'] . '/public/assets/images/hero/slide2.jpg';
?>

<!-- 1. COLLEGE CINEMATIC HERO (Unified with University Homepage) -->
<section class="luxury-hero-section">
    <div class="hero-slider-container">
        <div
            class="hero-slide active"
            data-bg="<?= htmlspecialchars($coverImg) ?>"
            style="background-image: url('<?= htmlspecialchars($coverImg, ENT_QUOTES, 'UTF-8') ?>'); background-position: center center; background-size: cover; background-repeat: no-repeat;"
        >
            <div class="hero-content-wrapper">
                <div class="college-hero-breadcrumb" style="margin-bottom: 14px;">
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
                    <span class="sep">/</span>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/#colleges"><?= htmlspecialchars(__t('الكليات', 'Colleges')) ?></a>
                    <span class="sep">/</span>
                    <span class="current"><?= htmlspecialchars($collegeDisplayName) ?></span>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 18px;">
                    <span class="hero-kicker-badge" style="margin-bottom: 0;">
                        <span class="hkb-dot"></span>
                        <span><?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 209, 102, 0.18); color: #fde68a; border: 1px solid rgba(255, 209, 102, 0.4); padding: 6px 14px; border-radius: 999px; font-size: 0.85rem; font-weight: 700;">
                        📍 <?= htmlspecialchars($collegeStateDisplay) ?> &bull; <?= htmlspecialchars($collegeCityDisplay) ?>
                    </span>
                    <?php if (!empty($college['dean'])): ?>
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25); padding: 6px 14px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; color: #ffffff;">
                            👤 <?= htmlspecialchars(__t('عميد الكلية:', 'Dean:')) ?> <?= htmlspecialchars(Lang::personName((string) $college['dean'])) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="hero-main-title"><?= htmlspecialchars($collegeDisplayName) ?></h1>

                <p class="hero-subtitle">
                    <?= htmlspecialchars(Lang::isEnglish() ? $collegeDisplayName . ' — ' . $collegeStateDisplay : (string) ($college['headline'] ?? '')) ?>
                </p>

                <div class="hero-cta-buttons">
                    <a href="#programs" class="hero-btn hero-btn-primary">
                        <span><?= htmlspecialchars(__t('البرامج والتخصصات', 'Programs & Departments')) ?> (<?= $deptCount ?>)</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>/contact" class="hero-btn hero-btn-secondary">
                        <span><?= htmlspecialchars(__t('تواصل مع الكلية', 'Contact College')) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. SEAMLESS EDITORIAL HIGHLIGHTS RIBBON (Same as Homepage) -->
<section class="stats-ribbon-section">
    <div class="stats-ribbon-container">
        <div class="stats-ribbon-grid">
            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $deptCount ?>"><?= $deptCount ?></div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t(($deptCount >= 3 && $deptCount <= 10) ? 'أقسام وبرامج أكاديمية' : 'قسماً وبرنامجاً أكاديمياً', 'Academic Departments')) ?></strong>
                    <small><?= htmlspecialchars(__t('التخصصات المعتمدة والدرجات العلمية', 'Accredited specializations & degrees')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $facultyCount ?>"><?= $facultyCount ?></div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t(($facultyCount >= 3 && $facultyCount <= 10) ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس', 'Faculty Members')) ?></strong>
                    <small><?= htmlspecialchars(__t('أساتذة وخبراء في التعليم التطبيقي', 'Professors & applied science experts')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $adminCount ?>"><?= $adminCount ?></div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t(($adminCount >= 3 && $adminCount <= 10) ? 'وحدات وإدارات بالكلية' : 'وحدة وإدارة بالكلية', 'College Units')) ?></strong>
                    <small><?= htmlspecialchars(__t('شؤون الطلاب والمعامل والتسجيل', 'Student affairs, labs & registrar')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $itemsCount ?>"><?= $itemsCount ?></div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t(($itemsCount >= 3 && $itemsCount <= 10) ? 'منشورات وأنشطة' : 'منشوراً ونشاطاً', 'Publications & News')) ?></strong>
                    <small><?= htmlspecialchars(__t('أخبار وفعاليات ومقالات الكلية', 'College news, events & research')) ?></small>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- 3. EDITORIAL ABOUT & DEAN'S MESSAGE SECTION (Same 2-Column Spread as Homepage) -->
<section class="editorial-about-section" id="about-college">
    <div class="editorial-about-container">
        <div class="editorial-about-grid">
            <div class="about-lead-column">
                <span class="sub-kicker"><?= htmlspecialchars(__t('عن الكلية', 'About College')) ?></span>
                <h2><?= htmlspecialchars(__t('بيئة تعليمية تقانية متكاملة ورؤية أكاديمية واعدة', 'Integrated Technological Learning & Academic Vision')) ?></h2>
                <p class="about-lead-text">
                    <?= nl2br(htmlspecialchars((string) ($college['about'] ?? ''))) ?>
                </p>

                <?php if (!empty($college['dean'])): ?>
                    <div style="margin: 1.25rem 0; padding: 1rem 1.25rem; background: #f8fafc; border-inline-start: 4px solid #C79939; border-radius: 12px;">
                        <strong style="display: block; color: #082B4C; font-size: 1rem; margin-bottom: 6px;">
                            <?= htmlspecialchars(__t('كلمة عمادة الكلية', 'Dean’s Message')) ?>
                        </strong>
                        <p style="margin: 0; color: #334155; font-size: 0.95rem; line-height: 1.75;">
                            <?php if (Lang::isEnglish()): ?>
                                &ldquo;Welcome to <?= htmlspecialchars($collegeDisplayName) ?>, where we are committed to modern labs and hands-on training to prepare competitive graduates.&rdquo;
                            <?php else: ?>
                                &ldquo;نرحب بطلابنا وباحثينا في رحاب <?= htmlspecialchars((string) $college['name']) ?>، حيث نلتزم بتوفير أحدث الوسائل التعليمية والمعامل الميدانية التي تصنع خريجاً قادراً على المنافسة محلياً ودولياً.&rdquo;
                            <?php endif; ?>
                        </p>
                        <small style="display: block; margin-top: 8px; font-weight: 700; color: #0b5daa;">
                            — <?= htmlspecialchars(Lang::personName((string) $college['dean'])) ?>
                        </small>
                    </div>
                <?php endif; ?>

                <div class="about-accreditation-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span><?= htmlspecialchars(__t('كلية معتمدة ضمن جامعة السودان التقانية', 'Accredited College of Sudan Technological University')) ?></span>
                </div>
            </div>

            <div class="about-pillars-column">
                <article class="pillar-strip-item">
                    <div class="psi-icon-box"><span>🎓</span></div>
                    <div class="psi-body">
                        <h3><?= htmlspecialchars(__t('التميز والاعتماد الأكاديمي', 'Academic Excellence & Accreditation')) ?></h3>
                        <p><?= htmlspecialchars(__t('مناهج دراسية متطورة تم إعدادها وفق معايير الجودة والاعتماد الأكاديمي لتزويد الطلاب بأحدث العلوم والمعارف.', 'Modern curricula designed to meet academic quality and accreditation standards.')) ?></p>
                    </div>
                </article>
                <article class="pillar-strip-item">
                    <div class="psi-icon-box"><span>⚙️</span></div>
                    <div class="psi-body">
                        <h3><?= htmlspecialchars(__t('التدريب العملي والمعامل', 'Hands-On Labs & Workshops')) ?></h3>
                        <p><?= htmlspecialchars(__t('معامل وورش مجهزة بأحدث التقنيات تتيح للطالب خوض التجربة العملية مباشرة واكتساب مهارات سوق العمل.', 'Equipped laboratories and workshops providing real practical skills demanded by industry.')) ?></p>
                    </div>
                </article>
                <article class="pillar-strip-item">
                    <div class="psi-icon-box"><span>🤝</span></div>
                    <div class="psi-body">
                        <h3><?= htmlspecialchars(__t('الشراكات والبحث التطبيقي', 'Partnerships & Applied Research')) ?></h3>
                        <p><?= htmlspecialchars(__t('شراكات متنامية مع المؤسسات الصناعية والتقنية لتوفير فرص التدريب الميداني ورعاية مشاريع التخرج الابتكارية.', 'Growing partnerships with industry and technical institutions supporting internships and projects.')) ?></p>
                    </div>
                </article>

                <div style="border-radius: 18px; overflow: hidden; border: 1px solid #e2e8f0; height: 190px; box-shadow: 0 10px 25px rgba(8, 43, 76, 0.06);">
                    <img src="<?= htmlspecialchars($galleryImg) ?>" alt="<?= htmlspecialchars($collegeDisplayName) ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. ACADEMIC PROGRAMS SHOWCASE (Same Curated Header Style as Homepage) -->
<section class="curated-colleges-section" id="programs" style="padding: 4rem 0;">
    <div class="curated-colleges-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker"><?= htmlspecialchars(__t('البرامج الأكاديمية', 'Academic Programs')) ?></span>
                <h2><?= htmlspecialchars(__t('أقسام وتخصصات الكلية المعتمدة', 'Accredited Departments & Specializations')) ?></h2>
                <p><?= htmlspecialchars(__t('تقدم الكلية باقة متميزة من البرامج الأكاديمية في تخصصات نوعية تستجيب لاحتياجات التنمية وسوق العمل.', 'A curated suite of specialized academic programs addressing development and labor market needs.')) ?></p>
            </div>
            <div class="header-count-badge">
                <span><?= $deptCount ?> <?= htmlspecialchars(__t('أقسام معتمدة', 'Departments')) ?></span>
            </div>
        </div>

        <?php if (empty($departments)): ?>
            <div style="text-align: center; padding: 2.5rem 1.5rem; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; color: #64748b;">
                <p style="margin: 0; font-size: 1.05rem;"><?= htmlspecialchars(__t('سيتم نشر البرامج الأكاديمية المعتمدة لهذه الكلية قريباً.', 'Accredited academic programs will be published soon.')) ?></p>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 22px;">
                <?php foreach ($departments as $dept): ?>
                    <div class="college-program-card">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                                <span class="pill" style="margin: 0; background: #eff6ff; color: #082B4C; border: 1px solid #bfdbfe;">
                                    <?= htmlspecialchars(Lang::term((string) $dept['degree'])) ?>
                                </span>
                                <span style="display: flex; align-items: center; gap: 4px; font-size: 0.85rem; font-weight: 700; color: #64748b;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <?= htmlspecialchars(Lang::term((string) $dept['duration'])) ?>
                                </span>
                            </div>

                            <h3 style="font-size: 1.25rem; margin-bottom: 10px; color: #082B4C; font-weight: 800; line-height: 1.4;">
                                <?= htmlspecialchars((string) $dept['name']) ?>
                            </h3>

                            <p style="color: #475569; font-size: 0.94rem; line-height: 1.7; margin-bottom: 16px;">
                                <?= htmlspecialchars((string) $dept['description']) ?>
                            </p>

                            <?php
                            $deptCourses = !empty($dept['courses_json']) ? (is_array($dept['courses_json']) ? $dept['courses_json'] : json_decode((string) $dept['courses_json'], true)) : [];
                            ?>
                            <?php if (!empty($deptCourses) && is_array($deptCourses)): ?>
                                <div style="margin-bottom: 16px; padding: 12px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; font-weight: 800; color: #0086BF; margin-bottom: 8px;">
                                        <span><?= htmlspecialchars(__t('المعامل والمقررات التخصصية المعتمدة:', 'Specialized Labs & Courses:')) ?></span>
                                    </div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                        <?php foreach ($deptCourses as $c): ?>
                                            <span style="font-size: 0.76rem; font-weight: 700; background: #ffffff; color: #1e293b; border: 1px solid #cbd5e1; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px;">
                                                <span style="color: #059669; font-family: monospace; font-size: 0.72rem; font-weight: 800;"><?= htmlspecialchars((string) ($c['code'] ?? '')) ?></span>
                                                <span><?= htmlspecialchars((string) ($c['name'] ?? '')) ?></span>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; font-size: 0.84rem; color: #64748b;">
                            <span>✓ <?= htmlspecialchars(__t('تدريب ميداني مستمر', 'Continuous Field Training')) ?></span>
                            <span>✓ <?= htmlspecialchars(__t('اعتماد أكاديمي', 'Academically Accredited')) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 5. COLLEGE FACULTY MEMBERS -->
<section class="editorial-about-section" id="faculty" style="padding: 4rem 0;">
    <div class="editorial-about-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker"><?= htmlspecialchars(__t('الهيئة التدريسية والأكاديمية', 'Academic Faculty')) ?></span>
                <h2><?= htmlspecialchars(__t('أعضاء هيئة التدريس بالكلية', 'College Faculty Members')) ?></h2>
                <p><?= htmlspecialchars(__t('نخبة من الأساتذة والخبراء المتخصصين في قيادة العملية التعليمية والبحث العلمي والتطبيقي.', 'Distinguished professors and researchers leading teaching and applied research.')) ?></p>
            </div>
            <div class="header-count-badge">
                <span><?= $facultyCount ?> <?= htmlspecialchars(__t('عضو تدريس', 'Members')) ?></span>
            </div>
        </div>

        <?php if (empty($faculty)): ?>
            <div style="text-align: center; padding: 2.5rem 1.5rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 16px; color: #64748b;">
                <p style="margin: 0; font-size: 1.05rem;"><?= htmlspecialchars(__t('سيتم نشر بيانات أعضاء هيئة التدريس قريباً.', 'Faculty directory will be published soon.')) ?></p>
            </div>
        <?php else: ?>
            <div class="college-faculty-grid">
                <?php foreach ($faculty as $member): ?>
                    <?php
                    $memberName = Lang::personName((string) ($member['name'] ?? ''));
                    $memberRank = Lang::term((string) ($member['title'] ?? $member['academic_rank'] ?? 'عضو هيئة تدريس'));
                    $deptName = (string) ($member['department_name'] ?? $member['department'] ?? '');
                    $memberDegree = Lang::term((string) ($member['degree'] ?? ''));
                    $memberSpec = (string) ($member['specialization'] ?? '');
                    $memberEmail = (string) ($member['email'] ?? '');
                    $rawAvatar = (string) ($member['avatar_image'] ?? $member['avatar'] ?? '');
                    $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($memberName) . '&background=082B4C&color=fff&size=128';
                    $avatarSrc = !empty($rawAvatar) ? $rawAvatar : $fallbackAvatar;
                    ?>
                    <div class="faculty-card">
                        <div class="faculty-card-banner"></div>
                        <div class="faculty-card-body">
                            <div class="faculty-avatar-wrap">
                                <img src="<?= htmlspecialchars($avatarSrc) ?>"
                                     alt="<?= htmlspecialchars($memberName) ?>"
                                     class="faculty-avatar"
                                     onerror="this.src='<?= htmlspecialchars($fallbackAvatar) ?>';">
                                <span class="faculty-rank-pill"><?= htmlspecialchars($memberRank) ?></span>
                            </div>

                            <h3 class="faculty-name"><?= htmlspecialchars($memberName) ?></h3>
                            <?php if ($deptName !== ''): ?>
                                <div class="faculty-dept-badge"><?= htmlspecialchars($deptName) ?></div>
                            <?php endif; ?>

                            <div class="faculty-info-list">
                                <?php if ($memberDegree !== ''): ?>
                                    <div class="faculty-info-row">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                                        <span><?= htmlspecialchars($memberDegree) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($memberSpec !== ''): ?>
                                    <div class="faculty-info-row">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 14 14"></polyline></svg>
                                        <span><?= htmlspecialchars(__t('التخصص:', 'Specialization:')) ?> <?= htmlspecialchars($memberSpec) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="faculty-card-footer" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/faculty/<?= (int) $member['id'] ?>" class="btn-faculty-profile-sm">
                                    <span><?= htmlspecialchars(__t('عرض الملف الأكاديمي ↗', 'View Academic Profile ↗')) ?></span>
                                </a>
                                <?php if ($memberEmail !== ''): ?>
                                    <a href="mailto:<?= htmlspecialchars($memberEmail) ?>" class="faculty-email-link" title="<?= htmlspecialchars(__t('مراسلة البريد الجامعي', 'Send Email')) ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 6. ISOLATED COLLEGE ADMINISTRATIONS & UNITS -->
<section class="curated-administrations-section" id="college-administrations" style="padding: 4rem 0;">
    <div class="curated-administrations-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker"><?= htmlspecialchars(__t('الجهاز الإداري والخدمي', 'Administrative & Service Units')) ?></span>
                <h2><?= htmlspecialchars(__t('إدارات ووحدات الكلية', 'College Administrations & Units')) ?></h2>
                <p><?= htmlspecialchars(__t('الوحدات الإدارية والفنية الخاصة بهذه الكلية، المكرسة لخدمة الطلاب وتسيير المعامل والتسجيل والتدريب الميداني.', 'Independent administrative and technical units serving students, labs, registration, and field training at this college.')) ?></p>
            </div>
            <div class="header-count-badge">
                <span><?= $adminCount ?> <?= htmlspecialchars(__t('وحدات بالكلية', 'College Units')) ?></span>
            </div>
        </div>

        <?php if (empty($administrations)): ?>
            <div style="text-align: center; padding: 2.5rem 1.5rem; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; color: #64748b;">
                <p style="margin: 0; font-size: 1.05rem;"><?= htmlspecialchars(__t('سيتم تحديث بيانات الإدارات ووحدات الكلية قريباً.', 'College unit information will be updated soon.')) ?></p>
            </div>
        <?php else: ?>
            <div class="college-admin-grid">
                <?php foreach ($administrations as $admin): ?>
                    <div class="college-admin-card">
                        <div class="college-admin-card-header">
                            <div class="college-admin-icon-box">
                                <span><?= htmlspecialchars((string) ($admin['icon'] ?? '🏢')) ?></span>
                            </div>
                            <div class="college-admin-meta">
                                <span class="college-admin-role"><?= htmlspecialchars(Lang::term((string) ($admin['role_title'] ?? 'مسؤول الوحدة'))) ?></span>
                                <h4 class="college-admin-manager" style="display:inline-flex;align-items:center;gap:6px;">
                                    <?php if (!empty($admin['manager_photo'])): ?>
                                        <img src="<?= htmlspecialchars((string) $admin['manager_photo']) ?>" alt="<?= htmlspecialchars(Lang::personName((string) ($admin['manager_name'] ?? ''))) ?>" style="width:26px;height:26px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1px solid #cbd5e1;flex-shrink:0;">
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars(Lang::personName((string) ($admin['manager_name'] ?? ''))) ?></span>
                                </h4>
                            </div>
                        </div>

                        <h3 class="college-admin-title"><?= htmlspecialchars(Lang::term((string) ($admin['name'] ?? ''))) ?></h3>
                        <p class="college-admin-desc"><?= htmlspecialchars(Lang::adminDesc((string) ($admin['description'] ?? ''))) ?></p>

                        <div class="college-admin-footer" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $admin['id'] ?>" class="btn-admin-details-sm">
                                <span><?= htmlspecialchars(__t('صفحة الوحدة والخدمات ←', 'Unit Page & Services →')) ?></span>
                            </a>
                            <span class="college-admin-contact">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 7. EDITORIAL NEWS & MEDIA ROOM (Same Style as Homepage News Room) -->
<section class="editorial-news-section" id="editorial">
    <div class="editorial-news-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker"><?= htmlspecialchars(__t('المركز الإعلامي بالكلية', 'College Media Center')) ?></span>
                <h2><?= htmlspecialchars(__t('أخبار وفعاليات ومقالات الكلية', 'College News, Events & Articles')) ?></h2>
                <p><?= htmlspecialchars(__t('متابعة مستمرة لكافة المستجدات، الأنشطة الأكاديمية، والفعاليات المنشورة الخاصة بالكلية.', 'Continuous updates on college announcements, academic activities, and events.')) ?></p>
            </div>
        </div>

        <div class="college-filter-tabs" style="justify-content: flex-start;">
            <button class="college-tab-btn is-active" type="button" data-filter="all"><?= htmlspecialchars(__t('الكل', 'All')) ?> (<?= $itemsCount ?>)</button>
            <button class="college-tab-btn" type="button" data-filter="news"><?= htmlspecialchars(__t('الأخبار', 'News')) ?> (<?= $newsCount ?>)</button>
            <button class="college-tab-btn" type="button" data-filter="event"><?= htmlspecialchars(__t('الفعاليات', 'Events')) ?> (<?= $eventsCount ?>)</button>
            <button class="college-tab-btn" type="button" data-filter="article"><?= htmlspecialchars(__t('المقالات', 'Articles')) ?> (<?= $articlesCount ?>)</button>
        </div>

        <?php if (empty($items)): ?>
            <div style="text-align: center; padding: 2.5rem 1.5rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 16px; color: #64748b;">
                <p style="margin: 0; font-size: 1.05rem;"><?= htmlspecialchars(__t('لا توجد منشورات خاصة بهذه الكلية حالياً.', 'No publications available for this college yet.')) ?></p>
            </div>
        <?php else: ?>
            <div class="editorial-news-grid" id="college-feed-grid">
                <?php foreach ($items as $item): ?>
                    <?php
                    $item = Lang::contentItem($item);
                    $badgeInfo = $typeBadges[$item['type']] ?? ['label' => (string) $item['type'], 'class' => 'badge-news'];
                    ?>
                    <article class="editorial-news-card college-item" data-type="<?= htmlspecialchars((string) $item['type']) ?>">
                        <div class="enc-topbar">
                            <span class="enc-pill <?= $badgeInfo['class'] ?>"><?= htmlspecialchars($badgeInfo['label']) ?></span>
                            <time class="enc-date"><?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?></time>
                        </div>
                        <h3 class="enc-title">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>">
                                <?= htmlspecialchars((string) $item['title']) ?>
                            </a>
                        </h3>
                        <p class="enc-excerpt"><?= htmlspecialchars((string) $item['excerpt']) ?></p>
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" class="enc-readmore">
                            <span><?= htmlspecialchars(__t('قراءة الخبر كاملاً', 'Read Full Story')) ?></span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
            <div id="college-no-filter-match" style="display: none; text-align: center; padding: 2.5rem 1rem; color: #64748b;">
                <p><?= htmlspecialchars(__t('لا توجد منشورات متوفرة في هذا التصنيف حالياً.', 'No publications in this category.')) ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 8. STRATEGIC EXCELLENCE & DIRECT CONTACT BANNER (Unified with Homepage Deep Navy Strip) -->
<section class="strategic-excellence-banner">
    <div class="strategic-banner-container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: center;">
            <div class="sbc-content">
                <span class="sbc-eyebrow"><?= htmlspecialchars(__t('مقر الكلية والتواصل المباشر', 'Campus & Direct Contact')) ?> &bull; <?= htmlspecialchars($collegeStateDisplay) ?></span>
                <h2><?= htmlspecialchars(__t('تواصل مباشر مع إدارة ', 'Direct Contact with ')) . htmlspecialchars($collegeDisplayName) ?></h2>
                <p>
                    <?= htmlspecialchars(__t('يسعدنا الإجابة عن كافة استفساراتكم المتعلقة بالبرامج الأكاديمية، القبول والتسجيل، والتدريب الميداني عبر مكاتب الكلية في مدينة ', 'We welcome your inquiries about academic programs, admissions, and field training at our campus in ')) . htmlspecialchars($collegeCityDisplay) ?>.
                </p>

                <div class="sbc-features-row" style="margin-bottom: 1.5rem;">
                    <div class="sbc-feat">
                        <span class="sbc-feat-icon">🎓</span>
                        <div>
                            <strong><?= htmlspecialchars(__t('تعليم تطبيقي معاصر', 'Modern Applied Learning')) ?></strong>
                            <small><?= htmlspecialchars(__t('ربط النظرية بالتطبيق والمعامل', 'Linking theory with modern labs')) ?></small>
                        </div>
                    </div>
                    <div class="sbc-feat">
                        <span class="sbc-feat-icon">💼</span>
                        <div>
                            <strong><?= htmlspecialchars(__t('جاهزية لسوق العمل', 'Career Readiness')) ?></strong>
                            <small><?= htmlspecialchars(__t('تدريب ميداني وتأهيل احترافي', 'Internships & industry readiness')) ?></small>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $college['slug']) ?>/contact" class="hero-btn hero-btn-primary">
                        <span><?= htmlspecialchars(__t('صفحة التواصل ونموذج الاستفسار ←', 'Contact Page & Inquiry Form →')) ?></span>
                    </a>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/" class="hero-btn hero-btn-secondary">
                        <span>🏛️ <?= htmlspecialchars(__t('بوابة الجامعة', 'STU Portal')) ?></span>
                    </a>
                </div>
            </div>

            <div style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 18px; padding: 24px;">
                <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 16px;">
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(56, 189, 248, 0.2); display: flex; align-items: center; justify-content: center; color: #38bdf8; flex-shrink: 0;">📍</div>
                        <div>
                            <strong style="display: block; font-size: 0.96rem; color: #f1f5f9;"><?= htmlspecialchars($collegeStateDisplay) ?> &bull; <?= htmlspecialchars($collegeCityDisplay) ?></strong>
                            <span style="font-size: 0.86rem; color: #cbd5e1;"><?= htmlspecialchars(Lang::term((string) ($college['address'] ?? 'مقر الكلية'))) ?></span>
                        </div>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; color: #34d399; flex-shrink: 0;">✉️</div>
                        <div>
                            <strong style="display: block; font-size: 0.96rem; color: #f1f5f9;"><?= htmlspecialchars(__t('البريد الإلكتروني للكلية:', 'College Email:')) ?></strong>
                            <a href="mailto:<?= htmlspecialchars((string) ($college['email'] ?? 'info@stu.edu.sd')) ?>" style="font-size: 0.9rem; color: #7dd3fc; text-decoration: none;" dir="ltr"><?= htmlspecialchars((string) ($college['email'] ?? 'info@stu.edu.sd')) ?></a>
                        </div>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(245, 158, 11, 0.2); display: flex; align-items: center; justify-content: center; color: #fbbf24; flex-shrink: 0;">📞</div>
                        <div>
                            <strong style="display: block; font-size: 0.96rem; color: #f1f5f9;"><?= htmlspecialchars(__t('الهاتف المباشر:', 'Direct Phone:')) ?></strong>
                            <span style="font-size: 0.9rem; color: #e2e8f0;" dir="ltr"><?= htmlspecialchars((string) ($college['phone'] ?? '+249 183 000000')) ?></span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Client-side filter script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.college-tab-btn');
    const items = document.querySelectorAll('.college-item');
    const noMatchMessage = document.getElementById('college-no-filter-match');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            tabButtons.forEach(b => b.classList.remove('is-active'));
            this.classList.add('is-active');

            const filter = this.getAttribute('data-filter');
            let visibleCount = 0;

            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-type') === filter) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (noMatchMessage) {
                noMatchMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    });
});
</script>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
