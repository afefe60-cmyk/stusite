<?php
$currentUser = Auth::user();
$siteData = $siteData ?? [];
$siteSettings = $siteData['site_settings'] ?? [];
$topbarLinks = $siteSettings['topbar_links'] ?? [];
$navColleges = $siteData['colleges'] ?? [];
$navDeanships = $siteData['deanships'] ?? [];
$navAdministrations = array_values(array_filter(
    $siteData['administrations'] ?? [],
    static fn (array $adm): bool => trim((string) ($adm['college_slug'] ?? '')) === ''
));

$collegeMap = [];
foreach ($navColleges as $c) {
    if (!empty($c['slug'])) {
        $collegeMap[$c['slug']] = Lang::collegeName((string) $c['slug'], (string) $c['name']);
    }
}
$logoPath = __DIR__ . '/../../../public/assets/images/logo.png';
$logoUrl = $config['base_url'] . '/public/assets/images/logo.png';
$hasLogo = is_file($logoPath);
$cssPath = __DIR__ . '/../../../public/assets/css/app.css';
$assetVersion = is_file($cssPath) ? (string) filemtime($cssPath) : '1';

if (!function_exists('stu_nav_url')) {
    function stu_nav_url(string $baseUrl, string $url): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $url = trim($url);

        if ($url === '') {
            return $baseUrl . '/';
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        if (str_starts_with($url, '#')) {
            return $baseUrl . '/' . $url;
        }

        if (str_starts_with($url, '/')) {
            return $baseUrl . $url;
        }

        return $baseUrl . '/' . ltrim($url, '/');
    }
}

if (!function_exists('stu_resolve_img_url')) {
    function stu_resolve_img_url(string $baseUrl, string $img): string
    {
        $img = trim($img);
        if ($img === '') {
            return '';
        }
        if (str_starts_with($img, 'data:') || str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }
        return rtrim($baseUrl, '/') . '/' . ltrim($img, '/');
    }
}

// Detect college context
$isCollegeContext = isset($college) && is_array($college) && !empty($college['slug']);
$collegeUrl = $isCollegeContext ? $config['base_url'] . '/college/' . urlencode((string) $college['slug']) : '';
$collegeContactUrl = $isCollegeContext ? $collegeUrl . '/contact' : '';
$collegeLogoUrl = '';
if ($isCollegeContext) {
    if (!empty($college['logo_image'])) {
        $collegeLogoUrl = stu_resolve_img_url($config['base_url'], (string) $college['logo_image']);
    } elseif ($hasLogo) {
        $collegeLogoUrl = $logoUrl;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(Lang::current()) ?>" dir="<?= htmlspecialchars(Lang::dir()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= $isCollegeContext ? htmlspecialchars(Lang::collegeName((string) $college['slug'], (string) $college['name'])) . ' - ' : '' ?><?= htmlspecialchars($config['short_name']) ?></title>
    
    <!-- Prestigious Institutional Typography: Alexandria + Readex Pro (Arabic) & Plus Jakarta Sans + Outfit (English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= htmlspecialchars($config['base_url']) ?>/public/assets/css/app.css?v=<?= urlencode($assetVersion) ?>">
</head>
<body class="public-body <?= $isCollegeContext ? 'college-theme-body' : '' ?>">

<!-- Clean Minimalist Topbar -->
<div class="topbar topbar-luxury <?= $isCollegeContext ? 'topbar-college' : '' ?>">
    <div class="topbar-inner nav-topbar">
        <div class="nav-topbar-info">
            <?php if ($isCollegeContext): ?>
                <span class="contact-item contact-item-state" title="<?= htmlspecialchars(__t('الموقع الجغرافي', 'Location')) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <strong class="state-highlight"><?= htmlspecialchars(Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'))) ?></strong>
                    <span class="city-sep">&bull; <?= htmlspecialchars(Lang::term((string) ($college['city'] ?? 'الخرطوم'))) ?></span>
                </span>
                <span class="contact-item contact-item-email" title="<?= htmlspecialchars(__t('البريد الإلكتروني للكلية', 'College Email')) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <?= htmlspecialchars((string) ($college['email'] ?? 'info@stu.edu.sd')) ?>
                </span>
            <?php else: ?>
                <span class="contact-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    info@stu.edu.sd
                </span>
                <span class="contact-item contact-item-hide-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <?= htmlspecialchars(__t('الخرطوم - أم درمان - شارع الإذاعة', 'Khartoum - Omdurman - Al-Izaa St.')) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="nav-topbar-meta">
            <?php if ($isCollegeContext): ?>
                <!-- Mother University Gateway Bridge -->
                <a href="<?= htmlspecialchars($config['base_url']) ?>/" class="mother-uni-badge" title="<?= htmlspecialchars(__t('الرجوع إلى بوابة الجامعة الرئيسية', 'Return to University Portal')) ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span><?= htmlspecialchars(__t('بوابة الجامعة', 'STU Portal')) ?></span>
                </a>
            <?php endif; ?>

            <div class="topbar-language">
                <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass" class="lang-link">🎓 STU Pass</a>
                <?php if (Lang::isEnglish()): ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/lang/ar" class="lang-link">العربية</a>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($config['base_url']) ?>/lang/en" class="lang-link">English</a>
                <?php endif; ?>
            </div>

            <div class="social-links social-links-hide-xs">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="X">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.901 1.153h3.68l-8.04 9.189L24 22.847h-7.406l-5.8-7.584-6.639 7.584H.474l8.599-9.83L0 1.154h7.594l5.243 6.932 6.064-6.933zm-1.291 19.492h2.039L6.486 3.258H4.298z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Full-Width Seamless Sculpted Header -->
<header class="site-header site-header-modern nav-header <?= $isCollegeContext ? 'header-college-mode' : '' ?>">
    <div class="site-header-container header-hybrid-layout">
        
        <!-- Right side (Desktop: Brand Logo + Nav Links | Mobile: Hamburger Toggle) -->
        <div class="header-desktop-start">
            <!-- Mobile Toggle: Sits on the right on mobile -->
            <button class="nav-mobile-toggle" type="button" aria-expanded="false" aria-controls="nav-mobile-drawer" aria-label="<?= htmlspecialchars(__t('فتح القائمة', 'Open Menu')) ?>">
                <span class="bar bar-1"></span>
                <span class="bar bar-2"></span>
                <span class="bar bar-3"></span>
            </button>

            <!-- Brand Logo on Desktop (Logo Right) -->
            <?php if ($isCollegeContext): ?>
                <?php
                $collegeHeaderName = Lang::collegeName((string) $college['slug'], (string) $college['name']);
                $hasCustomCollegeLogo = !empty($college['logo_image']);
                ?>
                <a class="brand-lockup desktop-brand-lockup" href="<?= htmlspecialchars($collegeUrl) ?>" title="<?= htmlspecialchars($collegeHeaderName) ?>">
                    <?php if ($hasCustomCollegeLogo): ?>
                        <img
                            class="brand-logo college-logo-badge"
                            src="<?= htmlspecialchars($collegeLogoUrl) ?>"
                            alt="<?= htmlspecialchars($collegeHeaderName) ?>"
                            onload="if (this.naturalWidth > this.naturalHeight * 1.75 && this.nextElementSibling) { this.nextElementSibling.style.display = 'none'; }"
                        >
                    <?php else: ?>
                        <span style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, #082B4C, #0086BF); color: #ffffff; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0;">🎓</span>
                    <?php endif; ?>
                    <span class="brand-copy">
                        <strong class="college-brand-title" style="font-size: 0.98rem;"><?= htmlspecialchars($collegeHeaderName) ?></strong>
                        <small class="college-brand-sub"><?= htmlspecialchars(Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'))) ?></small>
                    </span>
                </a>
                <?php if ($hasCustomCollegeLogo): ?>
                    <script>
                    (function () {
                        const img = document.querySelector('.desktop-brand-lockup .college-logo-badge');
                        if (img && img.complete && img.naturalWidth > img.naturalHeight * 1.75 && img.nextElementSibling) {
                            img.nextElementSibling.style.display = 'none';
                        }
                    })();
                    </script>
                <?php endif; ?>
            <?php else: ?>
                <?php $uniHeaderTitle = __t($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية', $siteSettings['university_name_en'] ?? 'Sudan Technological University'); ?>
                <a class="brand-lockup desktop-brand-lockup" href="<?= htmlspecialchars($config['base_url']) ?>/" title="<?= htmlspecialchars($uniHeaderTitle) ?>">
                    <?php if ($hasLogo): ?>
                        <img class="brand-logo brand-logo-full" src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($uniHeaderTitle) ?>">
                    <?php else: ?>
                        <span class="brand-copy">
                            <strong><?= htmlspecialchars($uniHeaderTitle) ?></strong>
                            <small><?= htmlspecialchars($siteSettings['university_name_en'] ?? 'Sudan Technological University') ?></small>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <!-- Desktop Links: Flows immediately after the logo on Desktop -->
            <nav class="nav-desktop-links" aria-label="<?= htmlspecialchars(__t('القائمة الرئيسية', 'Main Navigation')) ?>">
                <?php if ($isCollegeContext): ?>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>#about-college"><?= htmlspecialchars(__t('عن الكلية', 'About')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>#programs"><?= htmlspecialchars(__t('البرامج', 'Programs')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>#faculty"><?= htmlspecialchars(__t('هيئة التدريس', 'Faculty')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>#college-administrations"><?= htmlspecialchars(__t('الإدارات', 'Administrations')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeUrl) ?>#editorial"><?= htmlspecialchars(__t('الأخبار', 'News')) ?></a>
                    <a class="nav-desktop-link" href="<?= htmlspecialchars($collegeContactUrl) ?>"><?= htmlspecialchars(__t('اتصل بنا', 'Contact')) ?></a>
                <?php else: ?>
                    <?php foreach ($topbarLinks as $link): ?>
                        <?php
                        $rawLabel = (string) ($link['label'] ?? '');
                        $label = Lang::navLabel($rawLabel);
                        $url = (string) ($link['url'] ?? '');
                        $resolvedUrl = stu_nav_url($config['base_url'], $url);
                        $isCollegesMenu = $rawLabel === 'الكليات' || $url === '/#colleges';
                        $isDeanshipsMenu = $rawLabel === 'العمادات' || $url === '/deanships';
                        $isAdministrationsMenu = $rawLabel === 'الإدارات' || $url === '/administrations';
                        ?>
                        <?php if ($isCollegesMenu): ?>
                            <div class="nav-desktop-item nav-desktop-item-dropdown">
                                <a class="nav-desktop-link nav-colleges-parent-link" href="<?= htmlspecialchars($resolvedUrl) ?>" aria-expanded="false" aria-haspopup="true">
                                    <span><?= htmlspecialchars($label) ?></span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="nav-chevron">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </a>
                                <div class="nav-colleges-dropdown-panel" id="desktop-colleges-panel">
                                    <!-- Header -->
                                    <div class="ncd-header">
                                        <div class="ncd-title-box">
                                            <strong><?= htmlspecialchars(__t('كليات الجامعة', 'University Colleges')) ?></strong>
                                            <span class="ncd-badge"><?= count($navColleges) ?> <?= htmlspecialchars(__t('كلية', 'Colleges')) ?></span>
                                        </div>
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-view-all"><?= htmlspecialchars(__t('الدليل الكامل ←', 'Full Directory →')) ?></a>
                                    </div>

                                    <!-- Quick Search Input -->
                                    <div class="ncd-search-wrap">
                                        <svg class="ncd-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                        <input type="text" id="ncd-quick-search" class="ncd-search-input" placeholder="<?= htmlspecialchars(__t('ابحث باسم الكلية أو المدينة...', 'Search by college or city...')) ?>" autocomplete="off">
                                    </div>

                                    <!-- Scrollable List of Colleges -->
                                    <div class="ncd-scroll-list" id="ncd-colleges-list">
                                        <?php foreach ($navColleges as $col): ?>
                                            <?php
                                            $colDisplayName = Lang::collegeName((string) $col['slug'], (string) $col['name']);
                                            $colState = Lang::term((string) ($col['state'] ?? 'ولاية الخرطوم'));
                                            $colCity = Lang::term((string) ($col['city'] ?? ''));
                                            ?>
                                            <a class="ncd-list-item" href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $col['slug']) ?>" data-search="<?= htmlspecialchars(mb_strtolower((string)$col['name'] . ' ' . $colDisplayName . ' ' . (string)($col['state'] ?? '') . ' ' . $colState . ' ' . (string)($col['city'] ?? '') . ' ' . $colCity)) ?>">
                                                <div class="ncd-item-crest">
                                                    <?php if (!empty($col['logo_image'])): ?>
                                                        <img src="<?= htmlspecialchars(stu_resolve_img_url($config['base_url'], (string) $col['logo_image'])) ?>" alt="" class="ncd-item-logo" loading="lazy">
                                                    <?php else: ?>
                                                        <span class="ncd-item-fallback">🏛️</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ncd-item-text">
                                                    <strong class="ncd-college-name"><?= htmlspecialchars($colDisplayName) ?></strong>
                                                    <span class="ncd-college-state">📍 <?= htmlspecialchars($colState) ?><?= $colCity !== '' ? ' &bull; ' . htmlspecialchars($colCity) : '' ?></span>
                                                </div>
                                                <svg class="ncd-arrow-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="15 18 9 12 15 6"></polyline>
                                                </svg>
                                            </a>
                                        <?php endforeach; ?>
                                        <div class="ncd-empty-msg" id="ncd-empty-msg" style="display: none;">
                                            <span><?= htmlspecialchars(__t('لا توجد نتائج مطابقة للبحث', 'No matching colleges found')) ?></span>
                                        </div>
                                    </div>

                                    <!-- Footer action -->
                                    <div class="ncd-footer">
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-footer-action">
                                            <span><?= htmlspecialchars(__t('استعراض كافة الكليات على الخريطة التفاعلية', 'Browse all colleges across Sudan')) ?></span>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($isDeanshipsMenu): ?>
                            <div class="nav-desktop-item nav-desktop-item-dropdown">
                                <a class="nav-desktop-link nav-colleges-parent-link" href="<?= htmlspecialchars($resolvedUrl) ?>" aria-expanded="false" aria-haspopup="true">
                                    <span><?= htmlspecialchars($label) ?></span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="nav-chevron">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </a>
                                <div class="nav-colleges-dropdown-panel" id="desktop-deanships-panel">
                                    <!-- Header -->
                                    <div class="ncd-header">
                                        <div class="ncd-title-box">
                                            <strong><?= htmlspecialchars(__t('عمادات الجامعة', 'University Deanships')) ?></strong>
                                            <span class="ncd-badge"><?= count($navDeanships) ?> <?= htmlspecialchars(__t('عمادات', 'Deanships')) ?></span>
                                        </div>
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-view-all"><?= htmlspecialchars(__t('كافة العمادات ←', 'All Deanships →')) ?></a>
                                    </div>

                                    <!-- Quick Search Input -->
                                    <div class="ncd-search-wrap">
                                        <svg class="ncd-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                        <input type="text" id="ncd-quick-search-deanships" class="ncd-search-input" placeholder="<?= htmlspecialchars(__t('ابحث باسم العمادة أو العميد...', 'Search deanship or dean...')) ?>" autocomplete="off">
                                    </div>

                                    <!-- Scrollable List of Deanships -->
                                    <div class="ncd-scroll-list" id="ncd-deanships-list">
                                        <?php foreach ($navDeanships as $dns): ?>
                                            <?php $dnsDisplayName = Lang::deanshipName((string) $dns['slug'], (string) $dns['name']); ?>
                                            <a class="ncd-list-item" href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $dns['slug']) ?>" data-search="<?= htmlspecialchars(mb_strtolower((string)$dns['name'] . ' ' . $dnsDisplayName . ' ' . (string)($dns['dean_name'] ?? '') . ' ' . (string)($dns['location'] ?? ''))) ?>">
                                                <div class="ncd-item-crest">
                                                    <span class="ncd-item-fallback"><?= !empty($dns['icon']) ? htmlspecialchars((string) $dns['icon']) : '🎓' ?></span>
                                                </div>
                                                <div class="ncd-item-text">
                                                    <strong class="ncd-college-name"><?= htmlspecialchars($dnsDisplayName) ?></strong>
                                                    <span class="ncd-college-state"><?= !empty($dns['dean_name']) ? '👤 ' . htmlspecialchars(Lang::personName((string) $dns['dean_name'])) : htmlspecialchars(__t('عمادة معتمدة', 'Accredited Deanship')) ?><?= !empty($dns['location']) ? ' &bull; 📍 ' . htmlspecialchars((string) $dns['location']) : '' ?></span>
                                                </div>
                                                <svg class="ncd-arrow-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="15 18 9 12 15 6"></polyline>
                                                </svg>
                                            </a>
                                        <?php endforeach; ?>
                                        <div class="ncd-empty-msg" id="ncd-empty-deanships-msg" style="display: none;">
                                            <span><?= htmlspecialchars(__t('لا توجد عمادات مطابقة للبحث', 'No matching deanships found')) ?></span>
                                        </div>
                                    </div>

                                    <!-- Footer action -->
                                    <div class="ncd-footer">
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-footer-action">
                                            <span><?= htmlspecialchars(__t('استعراض الهيكل التنظيمي للعمادات الأكاديمية', 'Explore academic deanships structure')) ?></span>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($isAdministrationsMenu): ?>
                            <div class="nav-desktop-item nav-desktop-item-dropdown">
                                <a class="nav-desktop-link nav-colleges-parent-link" href="<?= htmlspecialchars($resolvedUrl) ?>" aria-expanded="false" aria-haspopup="true">
                                    <span><?= htmlspecialchars($label) ?></span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="nav-chevron">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </a>
                                <div class="nav-colleges-dropdown-panel" id="desktop-admins-panel">
                                    <!-- Header -->
                                    <div class="ncd-header">
                                        <div class="ncd-title-box">
                                            <strong><?= htmlspecialchars(__t('القيادة والإدارات المركزية', 'Leadership & Central Administrations')) ?></strong>
                                            <span class="ncd-badge"><?= count($navAdministrations) ?> <?= htmlspecialchars(__t('إدارة مركزية', 'Central')) ?></span>
                                        </div>
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-view-all"><?= htmlspecialchars(__t('دليل الإدارات ←', 'Directory →')) ?></a>
                                    </div>

                                    <!-- Quick Search Input -->
                                    <div class="ncd-search-wrap">
                                        <svg class="ncd-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                        <input type="text" id="ncd-quick-search-admins" class="ncd-search-input" placeholder="<?= htmlspecialchars(__t('ابحث باسم الإدارة أو المدير...', 'Search central directorate or director...')) ?>" autocomplete="off">
                                    </div>

                                    <!-- Scrollable List of Administrations -->
                                    <div class="ncd-scroll-list" id="ncd-admins-list">
                                        <?php foreach ($navAdministrations as $adm): ?>
                                            <?php
                                            $admCollege = !empty($adm['college_slug']) && isset($collegeMap[$adm['college_slug']]) ? $collegeMap[$adm['college_slug']] : '';
                                            $admDisplayName = Lang::term((string) $adm['name']);
                                            $searchStr = (string)$adm['name'] . ' ' . $admDisplayName . ' ' . (string)($adm['manager_name'] ?? '') . ' ' . (string)($adm['role_title'] ?? '') . ' ' . ($admCollege !== '' ? $admCollege : 'إدارة مركزية central');
                                            ?>
                                            <a class="ncd-list-item" href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $adm['id'] ?>" data-search="<?= htmlspecialchars(mb_strtolower($searchStr)) ?>">
                                                <div class="ncd-item-crest">
                                                    <span class="ncd-item-fallback"><?= !empty($adm['icon']) ? htmlspecialchars((string) $adm['icon']) : '🏢' ?></span>
                                                </div>
                                                <div class="ncd-item-text">
                                                    <strong class="ncd-college-name"><?= htmlspecialchars($admDisplayName) ?></strong>
                                                    <span class="ncd-college-state">
                                                        <?php if ($admCollege !== ''): ?>
                                                            🏛️ <?= htmlspecialchars($admCollege) ?>
                                                        <?php else: ?>
                                                            🏢 <?= htmlspecialchars(__t('إدارة مركزية', 'Central Directorate')) ?>
                                                        <?php endif; ?>
                                                        <?php if (!empty($adm['manager_name'])): ?>
                                                            &bull; <?= htmlspecialchars(Lang::personName((string) $adm['manager_name'])) ?>
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                                <svg class="ncd-arrow-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="15 18 9 12 15 6"></polyline>
                                                </svg>
                                            </a>
                                        <?php endforeach; ?>
                                        <div class="ncd-empty-msg" id="ncd-empty-admins-msg" style="display: none;">
                                            <span><?= htmlspecialchars(__t('لا توجد إدارات مطابقة للبحث', 'No matching administrations found')) ?></span>
                                        </div>
                                    </div>

                                    <!-- Footer action -->
                                    <div class="ncd-footer">
                                        <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="ncd-footer-action">
                                            <span><?= htmlspecialchars(__t('استعراض كافة الإدارات والوحدات التنظيمية', 'View all administrative units')) ?></span>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <a class="nav-desktop-link" href="<?= htmlspecialchars($resolvedUrl) ?>">
                                <span><?= htmlspecialchars($label) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Center Brand (Mobile Only: Logo centered on mobile) -->
        <div class="header-mobile-center">
            <?php if ($isCollegeContext): ?>
                <a class="brand-lockup mobile-brand-lockup" href="<?= htmlspecialchars($collegeUrl) ?>" title="<?= htmlspecialchars((string) $college['name']) ?>">
                    <?php if (!empty($college['logo_image'])): ?>
                        <img class="brand-logo college-logo-badge" src="<?= htmlspecialchars($collegeLogoUrl) ?>" alt="<?= htmlspecialchars((string) $college['name']) ?>" style="height: 38px; max-width: 170px;">
                    <?php else: ?>
                        <strong class="college-brand-title"><?= htmlspecialchars((string) $college['name']) ?></strong>
                    <?php endif; ?>
                </a>
            <?php else: ?>
                <a class="brand-lockup mobile-brand-lockup" href="<?= htmlspecialchars($config['base_url']) ?>/" title="<?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?>">
                    <?php if ($hasLogo): ?>
                        <img class="brand-logo brand-logo-full" src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?>">
                    <?php else: ?>
                        <strong><?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?></strong>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Left Actions (Desktop: Search then Phone | Mobile: Search then Call) -->
        <div class="header-desktop-actions">
            <?php $activePhone = $isCollegeContext && !empty($college['phone']) ? (string) $college['phone'] : '+249 183 712345'; ?>
            
            <!-- Search Form (Desktop - First in RTL, sits right of phone) -->
            <form class="nav-search-form header-search-compact desktop-only-action" method="get" action="<?= htmlspecialchars($config['base_url']) ?>/search">
                <input class="nav-search-input" type="search" name="q" placeholder="<?= htmlspecialchars(__t('ابحث...', 'Search...')) ?>" required>
                <button class="nav-search-submit" type="submit" aria-label="<?= htmlspecialchars(__t('بحث', 'Search')) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>

            <!-- Quick Call Capsule (Desktop - Second in RTL, sits at far left) -->
            <a href="tel:<?= preg_replace('/[^\d+]/', '', $activePhone) ?>" class="header-phone-pill desktop-only-action" title="<?= htmlspecialchars(__t('اتصل بالجامعة', 'Call University')) ?>">
                <span class="phone-pulse-ring"></span>
                <svg class="phone-svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <span class="phone-num-text" dir="ltr"><?= htmlspecialchars($activePhone) ?></span>
            </a>

            <!-- Mobile Action Cluster (Mobile Only): Search Button then Call Button -->
            <div class="mobile-actions-cluster">
                <!-- Mobile Search Trigger -->
                <button class="nav-mobile-search-btn" type="button" aria-label="<?= htmlspecialchars(__t('بحث', 'Search')) ?>" title="<?= htmlspecialchars(__t('بحث في الموقع', 'Search site')) ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>

                <!-- Mobile Direct Call Button (Far Left) -->
                <a href="tel:<?= preg_replace('/[^\d+]/', '', $activePhone) ?>" class="nav-mobile-call-btn" title="<?= htmlspecialchars(__t('اتصال فوري', 'Direct Call')) ?>" aria-label="<?= htmlspecialchars(__t('اتصال فوري', 'Direct Call')) ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</header>

<div class="nav-mobile-backdrop" hidden></div>

<!-- Mobile Nav Drawer (Clean Responsive Design) -->
<aside class="nav-mobile-drawer" id="nav-mobile-drawer" hidden>
    <div class="nav-mobile-head">
        <div class="mobile-drawer-brand">
            <strong><?= $isCollegeContext ? htmlspecialchars(Lang::collegeName((string) $college['slug'], (string) $college['name'])) : htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></strong>
            <small><?= $isCollegeContext ? htmlspecialchars(Lang::term((string) ($college['state'] ?? ''))) : htmlspecialchars(__t('Sudan Technological University', 'جامعة السودان التقانية')) ?></small>
        </div>
        <button class="nav-mobile-close" type="button" aria-label="<?= htmlspecialchars(__t('إغلاق القائمة', 'Close Menu')) ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <!-- Search in Mobile Drawer -->
    <form class="nav-mobile-search-form" method="get" action="<?= htmlspecialchars($config['base_url']) ?>/search">
        <input class="nav-mobile-search-input" type="search" name="q" placeholder="<?= htmlspecialchars(__t('ابحث في الموقع...', 'Search site...')) ?>" required>
        <button class="nav-mobile-search-submit" type="submit" aria-label="<?= htmlspecialchars(__t('بحث', 'Search')) ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </form>

    <?php if ($isCollegeContext): ?>
        <div class="mobile-college-banner">
            <strong>📍 <?= htmlspecialchars(Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'))) ?> &bull; <?= htmlspecialchars(Lang::term((string) ($college['city'] ?? ''))) ?></strong>
            <small><?= htmlspecialchars((string) ($college['email'] ?? '')) ?></small>
        </div>
        <nav class="nav-mobile-links">
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>"><?= htmlspecialchars(__t('رئيسية الكلية', 'College Home')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>#about-college"><?= htmlspecialchars(__t('عن الكلية', 'About College')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>#programs"><?= htmlspecialchars(__t('الأقسام والبرامج الأكاديمية', 'Departments & Programs')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>#faculty"><?= htmlspecialchars(__t('هيئة التدريس بالكلية', 'College Faculty')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>#college-administrations"><?= htmlspecialchars(__t('إدارات ووحدات الكلية', 'College Units')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeUrl) ?>#editorial"><?= htmlspecialchars(__t('الأخبار والأنشطة', 'News & Events')) ?></a>
            <a class="nav-mobile-link" href="<?= htmlspecialchars($collegeContactUrl) ?>"><?= htmlspecialchars(__t('اتصل بالكلية', 'Contact College')) ?></a>
            <hr class="mobile-divider">
            <a class="nav-mobile-link mobile-mother-uni-link" href="<?= htmlspecialchars($config['base_url']) ?>/">
                🏛️ <?= htmlspecialchars(__t('الانتقال لبوابة الجامعة', 'University Portal')) ?>
            </a>
        </nav>
    <?php else: ?>
        <nav class="nav-mobile-links">
            <?php foreach ($topbarLinks as $link): ?>
                <?php
                $rawLabel = (string) ($link['label'] ?? '');
                $label = Lang::navLabel($rawLabel);
                $url = (string) ($link['url'] ?? '');
                $resolvedUrl = stu_nav_url($config['base_url'], $url);
                $isCollegesMenu = $rawLabel === 'الكليات' || $url === '/#colleges';
                $isDeanshipsMenu = $rawLabel === 'العمادات' || $url === '/deanships';
                $isAdministrationsMenu = $rawLabel === 'الإدارات' || $url === '/administrations';
                ?>
                <?php if ($isCollegesMenu): ?>
                    <div class="nav-mobile-group">
                        <div class="nav-mobile-group-head">
                            <a class="nav-mobile-link" href="<?= htmlspecialchars($resolvedUrl) ?>"><?= htmlspecialchars($label) ?></a>
                            <button class="nav-mobile-colleges-toggle" type="button" aria-expanded="false" aria-controls="nav-mobile-colleges-list">+</button>
                        </div>
                        <div class="nav-mobile-colleges-list" id="nav-mobile-colleges-list" hidden>
                            <?php foreach ($navColleges as $col): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode((string) $col['slug']) ?>" class="mobile-college-item">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <?php if (!empty($col['logo_image'])): ?>
                                            <img src="<?= htmlspecialchars(stu_resolve_img_url($config['base_url'], (string) $col['logo_image'])) ?>" alt="" style="width: 22px; height: 22px; border-radius: 4px; object-fit: contain;">
                                        <?php else: ?>
                                            <span style="font-size: 15px;">🏛️</span>
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars(Lang::collegeName((string) $col['slug'], (string) $col['name'])) ?></strong>
                                    </div>
                                    <small>📍 <?= htmlspecialchars(Lang::term((string) ($col['state'] ?? ''))) ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif ($isDeanshipsMenu): ?>
                    <div class="nav-mobile-group">
                        <div class="nav-mobile-group-head">
                            <a class="nav-mobile-link" href="<?= htmlspecialchars($resolvedUrl) ?>"><?= htmlspecialchars($label) ?></a>
                            <button class="nav-mobile-deanships-toggle" type="button" aria-expanded="false" aria-controls="nav-mobile-deanships-list">+</button>
                        </div>
                        <div class="nav-mobile-deanships-list" id="nav-mobile-deanships-list" hidden>
                            <?php foreach ($navDeanships as $dns): ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= urlencode((string) $dns['slug']) ?>" class="mobile-college-item">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-size: 15px;"><?= !empty($dns['icon']) ? htmlspecialchars((string) $dns['icon']) : '🎓' ?></span>
                                        <strong><?= htmlspecialchars(Lang::deanshipName((string) $dns['slug'], (string) $dns['name'])) ?></strong>
                                    </div>
                                    <small><?= !empty($dns['dean_name']) ? '👤 ' . htmlspecialchars(Lang::personName((string) $dns['dean_name'])) : htmlspecialchars(__t('عمادة معتمدة', 'Accredited Deanship')) ?><?= !empty($dns['location']) ? ' &bull; 📍 ' . htmlspecialchars((string) $dns['location']) : '' ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif ($isAdministrationsMenu): ?>
                    <div class="nav-mobile-group">
                        <div class="nav-mobile-group-head">
                            <a class="nav-mobile-link" href="<?= htmlspecialchars($resolvedUrl) ?>"><?= htmlspecialchars($label) ?></a>
                            <button class="nav-mobile-admins-toggle" type="button" aria-expanded="false" aria-controls="nav-mobile-admins-list">+</button>
                        </div>
                        <div class="nav-mobile-admins-list" id="nav-mobile-admins-list" hidden>
                            <?php foreach ($navAdministrations as $adm): ?>
                                <?php $admCollege = !empty($adm['college_slug']) && isset($collegeMap[$adm['college_slug']]) ? $collegeMap[$adm['college_slug']] : ''; ?>
                                <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $adm['id'] ?>" class="mobile-college-item">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-size: 15px;"><?= !empty($adm['icon']) ? htmlspecialchars((string) $adm['icon']) : '🏢' ?></span>
                                        <strong><?= htmlspecialchars(Lang::term((string) $adm['name'])) ?></strong>
                                    </div>
                                    <small>
                                        <?= $admCollege !== '' ? '🏛️ ' . htmlspecialchars($admCollege) : '🏢 ' . htmlspecialchars(__t('إدارة مركزية', 'Central Directorate')) ?>
                                        <?= !empty($adm['manager_name']) ? ' &bull; ' . htmlspecialchars(Lang::personName((string) $adm['manager_name'])) : '' ?>
                                    </small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="nav-mobile-link" href="<?= htmlspecialchars($resolvedUrl) ?>"><?= htmlspecialchars($label) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <div class="mobile-drawer-social-bar">
        <span><?= htmlspecialchars(__t('تابع الجامعة على المنصات الرسمية:', 'Follow STU on Official Channels:')) ?></span>
        <div class="drawer-social-links">
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="drawer-social-link dsl-fb" aria-label="Facebook"><?= htmlspecialchars(__t('فيسبوك', 'Facebook')) ?></a>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="drawer-social-link dsl-x" aria-label="X"><?= htmlspecialchars(__t('منصة 𝕏', '𝕏 Platform')) ?></a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="drawer-social-link dsl-yt" aria-label="يوتيوب">يوتيوب</a>
        </div>
    </div>
</aside>
<main>
