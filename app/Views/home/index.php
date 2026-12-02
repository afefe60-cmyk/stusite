<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$collegeCount = count($colleges ?? []);
$contentCount = count($content ?? []);
$aboutCount = count($aboutTabs ?? []);
$contentTypes = count(array_unique(array_filter(array_map(
    static fn (array $item): string => (string) ($item['type'] ?? ''),
    $content ?? []
))));

$typeBadges = [
    'news' => ['label' => 'خبر أكاديمي', 'class' => 'badge-news'],
    'event' => ['label' => 'فعالية وتدريب', 'class' => 'badge-event'],
    'article' => ['label' => 'مقال تقني', 'class' => 'badge-article'],
];
?>

<!-- ======================================================================= -->
<!-- LUXURY CINEMATIC HERO (Serene, Authoritative, Uncluttered)               -->
<!-- ======================================================================= -->
<section class="luxury-hero-section">
    <div class="hero-slider-container">
        <!-- Slide 1 -->
        <div class="hero-slide active" data-bg="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/hero/slide1.jpg">
            <div class="hero-content-wrapper">
                <div class="hero-kicker-badge">
                    <span class="hkb-dot"></span>
                    <span>جامعة السودان التقانية &bull; صرح رائد في التعليم التكنولوجي والتطبيقي</span>
                </div>
                <h1 class="hero-main-title">
                    نبني كفاءات المستقبل.. ونقود مسيرة الابتكار التقني
                </h1>
                <p class="hero-subtitle">
                    منظومة تعليمية متقدمة تجمع بين التحصيل الأكاديمي الرصين والتدريب العملي الميداني، لإعداد خريجين مؤهلين يقودون سوق العمل والتنمية في السودان.
                </p>
                <div class="hero-cta-buttons">
                    <a href="#colleges" class="hero-btn hero-btn-primary">
                        <span>استكشف كليات الجامعة</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#about-stu" class="hero-btn hero-btn-secondary">
                        <span>عن الجامعة والرسالة</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide" data-bg="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/hero/slide2.jpg">
            <div class="hero-content-wrapper">
                <div class="hero-kicker-badge">
                    <span class="hkb-dot"></span>
                    <span>البرامج الأكاديمية والمهنية &bull; جودة التعليم والاعتماد</span>
                </div>
                <h1 class="hero-main-title">
                    تخصصات تقنية وهندسية تستجيب لاحتياجات التنمية
                </h1>
                <p class="hero-subtitle">
                    برامج دراسية معتمدة ترتكز على معايير الجودة العالمية، تمنح الطلاب المهارات التطبيقية التي تضمن جاهزيتهم للمنافسة محلياً ودولياً.
                </p>
                <div class="hero-cta-buttons">
                    <a href="#colleges" class="hero-btn hero-btn-primary">
                        <span>تخصصات الكليات</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#about-stu" class="hero-btn hero-btn-secondary">
                        <span>الرؤية التعليمية</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hero-slide" data-bg="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/hero/slide3.jpg">
            <div class="hero-content-wrapper">
                <div class="hero-kicker-badge">
                    <span class="hkb-dot"></span>
                    <span>البحث العلمي والشراكات &bull; خدمة المجتمع والصناعة</span>
                </div>
                <h1 class="hero-main-title">
                    شراكات استراتيجية تدعم البحث والتطبيق
                </h1>
                <p class="hero-subtitle">
                    تعاون متواصل مع القطاعات الصناعية والمؤسسات المهنية لربط أبحاث الجامعة بالواقع الإنتاجي ودعم الابتكار المجتمعي.
                </p>
                <div class="hero-cta-buttons">
                    <a href="#news-room" class="hero-btn hero-btn-primary">
                        <span>المركز الإعلامي</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#colleges" class="hero-btn hero-btn-secondary">
                        <span>استعراض الكليات</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Clean Bottom Indicators Only (Zero Floating Overlap) -->
        <div class="hero-indicators">
            <button class="hero-indicator active" data-slide="0" aria-label="الشريحة 1"></button>
            <button class="hero-indicator" data-slide="1" aria-label="الشريحة 2"></button>
            <button class="hero-indicator" data-slide="2" aria-label="الشريحة 3"></button>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- SEAMLESS EDITORIAL HIGHLIGHTS RIBBON (Zero Floating Boxes)              -->
<!-- ======================================================================= -->
<section class="stats-ribbon-section">
    <div class="stats-ribbon-container">
        <div class="stats-ribbon-grid">
            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $collegeCount ?>">4</div>
                <div class="sri-info">
                    <strong>كليات جامعية متخصصة</strong>
                    <small>منتشرة عبر مختلف ولايات السودان</small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="32">32+</div>
                <div class="sri-info">
                    <strong>برنامجاً أكاديمياً وتطبيقياً</strong>
                    <small>دبلومات وبكالوريوس ودراسات عليا</small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $contentCount ?>">24</div>
                <div class="sri-info">
                    <strong>نشاطاً وبحثاً منشوراً</strong>
                    <small>أخبار وفعاليات ومقالات أكاديمية</small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="100">100%</div>
                <div class="sri-info">
                    <strong>اعتماد حكومي رسمي</strong>
                    <small>وزارة التعليم العالي والبحث العلمي</small>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- EDITORIAL ABOUT SECTION (Prestigious 2-Column Spread, No Box Prison)    -->
<!-- ======================================================================= -->
<section class="editorial-about-section" id="about-stu">
    <div class="editorial-about-container">
        <div class="editorial-about-grid">
            <!-- Right Column: Institutional Identity -->
            <div class="about-lead-column">
                <span class="sub-kicker">عن جامعة السودان التقانية</span>
                <h2>تعليم تقني بمعايير رصينة وريادة وطنية واثقة</h2>
                <p class="about-lead-text">
                    تعد جامعة السودان التقانية إحدى المؤسسات الجامعية الرائدة في السودان، تأسست لتقديم تعليم تكنولوجي نوعي يواكب مستجدات العصر، ويربط المعرفة النظرية بالمهارة التطبيقية في كافة المجالات الهندسية والتقنية والإدارية.
                </p>
                <div class="about-accreditation-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span>مؤسسة تعليم عالي معتمدة رسمياً بجمهورية السودان</span>
                </div>
            </div>

            <!-- Left Column: Vision, Mission, Goals in Clean Architectural Strips -->
            <div class="about-pillars-column">
                <?php
                $pillarIcons = [
                    0 => '👁️', // Vision
                    1 => '🎯', // Mission
                    2 => '🏁', // Goals
                ];
                ?>
                <?php foreach ($aboutTabs as $index => $tab): ?>
                    <article class="pillar-strip-item">
                        <div class="psi-icon-box">
                            <span><?= $pillarIcons[$index] ?? '✨' ?></span>
                        </div>
                        <div class="psi-body">
                            <h3><?= htmlspecialchars($tab['title']) ?></h3>
                            <p><?= htmlspecialchars($tab['content']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- CURATED COLLEGES SHOWCASE (Interactive Carousel Slider)                 -->
<!-- ======================================================================= -->
<section class="curated-colleges-section" id="colleges">
    <div class="curated-colleges-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker">صروح المعرفة والتعليم</span>
                <h2>كليات الجامعة في ولايات السودان</h2>
                <p>تضم الجامعة منظومة متقدمة من الكليات المتخصصة تغطي التخصصات التقنية والهندسية والعلوم التطبيقية.</p>
            </div>
            
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="colleges-nav-prev" aria-label="السابق" title="السابق">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="colleges-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($colleges) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="colleges-nav-next" aria-label="التالي" title="التالي">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/#about-stu" class="curated-header-link">
                    <span>المنظومة الأكاديمية</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- Carousel Track Viewport -->
        <div class="colleges-carousel-viewport" id="colleges-carousel-viewport">
            <div class="colleges-carousel-track" id="colleges-carousel-track">
                <?php foreach ($colleges as $idx => $college): ?>
                    <article class="curated-college-card colleges-carousel-card" data-card-index="<?= $idx ?>">
                        <div class="ccc-image-holder">
                            <img
                                src="<?= htmlspecialchars($college['cover_image']) ?>"
                                alt="<?= htmlspecialchars($college['name']) ?>"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="ccc-image-overlay"></div>
                            <span class="ccc-state-tag">
                                📍 <?= htmlspecialchars($college['state'] ?? 'ولاية الخرطوم') ?> &bull; <?= htmlspecialchars($college['city'] ?? 'الخرطوم') ?>
                            </span>
                            <?php if (!empty($college['logo_image'])): ?>
                                <div class="ccc-logo-crest">
                                    <img src="<?= htmlspecialchars($college['logo_image']) ?>" alt="">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="ccc-content">
                            <div class="ccc-meta-top">
                                <span class="ccc-slug-id">كود: <?= htmlspecialchars($college['slug']) ?></span>
                                <?php if (!empty($college['dean'])): ?>
                                    <span class="ccc-dean-label">عميد الكلية: <?= htmlspecialchars($college['dean']) ?></span>
                                <?php endif; ?>
                            </div>

                            <h3><?= htmlspecialchars($college['name']) ?></h3>
                            <p><?= htmlspecialchars($college['headline']) ?></p>

                            <div class="ccc-footer-action">
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>" class="ccc-explore-link">
                                    <span>دخول بوابة الكلية</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Progress Indicator Bar -->
        <div class="colleges-carousel-progress" id="colleges-carousel-progress">
            <div class="colleges-progress-bar">
                <div class="colleges-progress-fill" id="colleges-progress-fill"></div>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- UNIVERSITY DEANSHIPS (العمادات الأكاديمية والطلابية)                   -->
<!-- ======================================================================= -->
<section class="curated-deanships-section" id="deanships">
    <div class="curated-deanships-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker">صروح التميز الأكاديمي والطلابي</span>
                <h2>عمادات جامعة السودان التقانية</h2>
                <p>الأجهزة الأكاديمية والتنفيذية المشرفة على القبول، رعاية شؤون الطلاب، البحث العلمي والابتكار، وضمان الجودة.</p>
            </div>
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="deanships-nav-prev" aria-label="السابق" title="السابق">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="deanships-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($deanships ?? []) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="deanships-nav-next" aria-label="التالي" title="التالي">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanships" class="btn-portal-header-link">
                    دليل العمادات الكامل &larr;
                </a>
                <div class="header-count-badge">
                    <span><?= count($deanships ?? []) ?> عمادات معتمدة</span>
                </div>
            </div>
        </div>

        <!-- Carousel Track Viewport -->
        <div class="colleges-carousel-viewport" id="deanships-carousel-viewport">
            <div class="colleges-carousel-track" id="deanships-carousel-track">
                <?php foreach (($deanships ?? []) as $idx => $dean): ?>
                    <article class="deanship-card colleges-carousel-card" data-card-index="<?= $idx ?>">
                        <div class="deanship-card-header">
                            <div class="deanship-icon-wrap">
                                <span class="deanship-icon"><?= htmlspecialchars((string) ($dean['icon'] ?? '🎓')) ?></span>
                            </div>
                            <div class="deanship-title-wrap">
                                <h3 class="deanship-name"><?= htmlspecialchars((string) $dean['name']) ?></h3>
                                <span class="deanship-dean-lead">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <?= htmlspecialchars((string) $dean['dean_name']) ?>
                                </span>
                            </div>
                        </div>
                        
                        <p class="deanship-desc"><?= htmlspecialchars((string) $dean['description']) ?></p>

                        <div class="deanship-duties-box">
                            <strong class="duties-label">أبرز المهام والخدمات:</strong>
                            <ul class="duties-list">
                                <?php 
                                $duties = array_filter(array_map('trim', explode('•', (string) ($dean['duties'] ?? ''))));
                                foreach ($duties as $duty): 
                                ?>
                                    <li><?= htmlspecialchars($duty) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="deanship-card-footer" style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $dean['slug']) ?>" class="btn-deanship-explore-sm">
                                <span>بوابة العمادة والخدمات</span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                            <a href="mailto:<?= htmlspecialchars((string) ($dean['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="deanship-contact-btn" title="مراسلة العمادة">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Progress Indicator Bar -->
        <div class="colleges-carousel-progress" id="deanships-carousel-progress">
            <div class="colleges-progress-bar">
                <div class="colleges-progress-fill" id="deanships-progress-fill"></div>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- UNIVERSITY DIRECTORATES & ADMINISTRATIONS (إدارات رئاسة الجامعة العامة) -->
<!-- ======================================================================= -->
<section class="curated-administrations-section" id="administrations">
    <div class="curated-administrations-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker">الهيكل التنفيذي والتشغيلي</span>
                <h2>إدارات رئاسة الجامعة</h2>
                <p>المنظومة الإدارية والتقنية والمالية المشرفة على سير العمل الأكاديمي والخدمي بكافة المجمعات الجامعية.</p>
            </div>
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="admins-nav-prev" aria-label="السابق" title="السابق">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="admins-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($administrations ?? []) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="admins-nav-next" aria-label="التالي" title="التالي">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/administrations" class="btn-portal-header-link">
                    دليل الإدارات الكامل &larr;
                </a>
                <div class="header-count-badge">
                    <span><?= count($administrations ?? []) ?> إدارات عامة</span>
                </div>
            </div>
        </div>

        <!-- Carousel Track Viewport -->
        <div class="colleges-carousel-viewport" id="admins-carousel-viewport">
            <div class="colleges-carousel-track" id="admins-carousel-track">
                <?php foreach (($administrations ?? []) as $idx => $admin): ?>
                    <article class="admin-card colleges-carousel-card" data-card-index="<?= $idx ?>">
                        <div class="admin-card-top">
                            <div class="admin-icon-box">
                                <span><?= htmlspecialchars((string) ($admin['icon'] ?? '🏛️')) ?></span>
                            </div>
                            <div class="admin-meta-info">
                                <span class="admin-role-badge"><?= htmlspecialchars((string) ($admin['role_title'] ?? 'مدير الإدارة')) ?></span>
                                <strong class="admin-manager-name"><?= htmlspecialchars((string) $admin['manager_name']) ?></strong>
                            </div>
                        </div>

                        <h3 class="admin-name"><?= htmlspecialchars((string) $admin['name']) ?></h3>
                        <p class="admin-desc"><?= htmlspecialchars((string) $admin['description']) ?></p>

                        <div class="admin-card-bottom" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $admin['id'] ?>" class="btn-admin-details-sm">
                                <span>التفاصيل والخدمات</span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                            <span class="admin-contact-tag">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Progress Indicator Bar -->
        <div class="colleges-carousel-progress" id="admins-carousel-progress">
            <div class="colleges-progress-bar">
                <div class="colleges-progress-fill" id="admins-progress-fill"></div>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- EDITORIAL NEWS & MEDIA ROOM (Light, Airy, Elegant Press Room)            -->
<!-- ======================================================================= -->
<section class="editorial-news-section" id="news-room">
    <div class="editorial-news-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker">المركز الإعلامي</span>
                <h2>أحدث الأخبار والفعاليات والأنشطة الأكاديمية</h2>
                <p>متابعة دورية للمؤتمرات، ورش العمل، والإعلانات الرسمية الصادرة عن الجامعة وكلياتها.</p>
            </div>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/news" class="curated-header-link">
                <span>كافة المنشورات</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="editorial-news-grid">
            <?php foreach (array_slice($content, 0, 3) as $item): ?>
                <?php $badgeInfo = $typeBadges[$item['type']] ?? ['label' => 'منشور', 'class' => 'badge-general']; ?>
                <article class="editorial-news-card">
                    <div class="enc-topbar">
                        <span class="enc-pill <?= $badgeInfo['class'] ?>"><?= $badgeInfo['label'] ?></span>
                        <time class="enc-date"><?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?></time>
                    </div>

                    <h3 class="enc-title">
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/news"><?= htmlspecialchars($item['title']) ?></a>
                    </h3>

                    <p class="enc-excerpt"><?= htmlspecialchars($item['excerpt']) ?></p>

                    <a href="<?= htmlspecialchars($config['base_url']) ?>/news" class="enc-readmore">
                        <span>قراءة الخبر كاملاً</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================================= -->
<!-- STRATEGIC EXCELLENCE BANNER (A Single Deep Navy Monolithic Strip)        -->
<!-- ======================================================================= -->
<section class="strategic-excellence-banner">
    <div class="strategic-banner-container">
        <div class="sbc-content">
            <span class="sbc-eyebrow">الريادة والتميز التقني</span>
            <h2>تعليم تقني يرتقي بمهارات الطلاب ويواكب متطلبات العصر</h2>
            <p>تسعى جامعة السودان التقانية إلى توفير بيئة تعليمية محفزة للبحث والابتكار، معززة بشراكات استراتيجية تخدم تنمية المجتمع وتأهيل الكفاءات الوطنية.</p>
            
            <div class="sbc-features-row">
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🎓</span>
                    <div>
                        <strong>مناهج تطبيقية حديثة</strong>
                        <small>ترتكز على التطبيق العملي والمحاكاة</small>
                    </div>
                </div>
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🌐</span>
                    <div>
                        <strong>انتشار في ولايات السودان</strong>
                        <small>كليات متخصصة تخدم المجتمعات المحلية</small>
                    </div>
                </div>
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🤝</span>
                    <div>
                        <strong>شراكات صناعية ومهنية</strong>
                        <small>تدريب تطبيقي وفرص تأهيل مستمرة</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
