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
<?php
$rawHeroSlides = is_array($hero['slides'] ?? null) ? $hero['slides'] : [];
$defaultHeroFallbackImages = [
    $config['base_url'] . '/public/assets/images/hero/slide1.jpg',
    $config['base_url'] . '/public/assets/images/hero/slide2.jpg',
    $config['base_url'] . '/public/assets/images/hero/slide3.jpg',
];
if (empty($rawHeroSlides)) {
    $rawHeroSlides = [
        [
            'image' => $defaultHeroFallbackImages[0],
            'badge' => 'جامعة السودان التقانية • صرح رائد في التعليم التكنولوجي والتطبيقي',
            'title' => 'نبني كفاءات المستقبل.. ونقود مسيرة الابتكار التقني',
            'caption' => 'منظومة تعليمية متقدمة تجمع بين التحصيل الأكاديمي الرصين والتدريب العملي الميداني، لإعداد خريجين مؤهلين يقودون سوق العمل والتنمية في السودان.',
        ],
        [
            'image' => $defaultHeroFallbackImages[1],
            'badge' => 'البرامج الأكاديمية والمهنية • جودة التعليم والاعتماد',
            'title' => 'تخصصات تقنية وهندسية تستجيب لاحتياجات التنمية',
            'caption' => 'برامج دراسية معتمدة ترتكز على معايير الجودة العالمية، تمنح الطلاب المهارات التطبيقية التي تضمن جاهزيتهم للمنافسة محلياً ودولياً.',
        ],
        [
            'image' => $defaultHeroFallbackImages[2],
            'badge' => 'البحث العلمي والشراكات • خدمة المجتمع والصناعة',
            'title' => 'شراكات استراتيجية تدعم البحث والتطبيق',
            'caption' => 'تعاون متواصل مع القطاعات الصناعية والمؤسسات المهنية لربط أبحاث الجامعة بالواقع الإنتاجي ودعم الابتكار المجتمعي.',
        ],
    ];
}
$englishSlidePresets = [
    0 => [
        'badge' => 'Sudan Technological University • Leader in Applied & Tech Education',
        'title' => 'Building Future Talent.. Leading Technological Innovation',
        'caption' => 'An advanced academic ecosystem combining rigorous theory with hands-on workshop training to prepare career-ready graduates across Sudan.',
    ],
    1 => [
        'badge' => 'Academic & Vocational Programs • Quality & Accreditation',
        'title' => 'Nyala & Tech Programs Driven by Development Needs',
        'caption' => 'Accredited curricula built on international quality standards, equipping students with practical competencies for local and global markets.',
    ],
    2 => [
        'badge' => 'Applied Research & Partnerships • Community & Industry',
        'title' => 'Strategic Partnerships Supporting Research & Practice',
        'caption' => 'Ongoing collaboration with industrial and professional sectors connecting university research to real production and innovation.',
    ],
];
?>
<section class="luxury-hero-section">
    <div class="hero-slider-container">
        <?php foreach ($rawHeroSlides as $sIdx => $slide): ?>
            <?php
            $rawSlideImg = trim((string) ($slide['image'] ?? ''));
            if ($rawSlideImg === '') {
                $bgUrl = $defaultHeroFallbackImages[$sIdx % 3];
            } elseif (str_starts_with($rawSlideImg, 'http://') || str_starts_with($rawSlideImg, 'https://')) {
                $bgUrl = $rawSlideImg;
            } else {
                $basePrefix = rtrim((string) ($config['base_url'] ?? ''), '/');
                $bgUrl = ($basePrefix !== '' && !str_starts_with($rawSlideImg, $basePrefix . '/'))
                    ? $basePrefix . '/' . ltrim($rawSlideImg, '/')
                    : $rawSlideImg;
            }

            $slideBadge = trim((string) ($slide['badge'] ?? ''));
            if ($slideBadge === '') {
                $slideBadge = __t(
                    'جامعة السودان التقانية • صرح رائد في التعليم التكنولوجي والتطبيقي',
                    $englishSlidePresets[$sIdx % 3]['badge']
                );
            } elseif (Lang::isEnglish() && isset($englishSlidePresets[$sIdx]) && preg_match('/\p{Arabic}/u', $slideBadge)) {
                $slideBadge = $englishSlidePresets[$sIdx]['badge'];
            }

            $slideTitle = trim((string) ($slide['title'] ?? ''));
            if ($slideTitle === '' || (Lang::isEnglish() && isset($englishSlidePresets[$sIdx]) && preg_match('/\p{Arabic}/u', $slideTitle))) {
                $slideTitle = $englishSlidePresets[$sIdx]['title'] ?? __t('جامعة السودان التقانية', 'Sudan Technological University');
            }

            $slideCaption = trim((string) ($slide['caption'] ?? ''));
            if ($slideCaption === '' || (Lang::isEnglish() && isset($englishSlidePresets[$sIdx]) && preg_match('/\p{Arabic}/u', $slideCaption))) {
                $slideCaption = $englishSlidePresets[$sIdx]['caption'] ?? __t('التعليم التقني والتطبيقي في خدمة التنمية.', 'Applied and technological education serving development.');
            }
            ?>
            <div class="hero-slide <?= $sIdx === 0 ? 'active' : '' ?>" data-bg="<?= htmlspecialchars($bgUrl) ?>" style="background-image: url('<?= htmlspecialchars($bgUrl, ENT_QUOTES, 'UTF-8') ?>'); background-position: center center; background-size: cover; background-repeat: no-repeat;">
                <div class="hero-content-wrapper">
                    <div class="hero-kicker-badge">
                        <span class="hkb-dot"></span>
                        <span><?= htmlspecialchars($slideBadge) ?></span>
                    </div>
                    <?php if ($sIdx === 0): ?>
                        <h1 class="hero-main-title"><?= htmlspecialchars($slideTitle) ?></h1>
                    <?php else: ?>
                        <h2 class="hero-main-title"><?= htmlspecialchars($slideTitle) ?></h2>
                    <?php endif; ?>
                    <p class="hero-subtitle"><?= htmlspecialchars($slideCaption) ?></p>
                    <div class="hero-cta-buttons">
                        <a href="#colleges" class="hero-btn hero-btn-primary">
                            <span><?= htmlspecialchars(__t('استكشف كليات الجامعة', 'Explore Colleges')) ?></span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                        <a href="#president-message" class="hero-btn hero-btn-secondary">
                            <span><?= htmlspecialchars(__t('كلمة مدير الجامعة', 'Vice-Chancellor’s Message')) ?></span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Clean Bottom Indicators Only (Zero Floating Overlap) -->
        <div class="hero-indicators">
            <?php foreach ($rawHeroSlides as $sIdx => $_unusedSlide): ?>
                <button class="hero-indicator <?= $sIdx === 0 ? 'active' : '' ?>" data-slide="<?= $sIdx ?>" aria-label="Slide <?= $sIdx + 1 ?>"></button>
            <?php endforeach; ?>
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
                <div class="sri-number stat-number" data-target="<?= $collegeCount ?>"><?= $collegeCount ?></div>
                <div class="sri-info">
                    <strong><?= htmlspecialchars(__t(($collegeCount >= 3 && $collegeCount <= 10) ? 'كليات جامعية متخصصة' : 'كلية جامعية متخصصة', 'Specialized Colleges')) ?></strong>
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
                    <?= htmlspecialchars(__t('تعد جامعة السودان التقانية إحدى المؤسسات الجامعية الرائدة في السودان، تأسست لتقديم تعليم تكنولوجي نوعي يواكب مستجدات العصر، ويربط المعرفة النظرية بالمهارة التطبيقية في كافة المجالات الهندسية والتقنية والإدارية.', 'Sudan Technological University is a premier national institution established to deliver specialized technological education linking theory with applied Nyala, IT, and management practice.')) ?>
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
<!-- UNIVERSITY PRESIDENT & WELCOMING MESSAGE SECTION                        -->
<!-- ======================================================================= -->
<?php
$presidentLeader = null;
foreach (($leadership ?? []) as $leaderRow) {
    if (($leaderRow['office_key'] ?? '') === 'president') {
        $presidentLeader = $leaderRow;
        break;
    }
}
$presidentOfficeTitle = Lang::isEnglish() && !empty($presidentLeader['office_title_en'])
    ? (string) $presidentLeader['office_title_en']
    : Lang::term((string) ($presidentLeader['office_title'] ?? 'مدير الجامعة'));
$presidentName = Lang::isEnglish() && !empty($presidentLeader['person_name_en'])
    ? (string) $presidentLeader['person_name_en']
    : (string) ($presidentLeader['person_name'] ?? 'بروفيسور صلاح قاسم أحمد');
$presidentPhoto = trim((string) ($presidentLeader['photo_path'] ?? ''));
$presidentEmail = trim((string) ($presidentLeader['email'] ?? 'president@stu.edu.sd'));
$rawPresidentMessage = trim((string) ($presidentLeader['message'] ?? ''));

$englishWelcomeParagraphs = [
    'Welcome to Sudan Technological University, and welcome visitors to our official electronic portal. On behalf of all university staff, it is with great pride and pleasure that I present to you essential and detailed information about our institution.',
    'Sudan Technological University was established in 2016, inheriting several colleges founded back in 2002 and distributed across Sudan. This makes STU a truly national university with campuses across all states, anchoring and spreading technical education across a broad segment of our local communities.',
    'As a relatively young institution dedicated to technical and technological education, STU stands first among 32 public universities in Sudan, aspiring to be at the forefront of technology-driven education across Nyala, agricultural, health, and service disciplines. Through your visit to our portal, we aim to share college profiles, regulations, curricula, and programs designed to meet student aspirations and national development needs in Sudan.',
    'Students at Sudan Technological University benefit from modern training aids comparable to real-world industry environments, guided by qualified faculty and experts who prepare them for the labor market. Finally, I encourage you to spend time exploring our website for a complete picture of the university, and please do not hesitate to contact any member of our university for further information. Thank you.',
];

if (Lang::isEnglish() && (str_contains($rawPresidentMessage, 'مرحباً بكم في جامعة السودان التقانية') || $rawPresidentMessage === '')) {
    $presidentParagraphs = $englishWelcomeParagraphs;
} elseif ($rawPresidentMessage !== '') {
    $presidentParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/u', $rawPresidentMessage) ?: [])));
} else {
    $presidentParagraphs = [
        'مرحباً بكم في جامعة السودان التقانية، ومرحباً بكم زواراً لصفحة الجامعة الإلكترونية. وإنابةً عن كل العاملين في الجامعة وبكل السرور والفخر أقدم لكم المعلومات الأساسية والمفصلة عن الجامعة.',
    ];
}
$leadParagraph = $presidentParagraphs[0] ?? '';
$secondParagraph = $presidentParagraphs[1] ?? '';
$extraParagraphs = array_slice($presidentParagraphs, 2);

$speechHighlights = Lang::isEnglish()
    ? ['🏛️ Heritage since 2002 • Univ. Est. 2016', '🇸🇩 1st Tech Univ. Among 32 Public Univs.', '⚙️ Industry-Ready Hands-On Training']
    : ['🏛️ إرث منذ 2002 وتأسيس الجامعة 2016', '🇸🇩 الأولى تقانياً ضمن 32 جامعة حكومية', '⚙️ تأهيل تطبيقي لسوق العمل'];
?>
<style>
.president-speech-section {
    padding: 4rem 0;
    background: linear-gradient(180deg, #ffffff 0%, #f6f9fc 100%);
    border-top: 1px solid #e6edf5;
    border-bottom: 1px solid #e6edf5;
}
.president-speech-container {
    width: min(1240px, calc(100% - 2rem));
    margin: 0 auto;
}
.president-speech-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 24px;
    padding: clamp(1.35rem, 2.5vw, 2.25rem);
    box-shadow: 0 16px 40px rgba(8, 43, 76, 0.05);
    display: grid;
    grid-template-columns: minmax(270px, 330px) minmax(0, 1fr);
    gap: clamp(1.5rem, 3vw, 2.5rem);
    align-items: stretch;
    position: relative;
    overflow: hidden;
}
.president-speech-card::before {
    content: "";
    position: absolute;
    inset-inline: 0;
    top: 0;
    height: 4px;
    background: linear-gradient(90deg, #082B4C, #0086BF, #C79939);
}
.president-portrait-col {
    background: linear-gradient(170deg, #f8fbff 0%, #eef4fb 100%);
    border: 1px solid #dce6f2;
    color: #082B4C;
    border-radius: 18px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1rem;
}
.president-photo-box {
    width: 100%;
    height: 270px;
    border-radius: 14px;
    overflow: hidden;
    background: linear-gradient(135deg, #0b345c, #0086BF);
    box-shadow: 0 10px 24px rgba(8, 43, 76, 0.12);
    border: 1px solid rgba(8, 43, 76, 0.08);
    position: relative;
}
.president-photo-box img,
.president-photo-fallback {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    display: block;
}
.president-photo-fallback {
    color: #f3d078;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: 800;
}
.president-identity-box {
    text-align: center;
    padding: 0.25rem 0.5rem;
}
.president-office-tag {
    display: inline-block;
    background: rgba(0, 134, 191, 0.1);
    border: 1px solid rgba(0, 134, 191, 0.22);
    color: #0b5daa;
    padding: 0.25rem 0.85rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 0.45rem;
}
.president-portrait-col h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 800;
    color: #082B4C;
    line-height: 1.4;
}
.president-uni-sub {
    font-size: 0.84rem;
    color: #64748b;
    margin: 0.2rem 0 0;
}
.president-portrait-actions {
    width: 100%;
    display: grid;
    gap: 0.5rem;
    padding-top: 0.75rem;
    border-top: 1px solid #dbe4f0;
}
.president-portrait-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0.58rem 0.85rem;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #dbe4f0;
    color: #082B4C;
    text-decoration: none;
    font-size: 0.83rem;
    font-weight: 700;
    transition: all 0.2s ease;
}
.president-portrait-link:hover {
    background: #082B4C;
    color: #ffffff;
    border-color: #082B4C;
}
.president-speech-content {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1.1rem;
}
.president-speech-head {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
    border-bottom: 1px solid #eef2f7;
    padding-bottom: 0.9rem;
}
.president-speech-head h2 {
    margin: 0.25rem 0 0;
    font-size: clamp(1.35rem, 2.2vw, 1.85rem);
    color: #082B4C;
    line-height: 1.35;
}
.president-quote-badge {
    font-size: 2rem;
    line-height: 1;
    color: #C79939;
    font-family: Georgia, serif;
    opacity: 0.85;
}
.president-lead-quote {
    margin: 0;
    padding: 0.95rem 1.15rem;
    background: #f8fafc;
    border-inline-start: 4px solid #C79939;
    border-radius: 12px;
    color: #1e293b;
    font-size: 1.02rem;
    font-weight: 500;
    line-height: 1.85;
    max-width: 66ch;
}
.president-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
}
.president-highlight-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.38rem 0.8rem;
    border-radius: 999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #0b4a7c;
    font-size: 0.8rem;
    font-weight: 700;
}
.president-speech-paragraphs {
    display: grid;
    gap: 0.9rem;
    max-width: 66ch;
}
.president-speech-paragraphs p {
    margin: 0;
    color: #334155;
    font-size: 0.99rem;
    line-height: 1.9;
    text-align: start;
}
.president-expand-btn {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.5rem 1rem;
    border-radius: 999px;
    border: 1px solid #bfdbfe;
    background: #f0f9ff;
    color: #0369a1;
    font-weight: 700;
    font-size: 0.86rem;
    cursor: pointer;
    transition: all 0.2s ease;
}
.president-expand-btn:hover {
    background: #0086BF;
    color: #ffffff;
    border-color: #0086BF;
}
.president-speech-signoff {
    margin-top: 0.25rem;
    padding-top: 0.9rem;
    border-top: 1px dashed #cbd5e1;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
}
.president-speech-signoff strong {
    color: #082B4C;
    font-size: 0.98rem;
}
.president-speech-signoff span {
    color: #64748b;
    font-size: 0.86rem;
}
@media (max-width: 900px) {
    .president-speech-card {
        grid-template-columns: 1fr;
    }
    .president-photo-box {
        height: 240px;
    }
}
</style>

<section class="president-speech-section" id="president-message">
    <div class="president-speech-container">
        <div class="president-speech-card">
            <aside class="president-portrait-col">
                <div class="president-photo-box">
                    <?php if ($presidentPhoto !== ''): ?>
                        <img src="<?= htmlspecialchars($presidentPhoto) ?>" alt="<?= htmlspecialchars($presidentName) ?>">
                    <?php else: ?>
                        <div class="president-photo-fallback" aria-hidden="true">👑</div>
                    <?php endif; ?>
                </div>

                <div class="president-identity-box">
                    <span class="president-office-tag"><?= htmlspecialchars($presidentOfficeTitle) ?></span>
                    <h3><?= htmlspecialchars($presidentName) ?></h3>
                    <p class="president-uni-sub"><?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></p>
                </div>

                <div class="president-portrait-actions">
                    <?php if ($presidentEmail !== ''): ?>
                        <a href="mailto:<?= htmlspecialchars($presidentEmail) ?>" class="president-portrait-link" dir="ltr">
                            ✉️ <?= htmlspecialchars($presidentEmail) ?>
                        </a>
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/administrations#executive-leadership" class="president-portrait-link">
                        <span><?= htmlspecialchars(__t('القيادة والهيكل الإداري ←', 'Leadership & Structure →')) ?></span>
                    </a>
                </div>
            </aside>

            <div class="president-speech-content">
                <div>
                    <div class="president-speech-head">
                        <div>
                            <span class="sub-kicker"><?= htmlspecialchars(__t('كلمة مدير الجامعة', 'Vice-Chancellor’s Welcome Message')) ?></span>
                            <h2><?= htmlspecialchars(__t('رسالة ترحيبية إلى زوار ومنسوبي الجامعة', 'A Welcome Message to Our Visitors & Community')) ?></h2>
                        </div>
                        <span class="president-quote-badge" aria-hidden="true">❝</span>
                    </div>

                    <div class="president-highlights" style="margin: 1rem 0;">
                        <?php foreach ($speechHighlights as $pill): ?>
                            <span class="president-highlight-pill"><?= htmlspecialchars($pill) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="president-speech-paragraphs">
                        <?php if ($leadParagraph !== ''): ?>
                            <p class="president-lead-quote"><?= nl2br(htmlspecialchars($leadParagraph)) ?></p>
                        <?php endif; ?>

                        <?php if ($secondParagraph !== ''): ?>
                            <p><?= nl2br(htmlspecialchars($secondParagraph)) ?></p>
                        <?php endif; ?>

                        <?php if (!empty($extraParagraphs)): ?>
                            <div id="president-extra-paragraphs" hidden style="display: none; gap: 0.9rem;">
                                <?php foreach ($extraParagraphs as $para): ?>
                                    <p><?= nl2br(htmlspecialchars($para)) ?></p>
                                <?php endforeach; ?>
                            </div>
                            <button
                                type="button"
                                class="president-expand-btn"
                                aria-expanded="false"
                                onclick="
                                    const box = document.getElementById('president-extra-paragraphs');
                                    const isOpen = !box.hidden;
                                    box.hidden = isOpen;
                                    box.style.display = isOpen ? 'none' : 'grid';
                                    this.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                                    this.textContent = isOpen
                                        ? '<?= htmlspecialchars(__t('قراءة الكلمة كاملة ▾', 'Read Full Message ▾'), ENT_QUOTES, 'UTF-8') ?>'
                                        : '<?= htmlspecialchars(__t('عرض أقل ▴', 'Show Less ▴'), ENT_QUOTES, 'UTF-8') ?>';
                                "
                            ><?= htmlspecialchars(__t('قراءة الكلمة كاملة ▾', 'Read Full Message ▾')) ?></button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="president-speech-signoff">
                    <div>
                        <strong><?= htmlspecialchars($presidentName) ?></strong>
                        <span> &mdash; <?= htmlspecialchars($presidentOfficeTitle) ?></span>
                    </div>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/#colleges" class="curated-header-link">
                        <span><?= htmlspecialchars(__t('تصفح كليات الجامعة الـ ' . count($colleges), 'Explore Our ' . count($colleges) . ' Colleges')) ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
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
                <h2><?= htmlspecialchars(__t('كليات جامعة السودان التقانية', 'University Colleges Across Sudan')) ?></h2>
                <p><?= htmlspecialchars(__t('تضم الجامعة منظومة متقدمة من الكليات المتخصصة تغطي التخصصات التقنية والهندسية والعلوم التطبيقية.', 'An integrated network of specialized colleges covering Nyala, technology, and applied sciences.')) ?></p>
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
                                <span class="deanship-dean-lead" style="display:inline-flex;align-items:center;gap:6px;">
                                    <?php if (!empty($dean['dean_photo'])): ?>
                                        <img src="<?= htmlspecialchars((string) $dean['dean_photo']) ?>" alt="<?= htmlspecialchars(Lang::personName((string) $dean['dean_name'])) ?>" style="width:24px;height:24px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1px solid #cbd5e1;flex-shrink:0;">
                                    <?php else: ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <?php endif; ?>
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
                <h2><?= htmlspecialchars(__t('إدارات رئاسة الجامعة', 'University Leadership & Central Administrations')) ?></h2>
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
                                <strong class="admin-manager-name" style="display:inline-flex;align-items:center;gap:6px;">
                                    <?php if (!empty($admin['manager_photo'])): ?>
                                        <img src="<?= htmlspecialchars((string) $admin['manager_photo']) ?>" alt="<?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?>" style="width:26px;height:26px;border-radius:50%;object-fit:cover;object-position:center 20%;border:1px solid #cbd5e1;flex-shrink:0;">
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars(Lang::personName((string) $admin['manager_name'])) ?></span>
                                </strong>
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
