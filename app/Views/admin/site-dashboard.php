<?php
$activeTab = $activeTab ?? 'overview';
$counts = $counts ?? [
    'colleges' => count($colleges ?? []),
    'deanships' => count($deanships ?? []),
    'administrations' => count($administrations ?? []),
    'faculty' => count($facultyMembers ?? []),
    'content' => count($content ?? []),
    'users' => count($users ?? []),
    'students' => (int) ($stuPassStats['total_students'] ?? 0),
];
$navLinks = $siteSettings['topbar_links'] ?? [];
$slides = $hero['slides'] ?? [];
$cssPath = __DIR__ . '/../../../public/assets/css/app.css';
$assetVersion = is_file($cssPath) ? (string) filemtime($cssPath) : '1';
$baseSiteAdmin = htmlspecialchars($config['base_url']) . '/site-admin';
$tabTitles = [
    'overview' => 'النظرة العامة للمنظومة',
    'settings' => 'الهوية وإعدادات الواجهة الرئيسية',
    'colleges' => 'إدارة كليات الجامعة (' . $counts['colleges'] . ')',
    'deanships' => 'إدارة العمادات (' . $counts['deanships'] . ')',
    'administrations' => 'القيادة العليا والإدارات المركزية (' . $counts['administrations'] . ')',
    'faculty' => 'إدارة هيئة التدريس (' . $counts['faculty'] . ')',
    'users' => 'إدارة المستخدمين والصلاحيات (' . $counts['users'] . ')',
    'stu-pass' => 'إدارة بطاقات STU Pass والطلاب (' . $counts['students'] . ')',
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tabTitles[$activeTab] ?? 'لوحة الإدارة المركزية') ?> - جامعة السودان التقانية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800;900&family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= htmlspecialchars($config['base_url']) ?>/public/assets/css/app.css?v=<?= urlencode($assetVersion) ?>">
</head>
<body class="admin-body builder-admin-body">

<!-- Global Datalist for Sudanese States -->
<datalist id="sudan-states-list">
    <option value="ولاية الخرطوم">
    <option value="ولاية الجزيرة">
    <option value="ولاية البحر الأحمر">
    <option value="ولاية كسلا">
    <option value="ولاية القضارف">
    <option value="ولاية سنار">
    <option value="ولاية النيل الأزرق">
    <option value="ولاية النيل الأبيض">
    <option value="ولاية الشمالية">
    <option value="ولاية نهر النيل">
    <option value="ولاية شمال كردفان">
    <option value="ولاية جنوب كردفان">
    <option value="ولاية غرب كردفان">
    <option value="ولاية شمال دارفور">
    <option value="ولاية جنوب دارفور">
    <option value="ولاية غرب دارفور">
    <option value="ولاية وسط دارفور">
    <option value="ولاية شرق دارفور">
</datalist>

<div class="builder-shell">
    <!-- Sidebar Navigation -->
    <aside class="builder-sidebar">
        <a class="builder-brand" href="<?= $baseSiteAdmin ?>?tab=overview">
            <span class="builder-brand-mark">STU</span>
            <span class="builder-brand-copy">
                <strong>جامعة السودان التقانية</strong>
                <small>لوحة الإدارة المركزية</small>
            </span>
        </a>

        <div class="builder-user">
            <div class="builder-user-avatar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div>
                <strong><?= htmlspecialchars($user['name']) ?></strong>
                <span class="builder-user-badge">مدير الموقع العام</span>
            </div>
        </div>

        <nav class="builder-nav">
            <a href="<?= $baseSiteAdmin ?>?tab=overview" class="<?= $activeTab === 'overview' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                <span>النظرة العامة</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=settings" class="<?= $activeTab === 'settings' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                    <path d="M2 12h20"></path>
                </svg>
                <span>الهوية وإعدادات الواجهة</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=colleges" class="highlight-link <?= $activeTab === 'colleges' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>إدارة كليات الجامعة (<?= $counts['colleges'] ?>)</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=deanships" class="highlight-link <?= $activeTab === 'deanships' ? 'is-active' : '' ?>" style="border-right-color: #00B86B;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>إدارة العمادات (<?= $counts['deanships'] ?>)</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=administrations" class="<?= $activeTab === 'administrations' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <span>القيادة والإدارات المركزية (<?= $counts['administrations'] ?>)</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=faculty" class="<?= $activeTab === 'faculty' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>إدارة هيئة التدريس (<?= $counts['faculty'] ?>)</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=users" class="<?= $activeTab === 'users' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span>إدارة المستخدمين (<?= $counts['users'] ?>)</span>
            </a>
            <a href="<?= $baseSiteAdmin ?>?tab=stu-pass" class="<?= $activeTab === 'stu-pass' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <circle cx="9" cy="10" r="2"></circle>
                    <path d="M15 8h2M15 12h2M7 16h10"></path>
                </svg>
                <span>بطاقات STU Pass (<?= $counts['students'] ?>)</span>
            </a>
        </nav>

        <div class="builder-sidebar-panel">
            <span class="builder-panel-label">إحصاءات المنظومة الشاملة</span>
            <div class="builder-mini-stats">
                <article>
                    <strong><?= $counts['colleges'] ?></strong>
                    <span>كليات</span>
                </article>
                <article>
                    <strong><?= $counts['deanships'] ?></strong>
                    <span>عمادات</span>
                </article>
                <article>
                    <strong><?= $counts['administrations'] ?></strong>
                    <span>إدارات</span>
                </article>
                <article>
                    <strong><?= $counts['faculty'] ?></strong>
                    <span>تدريس</span>
                </article>
                <article>
                    <strong><?= $counts['content'] ?></strong>
                    <span>منشورات</span>
                </article>
                <article>
                    <strong><?= $counts['users'] ?></strong>
                    <span>مستخدمين</span>
                </article>
            </div>
        </div>

        <div class="builder-sidebar-actions">
            <a class="button button-primary builder-preview-btn" href="<?= htmlspecialchars($config['base_url']) ?>/?preview=1" target="_blank">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                    <polyline points="15 3 21 3 21 9"></polyline>
                    <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
                <span>معاينة الموقع للزوار</span>
            </a>
            <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <button class="button button-secondary builder-logout" type="submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <main class="builder-workspace">
        <header class="builder-topbar" id="overview">
            <div>
                <span class="builder-kicker">جامعة السودان التقانية &bull; الإدارة المركزية</span>
                <h1><?= htmlspecialchars($tabTitles[$activeTab] ?? 'لوحة التحكم والإشراف العام') ?></h1>
                <p>
                    <?php if ($activeTab === 'overview'): ?>
                        مساحة مركزية منظمة: اختر أي قسم أدناه أو من القائمة الجانبية للانتقال إلى صفحته المستقلة.
                    <?php else: ?>
                        <a href="<?= $baseSiteAdmin ?>?tab=overview" style="color:#0b5daa;font-weight:700;text-decoration:none;">← العودة إلى النظرة العامة</a>
                        <?php if ($activeTab === 'settings'): ?>
                            &nbsp;|&nbsp; <a href="#branding" style="color:#475569;">الهوية</a>
                            &bull; <a href="#hero" style="color:#475569;">السلايدر</a>
                            &bull; <a href="#about-tabs" style="color:#475569;">عن الجامعة</a>
                            &bull; <a href="#navigation" style="color:#475569;">القائمة العلوية</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="builder-status">
                <span class="builder-status-dot"></span>
                <span>النظام: متصل ونشط</span>
            </div>
        </header>

        <?php if (!empty($message)): ?>
            <div class="admin-notice success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><?= htmlspecialchars($message) ?></span>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="admin-notice error">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($activeTab === 'overview'): ?>
            <!-- Key Metrics Cards -->
            <section class="builder-overview-grid">
                <article class="builder-overview-card">
                    <div class="boc-icon">🏫</div>
                    <div class="boc-data">
                        <span>الكليات المنشورة</span>
                        <strong><?= $counts['colleges'] ?></strong>
                        <small>كليات بمواقع وبوابات مستقلة</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">📰</div>
                    <div class="boc-data">
                        <span>إجمالي المنشورات</span>
                        <strong><?= $counts['content'] ?></strong>
                        <small>أخبار وفعاليات ومقالات أكاديمية</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">🎓</div>
                    <div class="boc-data">
                        <span>بطاقات STU Pass</span>
                        <strong><?= (int) ($stuPassStats['active_cards'] ?? $counts['students']) ?></strong>
                        <small>من أصل <?= $counts['students'] ?> طالباً مسجلاً</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">👥</div>
                    <div class="boc-data">
                        <span>فريق الإدارة والمحررين</span>
                        <strong><?= $counts['users'] ?></strong>
                        <small>حسابات مفعلة داخل النظام</small>
                    </div>
                </article>
            </section>

            <!-- Quick Directory Grid linking to separate module pages -->
            <section class="admin-panel" style="margin-top: 1.75rem;">
                <div class="builder-section-head" style="margin-bottom: 1.25rem;">
                    <div>
                        <span class="builder-block-type">Modules Directory</span>
                        <h2>أقسام الإدارة المستقلة</h2>
                    </div>
                    <p>افتح كل قسم في صفحته المستقلة للتحكم السريع والمنظم دون تكدّس.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                    <a href="<?= $baseSiteAdmin ?>?tab=settings" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🌐</div>
                        <div class="boc-data">
                            <span>الهوية والواجهة</span>
                            <strong style="font-size:1.05rem;">إعدادات الموقع</strong>
                            <small>الهوية، السلايدر، عن الجامعة، القائمة العلوية</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=colleges" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🏫</div>
                        <div class="boc-data">
                            <span>كليات الجامعة</span>
                            <strong style="font-size:1.05rem;"><?= $counts['colleges'] ?> كلية تقانية</strong>
                            <small>إضافة وتعديل الكليات والبيانات</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=deanships" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">📚</div>
                        <div class="boc-data">
                            <span>العمادات الأكاديمية</span>
                            <strong style="font-size:1.05rem;"><?= $counts['deanships'] ?> عمادات</strong>
                            <small>إدارة العمادات ومهامها ومراسلاتها</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=administrations" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🏢</div>
                        <div class="boc-data">
                            <span>القيادة العليا والإدارات</span>
                            <strong style="font-size:1.05rem;"><?= $counts['administrations'] ?> إدارة مركزية</strong>
                            <small>المدير، نائب المدير، الوكيل والإدارات المركزية</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=faculty" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">👨‍🏫</div>
                        <div class="boc-data">
                            <span>هيئة التدريس</span>
                            <strong style="font-size:1.05rem;"><?= $counts['faculty'] ?> عضواً</strong>
                            <small>إضافة وتحديث الأساتذة وتخصصاتهم</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=users" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🔐</div>
                        <div class="boc-data">
                            <span>المستخدمون والصلاحيات</span>
                            <strong style="font-size:1.05rem;"><?= $counts['users'] ?> حساباً</strong>
                            <small>إضافة مستخدمين، أدوار، وكلمات مرور</small>
                        </div>
                    </a>
                    <a href="<?= $baseSiteAdmin ?>?tab=stu-pass" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🎫</div>
                        <div class="boc-data">
                            <span>الهوية الرقمية للطلاب</span>
                            <strong style="font-size:1.05rem;">STU Pass (<?= $counts['students'] ?>)</strong>
                            <small>إصدار البطاقات، QR، واستيراد CSV</small>
                        </div>
                    </a>
                </div>
            </section>
        <?php elseif ($activeTab === 'settings'): ?>
            <?php require __DIR__ . '/partials/site-settings.php'; ?>
        <?php elseif ($activeTab === 'colleges'): ?>
            <?php require __DIR__ . '/partials/colleges-manager.php'; ?>
        <?php elseif ($activeTab === 'deanships'): ?>
            <?php require __DIR__ . '/partials/deanships-manager.php'; ?>
        <?php elseif ($activeTab === 'administrations'): ?>
            <?php require __DIR__ . '/partials/administrations-manager.php'; ?>
        <?php elseif ($activeTab === 'faculty'): ?>
            <?php require __DIR__ . '/partials/faculty-manager.php'; ?>
        <?php elseif ($activeTab === 'users'): ?>
            <?php require __DIR__ . '/partials/users-manager.php'; ?>
        <?php elseif ($activeTab === 'stu-pass'): ?>
            <?php require __DIR__ . '/partials/stu-pass-manager.php'; ?>
        <?php endif; ?>
    </main>
</div>

<!-- Inline JavaScript for Sub-Tabs, Drawers & Hash Compatibility -->
<script>
function switchCollegesTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-list');
    const createBtn = document.getElementById('btn-tab-create');
    const listView = document.getElementById('colleges-view-list');
    const createView = document.getElementById('colleges-view-create');
    if (!listBtn || !createBtn || !listView || !createView) return;

    if (tabKey === 'create') {
        createBtn.classList.add('is-active');
        listBtn.classList.remove('is-active');
        createView.style.display = 'block';
        listView.style.display = 'none';
    } else {
        listBtn.classList.add('is-active');
        createBtn.classList.remove('is-active');
        listView.style.display = 'block';
        createView.style.display = 'none';
    }
}

function toggleCollegeEditor(slug) {
    const drawer = document.getElementById('edit-drawer-' + slug);
    if (!drawer) return;
    if (drawer.style.display === 'none' || drawer.style.display === '') {
        document.querySelectorAll('.cmc-edit-drawer').forEach(d => d.style.display = 'none');
        drawer.style.display = 'block';
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        drawer.style.display = 'none';
    }
}

function switchDeanshipsTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-deanships-list');
    const createBtn = document.getElementById('btn-tab-deanships-create');
    const listView = document.getElementById('deanships-view-list');
    const createView = document.getElementById('deanships-view-create');
    if (!listBtn || !createBtn || !listView || !createView) return;

    if (tabKey === 'create') {
        createBtn.classList.add('is-active');
        listBtn.classList.remove('is-active');
        createView.style.display = 'block';
        listView.style.display = 'none';
    } else {
        listBtn.classList.add('is-active');
        createBtn.classList.remove('is-active');
        listView.style.display = 'block';
        createView.style.display = 'none';
    }
}

function toggleDeanshipEditor(id) {
    const drawer = document.getElementById('edit-deanship-drawer-' + id);
    if (!drawer) return;
    if (drawer.style.display === 'none' || drawer.style.display === '') {
        document.querySelectorAll('.cmc-edit-drawer').forEach(d => d.style.display = 'none');
        drawer.style.display = 'block';
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        drawer.style.display = 'none';
    }
}

function switchAdministrationsTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-admins-list');
    const createBtn = document.getElementById('btn-tab-admins-create');
    const listView = document.getElementById('admins-view-list');
    const createView = document.getElementById('admins-view-create');
    if (!listBtn || !createBtn || !listView || !createView) return;

    if (tabKey === 'create') {
        createBtn.classList.add('is-active');
        listBtn.classList.remove('is-active');
        createView.style.display = 'block';
        listView.style.display = 'none';
    } else {
        listBtn.classList.add('is-active');
        createBtn.classList.remove('is-active');
        listView.style.display = 'block';
        createView.style.display = 'none';
    }
}

function toggleAdminEditor(id) {
    const drawer = document.getElementById('edit-admin-drawer-' + id);
    if (!drawer) return;
    if (drawer.style.display === 'none' || drawer.style.display === '') {
        document.querySelectorAll('.cmc-edit-drawer').forEach(d => d.style.display = 'none');
        drawer.style.display = 'block';
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        drawer.style.display = 'none';
    }
}

function switchFacultyTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-faculty-list');
    const createBtn = document.getElementById('btn-tab-faculty-create');
    const listView = document.getElementById('faculty-view-list');
    const createView = document.getElementById('faculty-view-create');
    if (!listBtn || !createBtn || !listView || !createView) return;

    if (tabKey === 'create') {
        createBtn.classList.add('is-active');
        listBtn.classList.remove('is-active');
        createView.style.display = 'block';
        listView.style.display = 'none';
    } else {
        listBtn.classList.add('is-active');
        createBtn.classList.remove('is-active');
        listView.style.display = 'block';
        createView.style.display = 'none';
    }
}

function toggleFacultyEditor(id) {
    const drawer = document.getElementById('edit-faculty-drawer-' + id);
    if (!drawer) return;
    if (drawer.style.display === 'none' || drawer.style.display === '') {
        document.querySelectorAll('.cmc-edit-drawer').forEach(d => d.style.display = 'none');
        drawer.style.display = 'block';
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        drawer.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;
    const params = new URLSearchParams(window.location.search);
    if (!params.get('tab') && hash) {
        const hashToTab = {
            '#branding': 'settings',
            '#hero': 'settings',
            '#about-tabs': 'settings',
            '#navigation': 'settings',
            '#colleges-manager': 'colleges',
            '#tab-colleges-create': 'colleges',
            '#create-college': 'colleges',
            '#deanships-manager': 'deanships',
            '#administrations-manager': 'administrations',
            '#faculty-manager': 'faculty',
            '#users-manager': 'users',
            '#stu-pass-manager': 'stu-pass'
        };
        if (hashToTab[hash]) {
            window.location.replace('<?= $baseSiteAdmin ?>?tab=' + encodeURIComponent(hashToTab[hash]) + hash);
            return;
        }
    }
    if (hash === '#tab-colleges-create' || hash === '#create-college') {
        switchCollegesTab('create');
    }
});
</script>
</body>
</html>
