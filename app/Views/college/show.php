<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$deptCount = count($departments ?? []);
$itemsCount = count($items ?? []);
$newsCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'news'));
$eventsCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'event'));
$articlesCount = count(array_filter($items ?? [], fn (array $i): bool => ($i['type'] ?? '') === 'article'));

$typeLabels = [
    'news' => __t('خبر', 'News'),
    'event' => __t('فعالية', 'Event'),
    'article' => __t('مقال', 'Article'),
];

$collegeDisplayName = Lang::collegeName((string) ($college['slug'] ?? ''), (string) ($college['name'] ?? ''));
$collegeStateDisplay = Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'));
$collegeCityDisplay = Lang::term((string) ($college['city'] ?? 'الخرطوم'));
$coverImg = !empty($college['cover_image']) ? $college['cover_image'] : $config['base_url'] . '/public/assets/images/hero/slide1.jpg';
$galleryImg = !empty($college['gallery_image']) ? $college['gallery_image'] : $config['base_url'] . '/public/assets/images/hero/slide2.jpg';
?>

<!-- 1. Luxury College Hero Stage -->
<section class="college-luxury-hero" style="background-image: url('<?= htmlspecialchars($coverImg) ?>');">
    <div class="hero-content-wrapper">
        <div class="college-hero-breadcrumb">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/#colleges"><?= htmlspecialchars(__t('الكليات', 'Colleges')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($collegeDisplayName) ?></span>
        </div>

        <div class="college-hero-meta-row" style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 18px;">
            <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25); padding: 5px 14px; border-radius: 999px; font-size: 0.86rem; font-weight: 700; color: #ffffff;">
                🏛️ <?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?>
            </span>
            <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 209, 102, 0.18); color: #fde68a; border: 1px solid rgba(255, 209, 102, 0.4); padding: 5px 14px; border-radius: 999px; font-size: 0.86rem; font-weight: 700;">
                📍 <?= htmlspecialchars($collegeStateDisplay) ?> - <?= htmlspecialchars($collegeCityDisplay) ?>
            </span>
            <?php if (!empty($college['dean'])): ?>
                <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25); padding: 5px 14px; border-radius: 999px; font-size: 0.86rem; font-weight: 600; color: #ffffff;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span><?= htmlspecialchars(__t('عميد الكلية:', 'Dean:')) ?> <?= htmlspecialchars(Lang::personName((string) $college['dean'])) ?></span>
                </span>
            <?php endif; ?>
        </div>

        <h1 class="hero-main-title">
            <?= htmlspecialchars($collegeDisplayName) ?>
        </h1>

        <p class="hero-subtitle">
            <?= htmlspecialchars(Lang::isEnglish() ? $collegeDisplayName . ' — ' . $collegeStateDisplay : $college['headline']) ?>
        </p>

        <div class="hero-cta-buttons" style="margin-top: 22px;">
            <a href="#programs" class="hero-btn hero-btn-primary">
                <span><?= htmlspecialchars(__t('البرامج والتخصصات', 'Programs & Departments')) ?> (<?= $deptCount ?>)</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>/contact" class="hero-btn hero-btn-secondary" style="background: rgba(16, 185, 129, 0.22); border-color: rgba(16, 185, 129, 0.75); color: #ffffff;">
                <?= htmlspecialchars(__t('تواصل مع الكلية ←', 'Contact College →')) ?>
            </a>
        </div>
    </div>
</section>

<!-- 2. Luxury College Stats Bar -->
<section class="luxury-stats-section">
    <div class="luxury-stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3 class="stat-number" data-target="<?= $deptCount ?>">0</h3>
                <p class="stat-label"><?= htmlspecialchars(__t('أقسام وبرامج أكاديمية', 'Academic Departments')) ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M16 21V5C16 3.89543 15.1046 3 14 3H10C8.89543 3 8 3.89543 8 5V21M16 21H8M16 21L20 21M8 21L4 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3 class="stat-number" data-target="<?= $itemsCount ?>">0</h3>
                <p class="stat-label"><?= htmlspecialchars(__t('إجمالي المنشورات', 'Total Publications')) ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M22 10V16C22 16.5523 21.5523 17 21 17H14.5L12.5 19.5C12.1 19.9 11.6 20 11 20S10.9 19.9 10.5 19.5L8.5 17H3C2.44772 17 2 16.5523 2 16V10C2 9.44772 2.44772 9 3 9H21C21.5523 9 22 9.44772 22 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 12H8M10 12H14M16 12H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3 class="stat-number" data-target="<?= $newsCount + $eventsCount ?>">0</h3>
                <p class="stat-label"><?= htmlspecialchars(__t('أخبار وفعاليات', 'News & Events')) ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3 class="stat-number" data-target="<?= max(1, $articlesCount) ?>">0</h3>
                <p class="stat-label"><?= htmlspecialchars(__t('مقالات وبحوث تطبيقية', 'Applied Articles')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- 3. About College & Manifesto -->
<section class="section manifesto-panel" id="about-college">
    <div class="section-heading">
        <span class="eyebrow"><?= htmlspecialchars(__t('عن الكلية', 'About College')) ?></span>
        <h2><?= htmlspecialchars(__t('بيئة تعليمية تقانية متكاملة ورؤية أكاديمية واعدة', 'Integrated Technological Learning & Academic Vision')) ?></h2>
        <p class="section-lead"><?= htmlspecialchars(__t('تعمل الكلية ضمن منظومة جامعة السودان التقانية لتقديم تعليم جامعي متطور يربط المعارف النظرية بالتطبيق العملي في المعامل والورش المتخصصة.', 'Operating within Sudan Technological University to deliver practical education linking theory with specialized lab and workshop training.')) ?></p>
    </div>

    <div class="split-section split-modern" style="margin-bottom: 3.5rem;">
        <div class="info-panel">
            <span class="eyebrow"><?= htmlspecialchars(__t('رسالة الكلية', 'College Mission')) ?></span>
            <h2><?= htmlspecialchars(__t('تأهيل كوادر المستقبل المهنية', 'Preparing Future Technical Leaders')) ?></h2>
            <p style="font-size: 1.05rem; line-height: 1.8; color: #334155;">
                <?= nl2br(htmlspecialchars($college['about'])) ?>
            </p>

            <?php if (!empty($college['dean'])): ?>
                <div class="dean-quote-card">
                    <strong style="display: block; font-size: 1.1rem; color: #1e3a8a; margin-bottom: 6px;">
                        <?= htmlspecialchars(__t('كلمة عمادة الكلية', 'Dean’s Message')) ?>
                    </strong>
                    <p style="margin: 0; color: #475569; font-size: 0.95rem; line-height: 1.6;">
                        <?php if (Lang::isEnglish()): ?>
                            &ldquo;Welcome to <?= htmlspecialchars($collegeDisplayName) ?>, where we are committed to modern labs and hands-on training to prepare competitive graduates.&rdquo;
                        <?php else: ?>
                            &ldquo;نرحب بطلابنا وباحثينا في رحاب <?= htmlspecialchars($college['name']) ?>، حيث نلتزم بتوفير أحدث الوسائل التعليمية والمعامل الميدانية التي تصنع خريجاً قادراً على المنافسة محلياً ودولياً.&rdquo;
                        <?php endif; ?>
                    </p>
                    <small style="display: block; margin-top: 8px; font-weight: 700; color: #1e40af;">
                        — <?= htmlspecialchars(Lang::personName((string) $college['dean'])) ?>
                    </small>
                </div>
            <?php endif; ?>
        </div>
        <div class="image-panel">
            <img src="<?= htmlspecialchars($galleryImg) ?>" alt="<?= htmlspecialchars($collegeDisplayName) ?>" loading="lazy">
        </div>
    </div>

    <div class="manifesto-grid">
        <article class="manifesto-card">
            <span class="manifesto-index">01</span>
            <h3><?= htmlspecialchars(__t('التميز والاعتماد الأكاديمي', 'Academic Excellence & Accreditation')) ?></h3>
            <p><?= htmlspecialchars(__t('مناهج دراسية متطورة تم إعدادها وفق معايير الجودة والاعتماد الأكاديمي، بما يضمن تزويد الطلاب بأحدث العلوم والمعارف.', 'Modern curricula designed to meet academic quality and accreditation standards.')) ?></p>
        </article>

        <article class="manifesto-card">
            <span class="manifesto-index">02</span>
            <h3><?= htmlspecialchars(__t('التدريب العملي والمعامل', 'Hands-On Labs & Workshops')) ?></h3>
            <p><?= htmlspecialchars(__t('معامل وورش مجهزة بأحدث التقنيات تتيح للطالب خوض التجربة العملية مباشرة واكتساب المهارات التطبيقية التي يطلبها سوق العمل.', 'Equipped laboratories and workshops providing real practical skills demanded by industry.')) ?></p>
        </article>

        <article class="manifesto-card">
            <span class="manifesto-index">03</span>
            <h3><?= htmlspecialchars(__t('الشراكات والبحث التطبيقي', 'Partnerships & Applied Research')) ?></h3>
            <p><?= htmlspecialchars(__t('شراكات متنامية مع المؤسسات الصناعية والتقنية والخدمية لتوفير فرص التدريب الميداني ورعاية مشاريع التخرج الابتكارية.', 'Growing partnerships with industry and technical institutions supporting internships and graduation projects.')) ?></p>
        </article>
    </div>
</section>

<!-- 4. Academic Programs Showcase -->
<section class="section colleges-showcase" id="programs" style="background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="section-heading">
        <span class="eyebrow"><?= htmlspecialchars(__t('البرامج الأكاديمية', 'Academic Programs')) ?></span>
        <h2><?= htmlspecialchars(__t('أقسام وتخصصات الكلية المعتمدة', 'Accredited Departments & Specializations')) ?></h2>
        <p class="section-lead"><?= htmlspecialchars(__t('تقدم الكلية باقة متميزة من البرامج الأكاديمية في تخصصات نوعية تستجيب لاحتياجات التنمية وسوق العمل.', 'A curated suite of specialized academic programs addressing development and labor market needs.')) ?></p>
    </div>

    <?php if (empty($departments)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
            <p style="font-size: 1.15rem;"><?= htmlspecialchars(__t('سيتم نشر البرامج الأكاديمية المعتمدة قريباً.', 'Accredited academic programs will be published soon.')) ?></p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; max-width: 1200px; margin: 0 auto; padding: 0 16px;">
            <?php foreach ($departments as $dept): ?>
                <div class="college-program-card">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <span class="pill" style="margin: 0; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;">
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

                        <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: #0f172a; font-weight: 700; line-height: 1.4;">
                            <?= htmlspecialchars((string) $dept['name']) ?>
                        </h3>

                        <p style="color: #475569; font-size: 0.95rem; line-height: 1.7; margin-bottom: 16px;">
                            <?= htmlspecialchars((string) $dept['description']) ?>
                        </p>

                        <?php 
                        $deptCourses = !empty($dept['courses_json']) ? (is_array($dept['courses_json']) ? $dept['courses_json'] : json_decode((string)$dept['courses_json'], true)) : [];
                        ?>
                        <?php if (!empty($deptCourses) && is_array($deptCourses)): ?>
                            <div style="margin-bottom: 18px; padding: 12px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; font-weight: 800; color: #0284c7; margin-bottom: 8px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M10 2v7.31M14 9.3V1.99M8.5 2h7M14 9.3a6.5 6.5 0 1 1-4 0"/>
                                    </svg>
                                    <span><?= htmlspecialchars(__t('المعامل والمقررات التخصصية المعتمدة:', 'Specialized Labs & Courses:')) ?></span>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                    <?php foreach ($deptCourses as $c): ?>
                                        <span style="font-size: 0.76rem; font-weight: 700; background: #ffffff; color: #1e293b; border: 1px solid #cbd5e1; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px;">
                                            <span style="color: #059669; font-family: monospace; font-size: 0.72rem; font-weight: 800;"><?= htmlspecialchars((string)($c['code'] ?? '')) ?></span>
                                            <span><?= htmlspecialchars((string)($c['name'] ?? '')) ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="border-top: 1px solid #f1f5f9; padding-top: 16px; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #64748b;">
                        <span>✓ <?= htmlspecialchars(__t('تدريب ميداني مستمر', 'Continuous Field Training')) ?></span>
                        <span>✓ <?= htmlspecialchars(__t('اعتماد أكاديمي', 'Academically Accredited')) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- 5. College Faculty Members (هيئة التدريس بالكلية) -->
<section class="section college-faculty-section" id="faculty">
    <div class="section-heading">
        <span class="eyebrow"><?= htmlspecialchars(__t('الهيئة التدريسية والأكاديمية', 'Academic Faculty')) ?></span>
        <h2><?= htmlspecialchars(__t('أعضاء هيئة التدريس بالكلية', 'College Faculty Members')) ?></h2>
        <p class="section-lead"><?= htmlspecialchars(__t('نخبة من الأساتذة والخبراء والعلماء المتخصصين في قيادة العملية التعليمية والبحث العلمي والتطبيقي.', 'Distinguished professors and researchers leading teaching and applied research.')) ?></p>
    </div>

    <?php if (empty($faculty)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
            <p style="font-size: 1.15rem;"><?= htmlspecialchars(__t('سيتم نشر بيانات أعضاء هيئة التدريس قريباً.', 'Faculty directory will be published soon.')) ?></p>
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
</section>

<!-- 6. College Directorates & Units (إدارات ووحدات الكلية) -->
<section class="section college-administrations-section" id="college-administrations">
    <div class="section-heading">
        <span class="eyebrow"><?= htmlspecialchars(__t('الجهاز الإداري والخدمي', 'Administrative & Service Units')) ?></span>
        <h2><?= htmlspecialchars(__t('إدارات ووحدات الكلية', 'College Administrations & Units')) ?></h2>
        <p class="section-lead"><?= htmlspecialchars(__t('الوحدات الإدارية والفنية المكرسة لخدمة طلاب الكلية وتسيير المعامل والتسجيل والتدريب الميداني.', 'Administrative and technical units serving students, labs, registration, and field training.')) ?></p>
    </div>

    <?php if (empty($administrations)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
            <p style="font-size: 1.15rem;"><?= htmlspecialchars(__t('سيتم تحديث بيانات الإدارات ووحدات الكلية قريباً.', 'College unit information will be updated soon.')) ?></p>
        </div>
    <?php else: ?>
        <div class="college-admin-grid">
            <?php foreach ($administrations as $admin): ?>
                <div class="college-admin-card">
                    <div class="college-admin-card-header">
                        <div class="college-admin-icon-box">
                            <span><?= htmlspecialchars((string) ($admin['icon'] ?? '🏛️')) ?></span>
                        </div>
                        <div class="college-admin-meta">
                            <span class="college-admin-role"><?= htmlspecialchars(Lang::term((string) ($admin['role_title'] ?? 'مسؤول الوحدة'))) ?></span>
                            <h4 class="college-admin-manager"><?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?></h4>
                        </div>
                    </div>

                    <h3 class="college-admin-title"><?= htmlspecialchars(Lang::term((string) $admin['name'])) ?></h3>
                    <p class="college-admin-desc"><?= htmlspecialchars(Lang::adminDesc((string) $admin['description'])) ?></p>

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
</section>

<!-- 5. College Editorial Ribbon with Tabs -->
<section class="section editorial-ribbon" id="editorial">
    <div class="section-heading">
        <span class="eyebrow"><?= htmlspecialchars(__t('النشر الجامعي للكلية', 'College Publications')) ?></span>
        <h2><?= htmlspecialchars(__t('أخبار وفعاليات ومقالات الكلية', 'College News, Events & Articles')) ?></h2>
        <p class="section-lead"><?= htmlspecialchars(__t('متابعة مستمرة لكافة المستجدات، الأنشطة الأكاديمية، والفعاليات المنشورة الخاصة بالكلية.', 'Continuous updates on college announcements, academic activities, and events.')) ?></p>
    </div>

    <!-- Filter Buttons -->
    <div class="college-filter-tabs">
        <button class="college-tab-btn is-active" type="button" data-filter="all"><?= htmlspecialchars(__t('الكل', 'All')) ?> (<?= $itemsCount ?>)</button>
        <button class="college-tab-btn" type="button" data-filter="news"><?= htmlspecialchars(__t('الأخبار', 'News')) ?> (<?= $newsCount ?>)</button>
        <button class="college-tab-btn" type="button" data-filter="event"><?= htmlspecialchars(__t('الفعاليات', 'Events')) ?> (<?= $eventsCount ?>)</button>
        <button class="college-tab-btn" type="button" data-filter="article"><?= htmlspecialchars(__t('المقالات', 'Articles')) ?> (<?= $articlesCount ?>)</button>
    </div>

    <?php if (empty($items)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
            <p style="font-size: 1.15rem;"><?= htmlspecialchars(__t('لا توجد منشورات خاصة بهذه الكلية حالياً.', 'No publications available for this college yet.')) ?></p>
        </div>
    <?php else: ?>
        <div class="feed-grid editorial-grid" id="college-feed-grid">
            <?php foreach ($items as $item): ?>
                <?php $item = Lang::contentItem($item); ?>
                <article class="feed-card editorial-card college-item" data-type="<?= htmlspecialchars($item['type']) ?>">
                    <span class="pill"><?= htmlspecialchars($typeLabels[$item['type']] ?? (string) $item['type']) ?></span>
                    <h3>
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="color: inherit; text-decoration: none;">
                            <?= htmlspecialchars((string) $item['title']) ?>
                        </a>
                    </h3>
                    <p><?= htmlspecialchars((string) $item['excerpt']) ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 8px;">
                        <small><?= htmlspecialchars((string) $item['created_at']) ?></small>
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" style="font-size: 0.85rem; font-weight: 700; text-decoration: none;"><?= htmlspecialchars(__t('اقرأ المزيد ←', 'Read More →')) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div id="college-no-filter-match" style="display: none; text-align: center; padding: 3rem 1rem; color: #64748b;">
            <p><?= htmlspecialchars(__t('لا توجد منشورات متوفرة في هذا التصنيف حالياً.', 'No publications in this category.')) ?></p>
        </div>
    <?php endif; ?>
</section>

<!-- 7. Future Strip & Career Opportunities -->
<section class="future-strip">
    <div class="future-panel">
        <span class="eyebrow"><?= htmlspecialchars(__t('الآفاق المهنية', 'Career Horizons')) ?></span>
        <h2><?= htmlspecialchars(__t('إعداد الكفاءات وتمكين الخريجين من ريادة المستقبل', 'Empowering Graduates to Lead the Future')) ?></h2>
        <p><?= htmlspecialchars(__t('تحرص الكلية على مواكبة متطلبات التحول الرقمي والصناعي، من خلال بناء جسور متينة تربط الطالب بسوق العمل والشركات الرائدة قبل التخرج.', 'The college keeps pace with digital and industrial transformation by connecting students with leading employers before graduation.')) ?></p>
    </div>
    <div class="future-points">
        <article>
            <strong><?= htmlspecialchars(__t('تعليم تطبيقي معاصر', 'Modern Applied Learning')) ?></strong>
            <p><?= htmlspecialchars(__t('ربط العلوم النظرية بالتجارب المعملية والمحاكاة الميدانية لتنمية التفكير التحليلي والابتكاري.', 'Linking theory with lab experiments and field simulations.')) ?></p>
        </article>
        <article>
            <strong><?= htmlspecialchars(__t('جاهزية لسوق العمل', 'Career Readiness')) ?></strong>
            <p><?= htmlspecialchars(__t('اكتساب المهارات الفنية والشخصية التي تجعل خريجي الكلية خياراً أول للمؤسسات وقطاعات الأعمال.', 'Technical and soft skills making graduates top candidates for employers.')) ?></p>
        </article>
        <article>
            <strong><?= htmlspecialchars(__t('ريادة وأبحاث تطبيقية', 'Innovation & Applied Research')) ?></strong>
            <p><?= htmlspecialchars(__t('دعم مشاريع التخرج الهادفة وبراءات الاختراع والمبادرات الطلابية التي تخدم خطط التنمية الوطنية.', 'Supporting impactful graduation projects and student innovation initiatives.')) ?></p>
        </article>
    </div>
</section>

<!-- College Regional Location & Direct Contact Section -->
<section class="college-location-strip" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; padding: 50px 0; margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.1);">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: center;">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); padding: 4px 14px; border-radius: 20px; font-size: 0.88rem; font-weight: 700; margin-bottom: 12px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span><?= htmlspecialchars(__t('مقر الكلية', 'Campus')) ?> &bull; <?= htmlspecialchars($collegeStateDisplay) ?></span>
            </div>
            <h2 style="font-size: 1.8rem; margin: 0 0 10px 0; color: #fff;"><?= htmlspecialchars(__t('تواصل مباشر مع إدارة ', 'Direct Contact with ')) . htmlspecialchars($collegeDisplayName) ?></h2>
            <p style="color: #94a3b8; font-size: 0.95rem; line-height: 1.6; margin: 0 0 20px 0;">
                <?= htmlspecialchars(__t('يسعدنا الإجابة عن كافة استفساراتكم المتعلقة بالبرامج الأكاديمية، القبول والتسجيل، والشهادات عبر مكاتب الكلية في مدينة ', 'We welcome your inquiries about academic programs, admissions, and certificates at our campus in ')) . htmlspecialchars($collegeCityDisplay) ?>.
            </p>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>/contact" class="button button-primary" style="padding: 12px 24px; font-weight: 700;">
                    <?= htmlspecialchars(__t('صفحة التواصل ونموذج الاستفسار ←', 'Contact Page & Inquiry Form →')) ?>
                </a>
                <a href="<?= htmlspecialchars($config['base_url']) ?>/" class="button button-secondary" style="padding: 12px 24px; background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.2); color: #e2e8f0;">
                    🏛️ <?= htmlspecialchars(__t('بوابة الجامعة', 'STU Portal')) ?>
                </a>
            </div>
        </div>
        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px;">
            <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 16px;">
                <li style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(56, 189, 248, 0.2); display: flex; align-items: center; justify-content: center; color: #38bdf8; flex-shrink: 0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <div>
                        <strong style="display: block; font-size: 0.95rem; color: #f1f5f9;"><?= htmlspecialchars($collegeStateDisplay) ?> &bull; <?= htmlspecialchars($collegeCityDisplay) ?></strong>
                        <span style="font-size: 0.85rem; color: #94a3b8;"><?= htmlspecialchars(Lang::term((string) ($college['address'] ?? 'مقر الكلية'))) ?></span>
                    </div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; color: #10b981; flex-shrink: 0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </div>
                    <div>
                        <strong style="display: block; font-size: 0.95rem; color: #f1f5f9;"><?= htmlspecialchars(__t('البريد الإلكتروني للكلية:', 'College Email:')) ?></strong>
                        <span style="font-size: 0.88rem; color: #38bdf8;" dir="ltr"><a href="mailto:<?= htmlspecialchars($college['email'] ?? 'info@stu.edu.sd') ?>" style="color: inherit; text-decoration: none;"><?= htmlspecialchars($college['email'] ?? 'info@stu.edu.sd') ?></a></span>
                    </div>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(245, 158, 11, 0.2); display: flex; align-items: center; justify-content: center; color: #f59e0b; flex-shrink: 0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <div>
                        <strong style="display: block; font-size: 0.95rem; color: #f1f5f9;"><?= htmlspecialchars(__t('الهاتف المباشر:', 'Direct Phone:')) ?></strong>
                        <span style="font-size: 0.88rem; color: #cbd5e1;" dir="ltr"><?= htmlspecialchars($college['phone'] ?? '+249 183 000000') ?></span>
                    </div>
                </li>
            </ul>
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
