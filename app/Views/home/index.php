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
    'news' => ['label' => __t('خبر أكاديمي', 'Academic News'), 'class' => 'badge-news'],
    'event' => ['label' => __t('فعالية وتدريب', 'Event & Training'), 'class' => 'badge-event'],
    'article' => ['label' => __t('مقال تقني', 'Tech Article'), 'class' => 'badge-article'],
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
                    <span><?= htmlspecialchars(__t('جامعة السودان التقانية • صرح رائد في التعليم التكنولوجي والتطبيقي', 'Sudan Technological University • Leader in Applied & Tech Education')) ?></span>
                </div>
                <h1 class="hero-main-title">
                    <?= htmlspecialchars(__t('نبني كفاءات المستقبل.. ونقود مسيرة الابتكار التقني', 'Building Future Talent.. Leading Technological Innovation')) ?>
                </h1>
                <p class="hero-subtitle">
                    <?= htmlspecialchars(__t('منظومة تعليمية متقدمة تجمع بين التحصيل الأكاديمي الرصين والتدريب العملي الميداني، لإعداد خريجين مؤهلين يقودون سوق العمل والتنمية في السودان.', 'An advanced academic ecosystem combining rigorous theory with hands-on workshop training to prepare career-ready graduates across Sudan.')) ?>
                </p>
                <div class="hero-cta-buttons">
                    <a href="#colleges" class="hero-btn hero-btn-primary">
                        <span><?= htmlspecialchars(__t('استكشف كليات الجامعة', 'Explore Colleges')) ?></span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#about-stu" class="hero-btn hero-btn-secondary">
                        <span><?= htmlspecialchars(__t('عن الجامعة والرسالة', 'About & Mission')) ?></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide" data-bg="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/hero/slide2.jpg">
            <div class="hero-content-wrapper">
                <div class="hero-kicker-badge">
                    <span class="hkb-dot"></span>
                    <span><?= htmlspecialchars(__t('البرامج الأكاديمية والمهنية • جودة التعليم والاعتماد', 'Academic & Vocational Programs • Quality & Accreditation')) ?></span>
                </div>
                <h1 class="hero-main-title">
                    <?= htmlspecialchars(__t('تخصصات تقنية وهندسية تستجيب لاحتياجات التنمية', 'Engineering & Tech Programs Driven by Development Needs')) ?>
                </h1>
                <p class="hero-subtitle">
                    <?= htmlspecialchars(__t('برامج دراسية معتمدة ترتكز على معايير الجودة العالمية، تمنح الطلاب المهارات التطبيقية التي تضمن جاهزيتهم للمنافسة محلياً ودولياً.', 'Accredited curricula built on international quality standards, equipping students with practical competencies for local and global markets.')) ?>
                </p>
                <div class="hero-cta-buttons">
                    <a href="#colleges" class="hero-btn hero-btn-primary">
                        <span><?= htmlspecialchars(__t('تخصصات الكليات', 'College Programs')) ?></span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#about-stu" class="hero-btn hero-btn-secondary">
                        <span><?= htmlspecialchars(__t('الرؤية التعليمية', 'Educational Vision')) ?></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hero-slide" data-bg="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/hero/slide3.jpg">
            <div class="hero-content-wrapper">
                <div class="hero-kicker-badge">
                    <span class="hkb-dot"></span>
                    <span><?= htmlspecialchars(__t('البحث العلمي والشراكات • خدمة المجتمع والصناعة', 'Applied Research & Partnerships • Community & Industry')) ?></span>
                </div>
                <h1 class="hero-main-title">
                    <?= htmlspecialchars(__t('شراكات استراتيجية تدعم البحث والتطبيق', 'Strategic Partnerships Supporting Research & Practice')) ?>
                </h1>
                <p class="hero-subtitle">
                    <?= htmlspecialchars(__t('تعاون متواصل مع القطاعات الصناعية والمؤسسات المهنية لربط أبحاث الجامعة بالواقع الإنتاجي ودعم الابتكار المجتمعي.', 'Ongoing collaboration with industrial and professional sectors connecting university research to real production and innovation.')) ?>
                </p>
                <div class="hero-cta-buttons">
                    <a href="#news-room" class="hero-btn hero-btn-primary">
                        <span><?= htmlspecialchars(__t('المركز الإعلامي', 'Media Center')) ?></span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="#colleges" class="hero-btn hero-btn-secondary">
                        <span><?= htmlspecialchars(__t('استعراض الكليات', 'Browse Colleges')) ?></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Clean Bottom Indicators Only (Zero Floating Overlap) -->
        <div class="hero-indicators">
            <button class="hero-indicator active" data-slide="0" aria-label="Slide 1"></button>
            <button class="hero-indicator" data-slide="1" aria-label="Slide 2"></button>
            <button class="hero-indicator" data-slide="2" aria-label="Slide 3"></button>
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
                    <strong><?= htmlspecialchars(__t('كليات جامعية متخصصة', 'Specialized Colleges')) ?></strong>
                    <small><?= htmlspecialchars(__t('منتشرة عبر مختلف ولايات السودان', 'Located across Sudanese states')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="32">32+</div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t('برنامجاً أكاديمياً وتطبيقياً', 'Academic & Applied Programs')) ?></strong>
                    <small><?= htmlspecialchars(__t('دبلومات وبكالوريوس ودراسات عليا', 'Diplomas, Bachelor & Postgraduate')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="<?= $contentCount ?>">24</div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t('نشاطاً وبحثاً منشوراً', 'Published Activities & News')) ?></strong>
                    <small><?= htmlspecialchars(__t('أخبار وفعاليات ومقالات أكاديمية', 'News, events & technical articles')) ?></small>
                </div>
            </article>

            <article class="stat-ribbon-item">
                <div class="sri-number stat-number" data-target="100">100%</div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t('اعتماد حكومي رسمي', 'Official Accreditation')) ?></strong>
                    <small><?= htmlspecialchars(__t('وزارة التعليم العالي والبحث العلمي', 'Ministry of Higher Education')) ?></small>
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
                <span class="sub-kicker"><?= htmlspecialchars(__t('عن جامعة السودان التقانية', 'About Sudan Technological University')) ?></span>
                <h2><?= htmlspecialchars(__t('تعليم تقني بمعايير رصينة وريادة وطنية واثقة', 'Rigorous Technological Education & National Leadership')) ?></h2>
                <p class="about-lead-text">
                    <?= htmlspecialchars(__t('تعد جامعة السودان التقانية إحدى المؤسسات الجامعية الرائدة في السودان، تأسست لتقديم تعليم تكنولوجي نوعي يواكب مستجدات العصر، ويربط المعرفة النظرية بالمهارة التطبيقية في كافة المجالات الهندسية والتقنية والإدارية.', 'Sudan Technological University is a premier national institution established to deliver specialized technological education linking theory with applied engineering, IT, and management practice.')) ?>
                </p>
                <div class="about-accreditation-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span><?= htmlspecialchars(__t('مؤسسة تعليم عالي معتمدة رسمياً بجمهورية السودان', 'Officially Accredited Higher Education Institution in Sudan')) ?></span>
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
                    <?php $tTab = Lang::aboutTab($tab); ?>
                    <article class="pillar-strip-item">
                        <div class="psi-icon-box">
                            <span><?= $pillarIcons[$index] ?? '✨' ?></span>
                        </div>
                        <div class="psi-body">
                            <h3><?= htmlspecialchars((string) $tTab['title']) ?></h3>
                            <p><?= htmlspecialchars((string) $tTab['content']) ?></p>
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
                <span class="sub-kicker"><?= htmlspecialchars(__t('صروح المعرفة والتعليم', 'Centers of Knowledge & Practice')) ?></span>
                <h2><?= htmlspecialchars(__t('كليات الجامعة في ولايات السودان', 'University Colleges Across Sudan')) ?></h2>
                <p><?= htmlspecialchars(__t('تضم الجامعة منظومة متقدمة من الكليات المتخصصة تغطي التخصصات التقنية والهندسية والعلوم التطبيقية.', 'An integrated network of specialized colleges covering engineering, technology, and applied sciences.')) ?></p>
            </div>
            
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="colleges-nav-prev" aria-label="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>" title="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="colleges-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($colleges) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="colleges-nav-next" aria-label="<?= htmlspecialchars(__t('التالي', 'Next')) ?>" title="<?= htmlspecialchars(__t('التالي', 'Next')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/#about-stu" class="curated-header-link">
                    <span><?= htmlspecialchars(__t('المنظومة الأكاديمية', 'Academic System')) ?></span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- Carousel Track Viewport -->
        <div class="colleges-carousel-viewport" id="colleges-carousel-viewport">
            <div class="colleges-carousel-track" id="colleges-carousel-track">
                <?php foreach ($colleges as $idx => $college): ?>
                    <?php $colNameDisplay = Lang::collegeName((string) $college['slug'], (string) $college['name']); ?>
                    <article class="curated-college-card colleges-carousel-card" data-card-index="<?= $idx ?>">
                        <div class="ccc-image-holder">
                            <img
                                src="<?= htmlspecialchars($college['cover_image']) ?>"
                                alt="<?= htmlspecialchars($colNameDisplay) ?>"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="ccc-image-overlay"></div>
                            <span class="ccc-state-tag">
                                📍 <?= htmlspecialchars(Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'))) ?> &bull; <?= htmlspecialchars(Lang::term((string) ($college['city'] ?? 'الخرطوم'))) ?>
                            </span>
                            <?php if (!empty($college['logo_image'])): ?>
                                <div class="ccc-logo-crest">
                                    <img src="<?= htmlspecialchars($college['logo_image']) ?>" alt="">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="ccc-content">
                            <?php if (!empty($college['dean'])): ?>
                                <div class="ccc-meta-top">
                                    <span class="ccc-dean-label"><?= htmlspecialchars(__t('عميد الكلية:', 'Dean:')) ?> <?= htmlspecialchars(Lang::personName((string) $college['dean'])) ?></span>
                                </div>
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($colNameDisplay) ?></h3>
                            <p><?= htmlspecialchars(Lang::isEnglish() ? $colNameDisplay . ' — ' . Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم')) : $college['headline']) ?></p>

                            <div class="ccc-footer-action">
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>" class="ccc-explore-link">
                                    <span><?= htmlspecialchars(__t('دخول بوابة الكلية', 'Visit College Portal')) ?></span>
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
                <span class="sub-kicker"><?= htmlspecialchars(__t('صروح التميز الأكاديمي والطلابي', 'Academic & Student Excellence')) ?></span>
                <h2><?= htmlspecialchars(__t('عمادات جامعة السودان التقانية', 'University Deanships')) ?></h2>
                <p><?= htmlspecialchars(__t('الأجهزة الأكاديمية والتنفيذية المشرفة على القبول، رعاية شؤون الطلاب، البحث العلمي والابتكار، وضمان الجودة.', 'Academic and executive bodies overseeing admissions, student affairs, applied research, and quality assurance.')) ?></p>
            </div>
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="deanships-nav-prev" aria-label="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>" title="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="deanships-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($deanships ?? []) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="deanships-nav-next" aria-label="<?= htmlspecialchars(__t('التالي', 'Next')) ?>" title="<?= htmlspecialchars(__t('التالي', 'Next')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanships" class="btn-portal-header-link">
                    <?= htmlspecialchars(__t('دليل العمادات الكامل ←', 'Full Deanships Directory →')) ?>
                </a>
                <div class="header-count-badge">
                    <span><?= count($deanships ?? []) ?> <?= htmlspecialchars(__t('عمادات معتمدة', 'Deanships')) ?></span>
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
                                <h3 class="deanship-name"><?= htmlspecialchars(Lang::deanshipName((string) $dean['slug'], (string) $dean['name'])) ?></h3>
                                <span class="deanship-dean-lead">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <?= htmlspecialchars(Lang::personName((string) $dean['dean_name'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <p class="deanship-desc"><?= htmlspecialchars(Lang::deanshipDesc((string) $dean['slug'], (string) $dean['description'])) ?></p>

                        <div class="deanship-duties-box">
                            <strong class="duties-label"><?= htmlspecialchars(__t('أبرز المهام والخدمات:', 'Key Duties & Services:')) ?></strong>
                            <ul class="duties-list">
                                <?php 
                                $dutiesText = Lang::deanshipDuties((string) $dean['slug'], (string) ($dean['duties'] ?? ''));
                                $duties = array_filter(array_map('trim', explode('•', $dutiesText)));
                                foreach ($duties as $duty): 
                                ?>
                                    <li><?= htmlspecialchars($duty) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="deanship-card-footer" style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $dean['slug']) ?>" class="btn-deanship-explore-sm">
                                <span><?= htmlspecialchars(__t('بوابة العمادة والخدمات', 'Deanship Portal & Services')) ?></span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                            <a href="mailto:<?= htmlspecialchars((string) ($dean['contact_email'] ?? 'info@stu.edu.sd')) ?>" class="deanship-contact-btn" title="<?= htmlspecialchars(__t('مراسلة العمادة', 'Email Deanship')) ?>">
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
<!-- ======================================================================= -->
<!-- UNIVERSITY LEADERSHIP & CENTRAL ADMINISTRATIONS                         -->
<!-- ======================================================================= -->
<?php
$homeLeadership = is_array($leadership ?? null) ? $leadership : [];
$homeOfficeLabels = [
    'president' => ['ar' => 'مدير الجامعة', 'en' => 'President', 'icon' => '👑'],
    'deputy_president' => ['ar' => 'نائب مدير الجامعة', 'en' => 'Deputy President', 'icon' => '🧭'],
    'provost' => ['ar' => 'وكيل الجامعة', 'en' => 'Provost', 'icon' => '⚖️'],
];
?>
<section class="curated-administrations-section" id="administrations">
    <div class="curated-administrations-container">
        <div class="curated-section-header">
            <div>
                <span class="sub-kicker"><?= htmlspecialchars(__t('القيادة العليا والهيكل التنفيذي', 'Executive Leadership & Central Structure')) ?></span>
                <h2><?= htmlspecialchars(__t('القيادة العليا وإدارات رئاسة الجامعة', 'University Leadership & Central Administrations')) ?></h2>
                <p><?= htmlspecialchars(__t('تتبع الإدارات المركزية مباشرة لمكاتب مدير الجامعة ونائب المدير ووكيل الجامعة لدعم العمل الأكاديمي والخدمي.', 'Central directorates report across the President, Deputy President, and Provost offices to power academic and institutional operations.')) ?></p>
            </div>
            <div class="colleges-header-controls">
                <!-- Carousel Nav Arrows -->
                <div class="colleges-nav-arrows">
                    <button type="button" class="colleges-nav-btn colleges-nav-prev" id="admins-nav-prev" aria-label="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>" title="<?= htmlspecialchars(__t('السابق', 'Previous')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <span class="colleges-nav-counter">
                        <strong id="admins-active-num">1</strong>
                        <span class="cnc-sep">/</span>
                        <span><?= count($administrations ?? []) ?></span>
                    </span>
                    <button type="button" class="colleges-nav-btn colleges-nav-next" id="admins-nav-next" aria-label="<?= htmlspecialchars(__t('التالي', 'Next')) ?>" title="<?= htmlspecialchars(__t('التالي', 'Next')) ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                </div>

                <a href="<?= htmlspecialchars($config['base_url']) ?>/administrations" class="btn-portal-header-link">
                    <?= htmlspecialchars(__t('الهيكل والقيادات الكامل ←', 'Full Leadership & Directory →')) ?>
                </a>
                <div class="header-count-badge">
                    <span><?= count($administrations ?? []) ?> <?= htmlspecialchars(__t('إدارات مركزية', 'Central Directorates')) ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($homeLeadership)): ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;margin-bottom:1.5rem;">
                <?php foreach ($homeLeadership as $leader): ?>
                    <?php
                    $oKey = (string) ($leader['office_key'] ?? 'president');
                    $oMeta = $homeOfficeLabels[$oKey] ?? $homeOfficeLabels['president'];
                    $oTitle = Lang::isEnglish() && !empty($leader['office_title_en'])
                        ? (string) $leader['office_title_en']
                        : Lang::term((string) ($leader['office_title'] ?? ''));
                    $oPerson = Lang::isEnglish() && !empty($leader['person_name_en'])
                        ? (string) $leader['person_name_en']
                        : Lang::personName((string) ($leader['person_name'] ?? ''));
                    ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/administrations#office-<?= htmlspecialchars($oKey) ?>" style="display:flex;align-items:center;gap:12px;background:#ffffff;border:1px solid #dbe4f0;border-radius:16px;padding:12px 14px;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(8,43,76,0.05);">
                        <div style="width:52px;height:52px;border-radius:14px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#082B4C,#0086BF);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.45rem;">
                            <?php if (!empty($leader['photo_path'])): ?>
                                <img src="<?= htmlspecialchars((string) $leader['photo_path']) ?>" alt="<?= htmlspecialchars($oPerson ?: $oTitle) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                            <?php else: ?>
                                <span><?= htmlspecialchars($oMeta['icon']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div style="min-width:0;">
                            <span style="display:inline-block;font-size:0.74rem;font-weight:700;color:#0086BF;"><?= htmlspecialchars($oTitle) ?></span>
                            <strong style="display:block;font-size:0.96rem;color:#082B4C;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($oPerson !== '' ? $oPerson : $oTitle) ?></strong>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Carousel Track Viewport -->
        <div class="colleges-carousel-viewport" id="admins-carousel-viewport">
            <div class="colleges-carousel-track" id="admins-carousel-track">
                <?php foreach (($administrations ?? []) as $idx => $admin): ?>
                    <?php
                    $supOffice = (string) ($admin['supervisor_office'] ?? 'president');
                    $supMeta = $homeOfficeLabels[$supOffice] ?? $homeOfficeLabels['president'];
                    ?>
                    <article class="admin-card colleges-carousel-card" data-card-index="<?= $idx ?>">
                        <div class="admin-card-top">
                            <div class="admin-icon-box">
                                <span><?= htmlspecialchars((string) ($admin['icon'] ?? '🏛️')) ?></span>
                            </div>
                            <div class="admin-meta-info">
                                <span class="admin-role-badge"><?= htmlspecialchars(__t($supMeta['ar'], $supMeta['en'])) ?> &bull; <?= htmlspecialchars(Lang::term((string) ($admin['role_title'] ?? 'مدير الإدارة'))) ?></span>
                                <strong class="admin-manager-name"><?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?></strong>
                            </div>
                        </div>

                        <h3 class="admin-name"><?= htmlspecialchars(Lang::term((string) $admin['name'])) ?></h3>
                        <p class="admin-desc"><?= htmlspecialchars(Lang::adminDesc((string) $admin['description'])) ?></p>

                        <div class="admin-card-bottom" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $admin['id'] ?>" class="btn-admin-details-sm">
                                <span><?= htmlspecialchars(__t('التفاصيل والخدمات', 'Details & Services')) ?></span>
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
                <span class="sub-kicker"><?= htmlspecialchars(__t('المركز الإعلامي', 'Media Center')) ?></span>
                <h2><?= htmlspecialchars(__t('أحدث الأخبار والفعاليات والأنشطة الأكاديمية', 'Latest University News, Events & Activities')) ?></h2>
                <p><?= htmlspecialchars(__t('متابعة دورية للمؤتمرات، ورش العمل، والإعلانات الرسمية الصادرة عن الجامعة وكلياتها.', 'Ongoing coverage of conferences, workshops, and official announcements across STU colleges.')) ?></p>
            </div>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/news" class="curated-header-link">
                <span><?= htmlspecialchars(__t('كافة المنشورات', 'All Publications')) ?></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="editorial-news-grid">
            <?php foreach (array_slice($content, 0, 3) as $item): ?>
                <?php
                $item = Lang::contentItem($item);
                $badgeInfo = $typeBadges[$item['type']] ?? ['label' => __t('منشور', 'Post'), 'class' => 'badge-general'];
                ?>
                <article class="editorial-news-card">
                    <div class="enc-topbar">
                        <span class="enc-pill <?= $badgeInfo['class'] ?>"><?= $badgeInfo['label'] ?></span>
                        <time class="enc-date"><?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?></time>
                    </div>

                    <h3 class="enc-title">
                        <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>"><?= htmlspecialchars($item['title']) ?></a>
                    </h3>

                    <p class="enc-excerpt"><?= htmlspecialchars($item['excerpt']) ?></p>

                    <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) ($item['id'] ?? '')) ?>" class="enc-readmore">
                        <span><?= htmlspecialchars(__t('قراءة الخبر كاملاً', 'Read Full Story')) ?></span>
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
            <span class="sbc-eyebrow"><?= htmlspecialchars(__t('الريادة والتميز التقني', 'Technological Leadership & Excellence')) ?></span>
            <h2><?= htmlspecialchars(__t('تعليم تقني يرتقي بمهارات الطلاب ويواكب متطلبات العصر', 'Technical Education Elevating Skills for Modern Demands')) ?></h2>
            <p><?= htmlspecialchars(__t('تسعى جامعة السودان التقانية إلى توفير بيئة تعليمية محفزة للبحث والابتكار، معززة بشراكات استراتيجية تخدم تنمية المجتمع وتأهيل الكفاءات الوطنية.', 'STU strives to provide an inspiring environment for applied research and innovation through strategic industry and community partnerships.')) ?></p>
            
            <div class="sbc-features-row">
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🎓</span>
                    <div>
                        <strong><?= htmlspecialchars(__t('مناهج تطبيقية حديثة', 'Modern Applied Curricula')) ?></strong>
                        <small><?= htmlspecialchars(__t('ترتكز على التطبيق العملي والمحاكاة', 'Hands-on labs and simulation training')) ?></small>
                    </div>
                </div>
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🌐</span>
                    <div>
                        <strong><?= htmlspecialchars(__t('انتشار في ولايات السودان', 'Nationwide State Presence')) ?></strong>
                        <small><?= htmlspecialchars(__t('كليات متخصصة تخدم المجتمعات المحلية', 'Specialized colleges serving local communities')) ?></small>
                    </div>
                </div>
                <div class="sbc-feat">
                    <span class="sbc-feat-icon">🤝</span>
                    <div>
                        <strong><?= htmlspecialchars(__t('شراكات صناعية ومهنية', 'Industry & Career Partnerships')) ?></strong>
                        <small><?= htmlspecialchars(__t('تدريب تطبيقي وفرص تأهيل مستمرة', 'Field training and continuous career readiness')) ?></small>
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
