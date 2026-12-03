<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$leadership = is_array($leadership ?? null) ? $leadership : [];
$uniAdmins = is_array($uniAdmins ?? null) ? $uniAdmins : [];
$collegeAdmins = is_array($collegeAdmins ?? null) ? $collegeAdmins : [];
$colleges = is_array($colleges ?? null) ? $colleges : [];

$collegeMap = [];
foreach ($colleges as $col) {
    if (!empty($col['slug'])) {
        $collegeMap[(string) $col['slug']] = $col;
    }
}

$officeLabels = [
    'president' => ['ar' => 'إدارات تتبع لمدير الجامعة', 'en' => 'Directorates under the University President', 'badge_ar' => 'مدير الجامعة', 'badge_en' => 'President', 'icon' => '👑'],
    'deputy_president' => ['ar' => 'إدارات تتبع لنائب مدير الجامعة', 'en' => 'Directorates under the Deputy President', 'badge_ar' => 'نائب المدير', 'badge_en' => 'Deputy President', 'icon' => '🧭'],
    'provost' => ['ar' => 'إدارات تتبع لوكيل الجامعة', 'en' => 'Directorates under the University Provost', 'badge_ar' => 'وكيل الجامعة', 'badge_en' => 'Provost', 'icon' => '⚖️'],
];

$leadershipByKey = [];
foreach ($leadership as $leader) {
    $k = (string) ($leader['office_key'] ?? '');
    if ($k !== '') {
        $leadershipByKey[$k] = $leader;
    }
}

$groupedUniAdmins = [
    'president' => [],
    'deputy_president' => [],
    'provost' => [],
];
foreach ($uniAdmins as $adm) {
    $sup = (string) ($adm['supervisor_office'] ?? 'president');
    if (!isset($groupedUniAdmins[$sup])) {
        $sup = 'president';
    }
    $groupedUniAdmins[$sup][] = $adm;
}

$baseUrl = htmlspecialchars($config['base_url']);
?>

<style>
.leadership-stage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}
.leader-profile-card {
    background: #ffffff;
    border: 1px solid #dbe4f0;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 12px 30px rgba(8, 43, 76, 0.06);
    display: flex;
    flex-direction: column;
    gap: 1rem;
    position: relative;
    overflow: hidden;
}
.leader-profile-card::before {
    content: "";
    position: absolute;
    inset-inline: 0;
    top: 0;
    height: 4px;
    background: linear-gradient(90deg, #082B4C, #0086BF, #C79939);
}
.leader-card-top {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.leader-photo-frame {
    width: 78px;
    height: 78px;
    border-radius: 18px;
    overflow: hidden;
    flex-shrink: 0;
    background: linear-gradient(135deg, #082B4C, #0086BF);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 800;
    box-shadow: 0 8px 18px rgba(0, 134, 191, 0.18);
}
.leader-photo-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.leader-office-pill {
    display: inline-block;
    padding: 0.25rem 0.7rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    background: #eff6ff;
    color: #082B4C;
    border: 1px solid #bfdbfe;
    margin-bottom: 0.35rem;
}
.leader-card-name {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #082B4C;
    line-height: 1.35;
}
.leader-message-box {
    margin: 0;
    color: #334155;
    font-size: 0.94rem;
    line-height: 1.75;
    background: #f8fafc;
    padding: 0.9rem 1rem;
    border-radius: 12px;
    border-inline-start: 3px solid #C79939;
    flex: 1;
}
.leader-card-foot {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.82rem;
    color: #475569;
    border-top: 1px dashed #e2e8f0;
    padding-top: 0.75rem;
}
.hierarchy-group-block {
    margin-top: 2.25rem;
}
.hierarchy-group-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.9rem 1.25rem;
    background: linear-gradient(90deg, rgba(8,43,76,0.06), rgba(0,134,191,0.04));
    border-radius: 14px;
    border-inline-start: 4px solid #0086BF;
    margin-bottom: 1.25rem;
}
.hierarchy-group-head h3 {
    margin: 0;
    font-size: 1.15rem;
    color: #082B4C;
}
.hierarchy-group-head small {
    color: #475569;
    font-weight: 600;
}
.portal-section-switcher {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    margin-bottom: 1.75rem;
}
.portal-switch-pill {
    padding: 0.6rem 1.2rem;
    border-radius: 999px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #082B4C;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
}
.portal-switch-pill:hover,
.portal-switch-pill.is-active {
    background: #082B4C;
    color: #ffffff;
    border-color: #082B4C;
}
</style>

<!-- Administrations Directory Luxury Hero -->
<section class="portal-luxury-hero">
    <div class="portal-hero-container">
        <div class="portal-breadcrumb">
            <a href="<?= $baseUrl ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('القيادة والإدارات', 'Leadership & Administrations')) ?></span>
        </div>

        <div class="portal-hero-badge">
            <span><?= htmlspecialchars(__t('جامعة السودان التقانية', 'Sudan Technological University')) ?></span>
            <span class="badge-dot">•</span>
            <span><?= htmlspecialchars(__t('الهيكل القيادي والإداري', 'Executive & Administrative Structure')) ?></span>
        </div>

        <h1 class="portal-main-title"><?= htmlspecialchars(__t('القيادة العليا وإدارات جامعة السودان التقانية', 'University Executive Leadership & Administrations')) ?></h1>
        <p class="portal-subtitle">
            <?= htmlspecialchars(__t('منظومة الحوكمة القيادية بقيادة مدير الجامعة، نائب المدير، ووكيل الجامعة، وما يتبع لكل مكتب من إدارات مركزية متخصصة، إلى جانب الوحدات الإدارية المستقلة بكل كلية.', 'University executive governance led by the President, Deputy President, and Provost, organizing specialized central directorates and independent college administrative units.')) ?>
        </p>

        <div class="portal-stats-bar">
            <div class="portal-stat-item">
                <span class="stat-number"><?= count($leadership) ?: 3 ?></span>
                <span class="stat-txt"><?= htmlspecialchars(__t('المناصب القيادية العليا', 'Executive Leadership Offices')) ?></span>
            </div>
            <div class="portal-stat-item">
                <span class="stat-number"><?= count($uniAdmins) ?></span>
                <span class="stat-txt"><?= htmlspecialchars(__t('إدارة جامعية مركزية', 'Central Directorates')) ?></span>
            </div>
            <div class="portal-stat-item">
                <span class="stat-number"><?= count($collegeAdmins) ?></span>
                <span class="stat-txt"><?= htmlspecialchars(__t('وحدة وإدارة بالـكليات', 'College Units')) ?></span>
            </div>
        </div>
    </div>
</section>

<section class="portal-content-section">
    <div class="portal-container">

        <div class="portal-section-switcher">
            <a href="#executive-leadership" class="portal-switch-pill is-active">👑 <?= htmlspecialchars(__t('القيادات العليا', 'Executive Leadership')) ?></a>
            <a href="#uni-admins" class="portal-switch-pill">🏛️ <?= htmlspecialchars(__t('الإدارات المركزية (' . count($uniAdmins) . ')', 'Central Directorates (' . count($uniAdmins) . ')')) ?></a>
            <a href="#college-admins" class="portal-switch-pill">🎓 <?= htmlspecialchars(__t('إدارات ووحدات الكليات (' . count($collegeAdmins) . ')', 'College Units (' . count($collegeAdmins) . ')')) ?></a>
        </div>

        <!-- 1. EXECUTIVE LEADERSHIP CARDS -->
        <div id="executive-leadership">
            <div class="portal-section-intro">
                <div>
                    <span class="portal-subkicker"><?= htmlspecialchars(__t('القيادة التنفيذية العليا', 'Executive Leadership')) ?></span>
                    <h2><?= htmlspecialchars(__t('قيادة جامعة السودان التقانية', 'University Executive Offices')) ?></h2>
                    <p><?= htmlspecialchars(__t('تتوزع الإدارات المركزية في الجامعة وفق التبعية المباشرة لمكاتب القيادة الثلاثة لضمان تكامل التخطيط الأكاديمي والإداري والمالي.', 'Central directorates report directly across the three executive offices to integrate academic, administrative, and operational governance.')) ?></p>
                </div>
            </div>

            <div class="leadership-stage-grid">
                <?php foreach ($leadership as $leader): ?>
                    <?php
                    $officeKey = (string) ($leader['office_key'] ?? 'president');
                    $meta = $officeLabels[$officeKey] ?? $officeLabels['president'];
                    $officeTitle = Lang::isEnglish() && !empty($leader['office_title_en'])
                        ? (string) $leader['office_title_en']
                        : Lang::term((string) ($leader['office_title'] ?? ''));
                    $personName = Lang::isEnglish() && !empty($leader['person_name_en'])
                        ? (string) $leader['person_name_en']
                        : Lang::personName((string) ($leader['person_name'] ?? ''));
                    $supervisedCount = count($groupedUniAdmins[$officeKey] ?? []);
                    ?>
                    <article class="leader-profile-card">
                        <div class="leader-card-top">
                            <div class="leader-photo-frame">
                                <?php if (!empty($leader['photo_path'])): ?>
                                    <img src="<?= htmlspecialchars((string) $leader['photo_path']) ?>" alt="<?= htmlspecialchars($personName ?: $officeTitle) ?>">
                                <?php else: ?>
                                    <span><?= htmlspecialchars($meta['icon']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="leader-office-pill"><?= htmlspecialchars($officeTitle) ?></span>
                                <h3 class="leader-card-name"><?= htmlspecialchars($personName !== '' ? $personName : $officeTitle) ?></h3>
                            </div>
                        </div>

                        <?php if (!empty($leader['message'])): ?>
                            <p class="leader-message-box"><?= htmlspecialchars((string) $leader['message']) ?></p>
                        <?php endif; ?>

                        <div class="leader-card-foot">
                            <span>
                                🏛️ <?= htmlspecialchars(__t("تشرف على {$supervisedCount} إدارات مركزية", "Oversees {$supervisedCount} central directorates")) ?>
                            </span>
                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                <?php if (!empty($leader['email'])): ?>
                                    <a href="mailto:<?= htmlspecialchars((string) $leader['email']) ?>" dir="ltr" style="color:#0086BF;font-weight:700;text-decoration:none;"><?= htmlspecialchars((string) $leader['email']) ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 2. CENTRAL UNIVERSITY ADMINISTRATIONS BY SUPERVISOR OFFICE -->
        <div id="uni-admins" style="margin-top: 3.5rem;">
            <div class="portal-section-intro">
                <div>
                    <span class="portal-subkicker"><?= htmlspecialchars(__t('الهيكل التنظيمي المركزي', 'Central Organizational Structure')) ?></span>
                    <h2><?= htmlspecialchars(__t('الإدارات المركزية للجامعة حسب التبعية القيادية', 'Central Administrations by Executive Office')) ?></h2>
                    <p><?= htmlspecialchars(__t('تختص العمادات بالشؤون العلمية والأكاديمية، بينما تتولى هذه الإدارات المركزية المهام الفنية والتقنية والإدارية والمالية وخدمة المنسوبين.', 'Deanships govern academic affairs, while these central directorates oversee finance, HR, digital transformation, engineering, media, and institutional services.')) ?></p>
                </div>
            </div>

            <?php foreach (['president', 'deputy_president', 'provost'] as $officeKey): ?>
                <?php
                $groupItems = $groupedUniAdmins[$officeKey] ?? [];
                if (empty($groupItems)) {
                    continue;
                }
                $officeRecord = $leadershipByKey[$officeKey] ?? null;
                $officeMeta = $officeLabels[$officeKey];
                $headingText = __t($officeMeta['ar'], $officeMeta['en']);
                $leaderNameDisplay = '';
                if (is_array($officeRecord) && !empty($officeRecord['person_name'])) {
                    $leaderNameDisplay = Lang::isEnglish() && !empty($officeRecord['person_name_en'])
                        ? (string) $officeRecord['person_name_en']
                        : Lang::personName((string) $officeRecord['person_name']);
                }
                ?>
                <div class="hierarchy-group-block" id="office-<?= htmlspecialchars($officeKey) ?>">
                    <div class="hierarchy-group-head">
                        <h3><?= htmlspecialchars($officeMeta['icon'] . ' ' . $headingText) ?></h3>
                        <small>
                            <?= $leaderNameDisplay !== '' ? htmlspecialchars($leaderNameDisplay . ' • ') : '' ?>
                            <?= htmlspecialchars(__t(count($groupItems) . ' إدارة', count($groupItems) . ' Directorates')) ?>
                        </small>
                    </div>

                    <div class="deanships-portal-grid">
                        <?php foreach ($groupItems as $adm): ?>
                            <div class="deanship-portal-card">
                                <div class="deanship-card-head">
                                    <div class="deanship-avatar-icon">
                                        <span><?= htmlspecialchars((string) ($adm['icon'] ?? '🏛️')) ?></span>
                                    </div>
                                    <div class="deanship-head-meta">
                                        <span class="deanship-status-pill"><?= htmlspecialchars(__t($officeMeta['badge_ar'], $officeMeta['badge_en'])) ?></span>
                                        <h3 class="deanship-portal-title"><?= htmlspecialchars(Lang::term((string) $adm['name'])) ?></h3>
                                        <?php if (!empty($adm['manager_name'])): ?>
                                            <span class="dean-name-label">
                                                <?= htmlspecialchars(Lang::term((string) ($adm['role_title'] ?: 'مدير الإدارة'))) ?>:
                                                <?= htmlspecialchars(Lang::personName((string) $adm['manager_name'])) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!empty($adm['description'])): ?>
                                    <p class="deanship-portal-desc"><?= htmlspecialchars((string) $adm['description']) ?></p>
                                <?php endif; ?>

                                <div class="deanship-portal-footer">
                                    <a href="<?= $baseUrl ?>/administration/<?= (int) $adm['id'] ?>" class="btn-portal-visit">
                                        <span><?= htmlspecialchars(__t('عرض تفاصيل الإدارة', 'View Directorate Details')) ?></span>
                                        <?= __t('&larr;', '&rarr;') ?>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 3. COLLEGE ADMINISTRATIONS & UNITS -->
        <div id="college-admins" style="margin-top: 4rem;">
            <div class="portal-section-intro">
                <div>
                    <span class="portal-subkicker"><?= htmlspecialchars(__t('الإدارات الميدانية بالكليات', 'Field & College Units')) ?></span>
                    <h2><?= htmlspecialchars(__t('إدارات ووحدات كليات الجامعة', 'Colleges Administrations & Field Units')) ?></h2>
                    <p><?= htmlspecialchars(__t('تضم وحدات شؤون الطلاب، مكاتب المسجلين، المعامل والورش الهندسية، ووحدات التدريب الميداني، وتُدار كل منها حصراً من لوحة الكلية التابعة لها.', 'Includes student affairs units, registrar offices, laboratories, and field training units, each managed independently from its respective college portal.')) ?></p>
                </div>
            </div>

            <?php if (empty($collegeAdmins)): ?>
                <div style="padding: 2rem; text-align: center; background: #f8fafc; border-radius: 16px; border: 1px dashed #cbd5e1; color: #64748b;">
                    <?= htmlspecialchars(__t('لا توجد وحدات إدارية فرعية مسجلة للكليات بعد.', 'No college administrative units registered yet.')) ?>
                </div>
            <?php else: ?>
                <div class="deanships-portal-grid">
                    <?php foreach ($collegeAdmins as $adm): ?>
                        <?php
                        $cSlug = (string) ($adm['college_slug'] ?? '');
                        $cInfo = $collegeMap[$cSlug] ?? null;
                        $cDisplay = is_array($cInfo)
                            ? Lang::collegeName($cSlug, (string) ($cInfo['name'] ?? $cSlug))
                            : $cSlug;
                        ?>
                        <div class="deanship-portal-card">
                            <div class="deanship-card-head">
                                <div class="deanship-avatar-icon">
                                    <span><?= htmlspecialchars((string) ($adm['icon'] ?? '🏢')) ?></span>
                                </div>
                                <div class="deanship-head-meta">
                                    <span class="deanship-status-pill"><?= htmlspecialchars($cDisplay) ?></span>
                                    <h3 class="deanship-portal-title"><?= htmlspecialchars(Lang::term((string) $adm['name'])) ?></h3>
                                    <?php if (!empty($adm['manager_name'])): ?>
                                        <span class="dean-name-label">
                                            <?= htmlspecialchars(Lang::term((string) ($adm['role_title'] ?: 'مسؤول الوحدة'))) ?>:
                                            <?= htmlspecialchars(Lang::personName((string) $adm['manager_name'])) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!empty($adm['description'])): ?>
                                <p class="deanship-portal-desc"><?= htmlspecialchars((string) $adm['description']) ?></p>
                            <?php endif; ?>

                            <div class="deanship-portal-footer">
                                <a href="<?= $baseUrl ?>/administration/<?= (int) $adm['id'] ?>" class="btn-portal-visit">
                                    <span><?= htmlspecialchars(__t('عرض بيانات الوحدة', 'View Unit Details')) ?></span>
                                    <?= __t('&larr;', '&rarr;') ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
