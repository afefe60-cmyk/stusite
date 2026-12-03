<?php
$navLinks = $siteSettings['topbar_links'] ?? [];
$slides = $hero['slides'] ?? [];
$cssPath = __DIR__ . '/../../../public/assets/css/app.css';
$assetVersion = is_file($cssPath) ? (string) filemtime($cssPath) : '1';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة المركزية - جامعة السودان التقانية</title>
    
    <!-- Prestigious Institutional Typography -->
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
    <!-- Sophisticated Sidebar -->
    <aside class="builder-sidebar">
        <a class="builder-brand" href="<?= htmlspecialchars($config['base_url']) ?>/site-admin">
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
            <a href="#overview" class="is-active">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                <span>النظرة العامة</span>
            </a>
            <a href="#branding">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                    <path d="M2 12h20"></path>
                </svg>
                <span>الهوية العامة</span>
            </a>
            <a href="#hero">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <span>سلايدر الواجهة</span>
            </a>
            <a href="#about-tabs">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 21h18M3 7v14M21 7v14M6 7V3h12v4M10 11v6M14 11v6"></path>
                </svg>
                <span>عن الجامعة</span>
            </a>
            <a href="#navigation">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <span>القائمة العلوية</span>
            </a>
            <a href="#colleges-manager" class="highlight-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>إدارة كليات الجامعة (<?= count($colleges) ?>)</span>
            </a>
            <a href="#deanships-manager" class="highlight-link" style="border-right-color: #00B86B;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>إدارة العمادات (<?= count($deanships ?? []) ?>)</span>
            </a>
            <a href="#administrations-manager">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <span>إدارة الإدارات والوحدات (<?= count($administrations ?? []) ?>)</span>
            </a>
            <a href="#faculty-manager">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>إدارة هيئة التدريس (<?= count($facultyMembers ?? []) ?>)</span>
            </a>
            <a href="#users-manager">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span>إدارة المستخدمين</span>
            </a>
            <a href="#stu-pass-manager">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <circle cx="9" cy="10" r="2"></circle>
                    <path d="M15 8h2M15 12h2M7 16h10"></path>
                </svg>
                <span>بطاقات STU Pass</span>
            </a>
        </nav>

        <div class="builder-sidebar-panel">
            <span class="builder-panel-label">إحصاءات المنظومة الشاملة</span>
            <div class="builder-mini-stats">
                <article>
                    <strong><?= count($colleges) ?></strong>
                    <span>كليات</span>
                </article>
                <article>
                    <strong><?= count($deanships ?? []) ?></strong>
                    <span>عمادات</span>
                </article>
                <article>
                    <strong><?= count($administrations ?? []) ?></strong>
                    <span>إدارات</span>
                </article>
                <article>
                    <strong><?= count($facultyMembers ?? []) ?></strong>
                    <span>تدريس</span>
                </article>
                <article>
                    <strong><?= count($content) ?></strong>
                    <span>منشورات</span>
                </article>
                <article>
                    <strong><?= count($users ?? []) ?></strong>
                    <span>مستخدمين</span>
                </article>
            </div>
        </div>

        <div class="builder-sidebar-actions">
            <a class="button button-primary builder-preview-btn" href="<?= htmlspecialchars($config['base_url']) ?>/" target="_blank">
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
                <h1>لوحة التحكم والإشراف العام</h1>
                <p>مساحة مركزية لإدارة هوية الموقع، السلايدر، المحتوى التأسيسي، وإدارة كافة كليات الجامعة ومحرريها.</p>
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

        <!-- Key Metrics Cards -->
        <section class="builder-overview-grid">
            <article class="builder-overview-card">
                <div class="boc-icon">🏫</div>
                <div class="boc-data">
                    <span>الكليات المنشورة</span>
                    <strong><?= count($colleges) ?></strong>
                    <small>كليات بمواقع وبوابات مستقلة</small>
                </div>
            </article>
            <article class="builder-overview-card">
                <div class="boc-icon">📰</div>
                <div class="boc-data">
                    <span>إجمالي المنشورات</span>
                    <strong><?= count($content) ?></strong>
                    <small>أخبار وفعاليات ومقالات أكاديمية</small>
                </div>
            </article>
            <article class="builder-overview-card">
                <div class="boc-icon">🖼️</div>
                <div class="boc-data">
                    <span>عناصر الواجهة الرئيسية</span>
                    <strong><?= count($slides) + count($aboutTabs) ?></strong>
                    <small>شرائح سلايدر وتبويبات تعريفية</small>
                </div>
            </article>
            <article class="builder-overview-card">
                <div class="boc-icon">👥</div>
                <div class="boc-data">
                    <span>فريق الإدارة والمحررين</span>
                    <strong><?= count($users ?? []) ?></strong>
                    <small>حسابات مفعلة داخل النظام</small>
                </div>
            </article>
        </section>

        <?php require __DIR__ . '/partials/site-settings.php'; ?>
        <?php require __DIR__ . '/partials/colleges-manager.php'; ?>
        <?php require __DIR__ . '/partials/deanships-manager.php'; ?>
        <?php require __DIR__ . '/partials/administrations-manager.php'; ?>
        <?php require __DIR__ . '/partials/faculty-manager.php'; ?>
        <?php require __DIR__ . '/partials/users-manager.php'; ?>
        <?php require __DIR__ . '/partials/stu-pass-manager.php'; ?>
<!-- Inline JavaScript for Tabs & Interactive Drawers -->
<script>
function switchCollegesTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-list');
    const createBtn = document.getElementById('btn-tab-create');
    const listView = document.getElementById('colleges-view-list');
    const createView = document.getElementById('colleges-view-create');

    if (tabKey === 'create') {
        createBtn.classList.add('is-active');
        listBtn.classList.remove('is-active');
        createView.style.display = 'block';
        listView.style.display = 'none';
        window.location.hash = '#tab-colleges-create';
    } else {
        listBtn.classList.add('is-active');
        createBtn.classList.remove('is-active');
        listView.style.display = 'block';
        createView.style.display = 'none';
        window.location.hash = '#colleges-manager';
    }
}

function toggleCollegeEditor(slug) {
    const drawer = document.getElementById('edit-drawer-' + slug);
    if (!drawer) return;
    
    if (drawer.style.display === 'none' || drawer.style.display === '') {
        // Close other drawers for neatness
        document.querySelectorAll('.cmc-edit-drawer').forEach(d => d.style.display = 'none');
        drawer.style.display = 'block';
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        drawer.style.display = 'none';
    }
}

// Deanships Tab & Drawer Functions
function switchDeanshipsTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-deanships-list');
    const createBtn = document.getElementById('btn-tab-deanships-create');
    const listView = document.getElementById('deanships-view-list');
    const createView = document.getElementById('deanships-view-create');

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

// Administrations Tab & Drawer Functions
function switchAdministrationsTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-admins-list');
    const createBtn = document.getElementById('btn-tab-admins-create');
    const listView = document.getElementById('admins-view-list');
    const createView = document.getElementById('admins-view-create');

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

// Faculty Tab & Drawer Functions
function switchFacultyTab(tabKey) {
    const listBtn = document.getElementById('btn-tab-faculty-list');
    const createBtn = document.getElementById('btn-tab-faculty-create');
    const listView = document.getElementById('faculty-view-list');
    const createView = document.getElementById('faculty-view-create');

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

// Auto open create tab if hash matches
document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash === '#tab-colleges-create' || window.location.hash === '#create-college') {
        switchCollegesTab('create');
    }
});
</script>
</body>
</html>
