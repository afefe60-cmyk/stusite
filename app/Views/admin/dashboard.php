<?php
$activeTab = $activeTab ?? 'overview';
$college = is_array($college ?? null) ? $college : [];
$collegeSlug = (string) ($college['slug'] ?? ($user['college_slug'] ?? ''));
$collegeName = (string) ($college['name'] ?? ($collegeSlug !== '' ? $collegeSlug : 'لوحة الكلية'));
$items = is_array($items ?? null) ? $items : [];
$departments = is_array($departments ?? null) ? $departments : [];
$administrations = is_array($administrations ?? null) ? $administrations : [];
$inquiries = is_array($inquiries ?? null) ? $inquiries : [];
$stuPassStats = is_array($stuPassStats ?? null) ? $stuPassStats : [];

$counts = [
    'content' => count($items),
    'departments' => count($departments),
    'administrations' => count($administrations),
    'inquiries' => count($inquiries),
    'new_inquiries' => count(array_filter($inquiries, fn (array $inq): bool => ($inq['status'] ?? 'new') === 'new')),
    'students' => (int) ($stuPassStats['total_students'] ?? 0),
];

$cssPath = __DIR__ . '/../../../public/assets/css/app.css';
$assetVersion = is_file($cssPath) ? (string) filemtime($cssPath) : '1';
$baseAdmin = htmlspecialchars($config['base_url']) . '/admin';
$baseUrl = htmlspecialchars($config['base_url']);
$csrfToken = htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8');

$tabTitles = [
    'overview' => 'النظرة العامة - ' . $collegeName,
    'publish' => 'نشر خبر أو فعالية جديدة',
    'content' => 'إدارة منشورات الكلية (' . $counts['content'] . ')',
    'departments' => 'الأقسام الأكاديمية (' . $counts['departments'] . ')',
    'administrations' => 'إدارات ووحدات الكلية (' . $counts['administrations'] . ')',
    'inquiries' => 'الاستفسارات والرسائل (' . $counts['inquiries'] . ')',
    'stu-pass' => 'بطاقات STU Pass والطلاب (' . $counts['students'] . ')',
    'profile' => 'ملف وهوية الكلية',
];

$typeLabels = [
    'news' => 'خبر',
    'event' => 'فعالية / ورشة',
    'article' => 'مقال / إنجاز',
];

$statusLabels = [
    'new' => 'جديد',
    'in_progress' => 'قيد المعالجة',
    'resolved' => 'تم الرد / مكتمل',
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tabTitles[$activeTab] ?? $collegeName) ?> - جامعة السودان التقانية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800;900&family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= $baseUrl ?>/public/assets/css/app.css?v=<?= urlencode($assetVersion) ?>">
</head>
<body class="admin-body builder-admin-body">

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
        <a class="builder-brand" href="<?= $baseAdmin ?>?tab=overview">
            <span class="builder-brand-mark">STU</span>
            <span class="builder-brand-copy">
                <strong><?= htmlspecialchars($collegeName) ?></strong>
                <small>لوحة تحكم الكلية المستقلة</small>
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
                <strong><?= htmlspecialchars((string) ($user['name'] ?? 'محرر الكلية')) ?></strong>
                <span class="builder-user-badge">محرر بوابة الكلية</span>
            </div>
        </div>

        <nav class="builder-nav">
            <a href="<?= $baseAdmin ?>?tab=overview" class="<?= $activeTab === 'overview' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                <span>النظرة العامة</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=publish" class="<?= $activeTab === 'publish' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 20h9"></path>
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                </svg>
                <span>نشر محتوى جديد</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=content" class="<?= $activeTab === 'content' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
                <span>منشورات الكلية (<?= $counts['content'] ?>)</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=departments" class="<?= $activeTab === 'departments' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>الأقسام الأكاديمية (<?= $counts['departments'] ?>)</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=administrations" class="<?= $activeTab === 'administrations' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <span>إدارات ووحدات الكلية (<?= $counts['administrations'] ?>)</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=inquiries" class="<?= $activeTab === 'inquiries' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>الاستفسارات والرسائل (<?= $counts['new_inquiries'] > 0 ? $counts['new_inquiries'] . ' جديد' : $counts['inquiries'] ?>)</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=stu-pass" class="<?= $activeTab === 'stu-pass' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <circle cx="9" cy="10" r="2"></circle>
                    <path d="M15 8h2M15 12h2M7 16h10"></path>
                </svg>
                <span>بطاقات STU Pass (<?= $counts['students'] ?>)</span>
            </a>
            <a href="<?= $baseAdmin ?>?tab=profile" class="<?= $activeTab === 'profile' ? 'is-active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span>ملف وهوية الكلية</span>
            </a>
        </nav>

        <div class="builder-sidebar-panel">
            <span class="builder-panel-label">ملخص الكلية الفوري</span>
            <div class="builder-mini-stats">
                <article>
                    <strong><?= $counts['content'] ?></strong>
                    <span>منشورات</span>
                </article>
                <article>
                    <strong><?= $counts['departments'] ?></strong>
                    <span>أقسام</span>
                </article>
                <article>
                    <strong><?= $counts['administrations'] ?></strong>
                    <span>وحدات</span>
                </article>
                <article>
                    <strong><?= $counts['inquiries'] ?></strong>
                    <span>استفسارات</span>
                </article>
            </div>
        </div>

        <div class="builder-sidebar-actions">
            <?php if ($collegeSlug !== ''): ?>
                <a class="button button-primary builder-preview-btn" href="<?= $baseUrl ?>/college/<?= urlencode($collegeSlug) ?>" target="_blank">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>عرض بوابة الكلية</span>
                </a>
            <?php endif; ?>
            <?php if (($user['role'] ?? '') === 'site_admin'): ?>
                <a class="button button-secondary" href="<?= $baseUrl ?>/site-admin?tab=overview" style="width:100%;justify-content:center;">
                    <span>لوحة الإدارة المركزية</span>
                </a>
            <?php endif; ?>
            <form method="post" action="<?= $baseUrl ?>/logout">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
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
                <span class="builder-kicker">بوابة الكلية &bull; <?= htmlspecialchars($collegeName) ?></span>
                <h1><?= htmlspecialchars($tabTitles[$activeTab] ?? $collegeName) ?></h1>
                <p>
                    <?php if ($activeTab === 'overview'): ?>
                        لوحة تحكم منظمة بصفحات مستقلة لإدارة محتوى الكلية، أقسامها الأكاديمية، وحداتها الإدارية، واستفسارات طلابها.
                    <?php else: ?>
                        <a href="<?= $baseAdmin ?>?tab=overview" style="color:#0b5daa;font-weight:700;text-decoration:none;">← العودة إلى النظرة العامة</a>
                    <?php endif; ?>
                </p>
            </div>
            <?php
            $collegeStatusLabel = trim((string) ($college['state'] ?? ''));
            if ($collegeStatusLabel !== '' && !empty($college['city'])) {
                $collegeStatusLabel .= ' • ' . trim((string) $college['city']);
            } elseif ($collegeStatusLabel === '') {
                $collegeStatusLabel = 'البوابة: متصلة ونشطة';
            }
            ?>
            <div class="builder-status">
                <span class="builder-status-dot"></span>
                <span><?= htmlspecialchars($collegeStatusLabel) ?></span>
            </div>
        </header>

        <?php if (!empty($message)): ?>
            <div class="admin-notice success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><?= htmlspecialchars((string) $message) ?></span>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="admin-notice error">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars((string) $error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($activeTab === 'overview'): ?>
            <section class="builder-overview-grid">
                <article class="builder-overview-card">
                    <div class="boc-icon">📰</div>
                    <div class="boc-data">
                        <span>منشورات الكلية</span>
                        <strong><?= $counts['content'] ?></strong>
                        <small>أخبار وفعاليات ومقالات الكلية</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">🎓</div>
                    <div class="boc-data">
                        <span>الأقسام الأكاديمية</span>
                        <strong><?= $counts['departments'] ?></strong>
                        <small>البرامج والتخصصات المعتمدة</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">🏢</div>
                    <div class="boc-data">
                        <span>إدارات ووحدات الكلية</span>
                        <strong><?= $counts['administrations'] ?></strong>
                        <small>تظهر ضمن إدارات ووحدات هذه الكلية فقط</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">📩</div>
                    <div class="boc-data">
                        <span>الاستفسارات</span>
                        <strong><?= $counts['inquiries'] ?></strong>
                        <small><?= $counts['new_inquiries'] ?> استفسار جديد بانتظار المراجعة</small>
                    </div>
                </article>
                <article class="builder-overview-card">
                    <div class="boc-icon">🪪</div>
                    <div class="boc-data">
                        <span>بطاقات STU Pass</span>
                        <strong><?= (int) ($stuPassStats['active_cards'] ?? $counts['students']) ?></strong>
                        <small>من أصل <?= $counts['students'] ?> طالب بالكلية</small>
                    </div>
                </article>
            </section>

            <section class="admin-panel" style="margin-top: 1.75rem;">
                <div class="builder-section-head" style="margin-bottom: 1.25rem;">
                    <div>
                        <span class="builder-block-type">College Workspace</span>
                        <h2>أقسام لوحة الكلية</h2>
                    </div>
                    <p>افتح أي قسم أدناه للعمل داخل صفحة مخصصة ومرتبة دون تداخل الأقسام.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                    <a href="<?= $baseAdmin ?>?tab=publish" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">✍️</div>
                        <div class="boc-data">
                            <span>نشر جديد</span>
                            <strong style="font-size:1.05rem;">إضافة خبر أو فعالية</strong>
                            <small>تحرير ورفع صورة ونشر فوري على البوابة</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=content" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">📚</div>
                        <div class="boc-data">
                            <span>الأرشيف والمحتوى</span>
                            <strong style="font-size:1.05rem;"><?= $counts['content'] ?> منشور</strong>
                            <small>تعديل أو حذف منشورات الكلية</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=departments" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🏛️</div>
                        <div class="boc-data">
                            <span>البرامج العلمية</span>
                            <strong style="font-size:1.05rem;"><?= $counts['departments'] ?> قسم أكاديمي</strong>
                            <small>إضافة وتحديث الدرجات ومدة الدراسة</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=administrations" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🏢</div>
                        <div class="boc-data">
                            <span>الوحدات الداخلية</span>
                            <strong style="font-size:1.05rem;"><?= $counts['administrations'] ?> إدارة ووحدة</strong>
                            <small>إدارة وحدات الكلية الخاصة المعزولة لها</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=inquiries" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">💬</div>
                        <div class="boc-data">
                            <span>صندوق المراسلات</span>
                            <strong style="font-size:1.05rem;"><?= $counts['inquiries'] ?> رسالة</strong>
                            <small>متابعة حالات الرد والملاحظات الإدارية</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=stu-pass" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">🪪</div>
                        <div class="boc-data">
                            <span>الهوية الرقمية</span>
                            <strong style="font-size:1.05rem;"><?= $counts['students'] ?> طالب</strong>
                            <small>إصدار وإدارة بطاقات طلاب الكلية</small>
                        </div>
                    </a>
                    <a href="<?= $baseAdmin ?>?tab=profile" class="builder-overview-card" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;">
                        <div class="boc-icon">⚙️</div>
                        <div class="boc-data">
                            <span>الهوية والاتصال</span>
                            <strong style="font-size:1.05rem;">ملف الكلية</strong>
                            <small>النبذة، الشعار، الغلاف، العنوان والتواصل</small>
                        </div>
                    </a>
                </div>
            </section>

        <?php elseif ($activeTab === 'publish'): ?>
            <section class="admin-panel" id="publish">
                <div class="builder-section-head">
                    <div>
                        <span class="builder-block-type">Content Publisher</span>
                        <h2>نشر خبر أو فعالية أو مقال جديد</h2>
                    </div>
                    <p>سيظهر المنشور مباشرة في صفحة الكلية وكذلك في البوابة الإخبارية الرئيسية للجامعة.</p>
                </div>

                <form method="post" action="<?= $baseUrl ?>/admin/content/create" enctype="multipart/form-data" class="create-college-form-wrapper" style="margin-top: 1.25rem;">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                    <div class="drawer-fields-grid">
                        <label>
                            <span>تصنيف المحتوى</span>
                            <select name="type">
                                <option value="news">خبر جامعي</option>
                                <option value="event">فعالية / ورشة عمل</option>
                                <option value="article">مقال / إنجاز علمي</option>
                            </select>
                        </label>
                        <label>
                            <span>عنوان المنشور <strong style="color:#ef4444;">*</strong></span>
                            <input type="text" name="title" placeholder="أدخل عنواناً واضحاً ومختصراً..." required>
                        </label>
                        <label class="drawer-span-full">
                            <span>الموجز التعريفي <strong style="color:#ef4444;">*</strong></span>
                            <textarea name="excerpt" rows="2" placeholder="فقرة تمهيدية قصيرة تظهر في البطاقات..." required></textarea>
                        </label>
                        <label class="drawer-span-full">
                            <span>النص الكامل للمنشور</span>
                            <textarea name="body" rows="6" placeholder="تفاصيل الخبر أو الفعالية أو المقال..."></textarea>
                        </label>
                        <label>
                            <span>رفع صورة (JPG / PNG / WEBP)</span>
                            <input type="file" name="image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <label>
                            <span>أو رابط صورة خارجي</span>
                            <input type="url" name="image" placeholder="https://example.com/photo.jpg" dir="ltr">
                        </label>
                    </div>

                    <div class="drawer-form-actions" style="margin-top: 1.5rem;">
                        <button type="submit" class="button button-primary">📢 نشر المحتوى الآن</button>
                        <a href="<?= $baseAdmin ?>?tab=content" class="button button-secondary">استعراض المنشورات</a>
                    </div>
                </form>
            </section>

        <?php elseif ($activeTab === 'content'): ?>
            <section class="admin-panel" id="content-list">
                <div class="colleges-manager-header">
                    <div>
                        <span class="builder-block-type">Content Archive</span>
                        <h2>منشورات <?= htmlspecialchars($collegeName) ?> (<?= $counts['content'] ?>)</h2>
                        <p>إدارة وتحديث الأخبار والفعاليات والمقالات المنشورة باسم الكلية.</p>
                    </div>
                    <a class="button button-primary" href="<?= $baseAdmin ?>?tab=publish">+ نشر محتوى جديد</a>
                </div>

                <?php if (empty($items)): ?>
                    <div style="padding: 2rem; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b;">
                        لا توجد منشورات مسجلة لهذه الكلية حتى الآن.
                    </div>
                <?php else: ?>
                    <div class="colleges-cards-grid" style="margin-top: 1.25rem;">
                        <?php foreach ($items as $item): ?>
                            <?php $itemId = (string) ($item['id'] ?? ''); ?>
                            <div class="college-manage-card">
                                <div class="cmc-top">
                                    <div class="cmc-identity">
                                        <span class="cmc-badge">
                                            <?= htmlspecialchars($typeLabels[$item['type'] ?? 'news'] ?? 'منشور') ?>
                                        </span>
                                        <div>
                                            <h3><?= htmlspecialchars((string) ($item['title'] ?? '')) ?></h3>
                                            <span class="cmc-slug-tag"><?= htmlspecialchars((string) ($item['created_at'] ?? '')) ?></span>
                                        </div>
                                    </div>
                                    <div class="cmc-actions-bar">
                                        <a href="<?= $baseUrl ?>/content/<?= urlencode($itemId) ?>" target="_blank" class="button button-secondary cmc-btn-preview">معاينة ↗</a>
                                        <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleCollegeItemDrawer('content-<?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8') ?>')">✏️ تعديل</button>
                                        <form method="post" action="<?= $baseUrl ?>/admin/content/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنشور نهائياً؟');" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($itemId) ?>">
                                            <button type="submit" class="button button-danger cmc-btn-delete">🗑️ حذف</button>
                                        </form>
                                    </div>
                                </div>

                                <p style="margin: 0.75rem 0 0; color: #475569; font-size: 0.92rem; line-height: 1.6;">
                                    <?= htmlspecialchars((string) ($item['excerpt'] ?? '')) ?>
                                </p>

                                <div class="cmc-edit-drawer" id="drawer-content-<?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8') ?>" style="display: none;">
                                    <form method="post" action="<?= $baseUrl ?>/admin/content/update" enctype="multipart/form-data" class="cmc-edit-form">
                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($itemId) ?>">

                                        <div class="drawer-header-bar">
                                            <h4>تعديل المنشور</h4>
                                            <button type="button" class="drawer-close-btn" onclick="toggleCollegeItemDrawer('content-<?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8') ?>')">✕ إغلاق</button>
                                        </div>

                                        <div class="drawer-fields-grid">
                                            <label>
                                                <span>التصنيف</span>
                                                <select name="type">
                                                    <option value="news" <?= ($item['type'] ?? '') === 'news' ? 'selected' : '' ?>>خبر جامعي</option>
                                                    <option value="event" <?= ($item['type'] ?? '') === 'event' ? 'selected' : '' ?>>فعالية / ورشة</option>
                                                    <option value="article" <?= ($item['type'] ?? '') === 'article' ? 'selected' : '' ?>>مقال / إنجاز</option>
                                                </select>
                                            </label>
                                            <label>
                                                <span>العنوان <strong style="color:#ef4444;">*</strong></span>
                                                <input type="text" name="title" value="<?= htmlspecialchars((string) ($item['title'] ?? '')) ?>" required>
                                            </label>
                                            <label class="drawer-span-full">
                                                <span>الموجز <strong style="color:#ef4444;">*</strong></span>
                                                <textarea name="excerpt" rows="2" required><?= htmlspecialchars((string) ($item['excerpt'] ?? '')) ?></textarea>
                                            </label>
                                            <label class="drawer-span-full">
                                                <span>التفاصيل الكاملة</span>
                                                <textarea name="body" rows="5"><?= htmlspecialchars((string) ($item['body'] ?? '')) ?></textarea>
                                            </label>
                                            <label>
                                                <span>استبدال الصورة (ملف)</span>
                                                <input type="file" name="image_upload" accept=".jpg,.jpeg,.png,.webp">
                                            </label>
                                            <label>
                                                <span>أو رابط الصورة</span>
                                                <input type="text" name="image" value="<?= htmlspecialchars((string) ($item['image'] ?? '')) ?>" dir="ltr">
                                            </label>
                                        </div>

                                        <div class="drawer-form-actions">
                                            <button type="submit" class="button button-primary">💾 حفظ التعديلات</button>
                                            <button type="button" class="button button-secondary" onclick="toggleCollegeItemDrawer('content-<?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8') ?>')">إلغاء</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($activeTab === 'departments'): ?>
            <section class="admin-panel" id="departments">
                <div class="colleges-manager-header">
                    <div>
                        <span class="builder-block-type">Academic Programs</span>
                        <h2>الأقسام الأكاديمية (<?= $counts['departments'] ?>)</h2>
                        <p>إضافة وتعديل التخصصات والدرجات العلمية المعتمدة في <?= htmlspecialchars($collegeName) ?>.</p>
                    </div>
                </div>

                <form method="post" action="<?= $baseUrl ?>/admin/department/create" class="create-college-form-wrapper" style="margin: 1.25rem 0;">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                    <div class="form-section-block" style="margin-bottom: 0;">
                        <h3 class="fsb-title">+ إضافة قسم أكاديمي جديد</h3>
                        <div class="drawer-fields-grid">
                            <label>
                                <span>اسم القسم <strong style="color:#ef4444;">*</strong></span>
                                <input type="text" name="name" placeholder="مثال: قسم هندسة البرمجيات" required>
                            </label>
                            <label>
                                <span>الدرجة العلمية</span>
                                <input type="text" name="degree" value="بكالوريوس (شرف)">
                            </label>
                            <label>
                                <span>مدة الدراسة</span>
                                <input type="text" name="duration" value="4 سنوات (8 فصول)">
                            </label>
                            <label class="drawer-span-full">
                                <span>نبذة عن القسم وأهدافه</span>
                                <textarea name="description" rows="2" placeholder="وصف موجز للمسارات والمعامل ومخرجات القسم..."></textarea>
                            </label>
                        </div>
                        <div class="drawer-form-actions" style="margin-top: 1rem;">
                            <button type="submit" class="button button-primary">✨ إضافة القسم الأكاديمي</button>
                        </div>
                    </div>
                </form>

                <?php if (empty($departments)): ?>
                    <div style="padding: 2rem; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b;">
                        لم تتم إضافة أقسام أكاديمية لهذه الكلية بعد.
                    </div>
                <?php else: ?>
                    <div class="colleges-cards-grid">
                        <?php foreach ($departments as $dept): ?>
                            <?php $deptId = (int) ($dept['id'] ?? 0); ?>
                            <div class="college-manage-card">
                                <div class="cmc-top">
                                    <div class="cmc-identity">
                                        <div class="cmc-avatar">🎓</div>
                                        <div>
                                            <h3><?= htmlspecialchars((string) ($dept['name'] ?? '')) ?></h3>
                                            <span class="cmc-badge"><?= htmlspecialchars((string) ($dept['degree'] ?? 'بكالوريوس')) ?></span>
                                            <span class="cmc-slug-tag"><?= htmlspecialchars((string) ($dept['duration'] ?? '')) ?></span>
                                        </div>
                                    </div>
                                    <div class="cmc-actions-bar">
                                        <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleCollegeItemDrawer('dept-<?= $deptId ?>')">✏️ تعديل</button>
                                        <form method="post" action="<?= $baseUrl ?>/admin/department/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم الأكاديمي؟');" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                            <input type="hidden" name="id" value="<?= $deptId ?>">
                                            <button type="submit" class="button button-danger cmc-btn-delete">🗑️ حذف</button>
                                        </form>
                                    </div>
                                </div>

                                <?php if (!empty($dept['description'])): ?>
                                    <p style="margin: 0.75rem 0 0; color: #475569; font-size: 0.92rem; line-height: 1.6;">
                                        <?= htmlspecialchars((string) $dept['description']) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="cmc-edit-drawer" id="drawer-dept-<?= $deptId ?>" style="display: none;">
                                    <form method="post" action="<?= $baseUrl ?>/admin/department/update" class="cmc-edit-form">
                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                        <input type="hidden" name="id" value="<?= $deptId ?>">

                                        <div class="drawer-header-bar">
                                            <h4>تعديل القسم: <?= htmlspecialchars((string) ($dept['name'] ?? '')) ?></h4>
                                            <button type="button" class="drawer-close-btn" onclick="toggleCollegeItemDrawer('dept-<?= $deptId ?>')">✕ إغلاق</button>
                                        </div>

                                        <div class="drawer-fields-grid">
                                            <label>
                                                <span>اسم القسم <strong style="color:#ef4444;">*</strong></span>
                                                <input type="text" name="name" value="<?= htmlspecialchars((string) ($dept['name'] ?? '')) ?>" required>
                                            </label>
                                            <label>
                                                <span>الدرجة العلمية</span>
                                                <input type="text" name="degree" value="<?= htmlspecialchars((string) ($dept['degree'] ?? '')) ?>">
                                            </label>
                                            <label>
                                                <span>مدة الدراسة</span>
                                                <input type="text" name="duration" value="<?= htmlspecialchars((string) ($dept['duration'] ?? '')) ?>">
                                            </label>
                                            <label class="drawer-span-full">
                                                <span>وصف القسم</span>
                                                <textarea name="description" rows="3"><?= htmlspecialchars((string) ($dept['description'] ?? '')) ?></textarea>
                                            </label>
                                        </div>

                                        <div class="drawer-form-actions">
                                            <button type="submit" class="button button-primary">💾 حفظ التعديلات</button>
                                            <button type="button" class="button button-secondary" onclick="toggleCollegeItemDrawer('dept-<?= $deptId ?>')">إلغاء</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($activeTab === 'administrations'): ?>
            <section class="admin-panel" id="administrations">
                <div class="colleges-manager-header">
                    <div>
                        <span class="builder-block-type">College Units &amp; Directorates</span>
                        <h2>إدارات ووحدات <?= htmlspecialchars($collegeName) ?> (<?= $counts['administrations'] ?>)</h2>
                        <p>
                            هذه المساحة مخصصة حصراً لوحدات وإدارات <strong><?= htmlspecialchars($collegeName) ?></strong> (مثل المسجل، شؤون الطلاب، المعامل، التدريب الميداني، الجودة بالكلية) ولا يظهر هنا أي إدارة لجامعة أخرى أو كلية أخرى.
                        </p>
                    </div>
                    <div class="colleges-tabs-bar">
                        <button type="button" class="cmc-tab-btn is-active" id="btn-college-admins-list" onclick="switchCollegeAdminsTab('list')">
                            🏢 الوحدات المسجلة <span class="tab-count"><?= $counts['administrations'] ?></span>
                        </button>
                        <button type="button" class="cmc-tab-btn" id="btn-college-admins-create" onclick="switchCollegeAdminsTab('create')">
                            <span>+ إضافة وحدة / إدارة للكلية</span>
                        </button>
                    </div>
                </div>

                <!-- LIST OF ISOLATED COLLEGE UNITS -->
                <div id="college-admins-view-list">
                    <?php if (empty($administrations)): ?>
                        <div style="padding: 2rem; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b;">
                            لا توجد وحدات إدارية مسجلة حالياً ضمن <?= htmlspecialchars($collegeName) ?>. اضغط على «+ إضافة وحدة / إدارة للكلية» لإضافة أول وحدة.
                        </div>
                    <?php else: ?>
                        <div class="colleges-cards-grid">
                            <?php foreach ($administrations as $unit): ?>
                                <?php $unitId = (int) ($unit['id'] ?? 0); ?>
                                <div class="college-manage-card">
                                    <div class="cmc-top">
                                        <div class="cmc-identity">
                                            <div class="cmc-avatar" style="font-size: 1.5rem; background: #e0f2fe; color: #0369a1; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                                <?php if (!empty($unit['manager_photo'])): ?>
                                                    <img src="<?= htmlspecialchars((string) $unit['manager_photo']) ?>" alt="<?= htmlspecialchars((string) ($unit['manager_name'] ?? '')) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                                <?php else: ?>
                                                    <?= htmlspecialchars((string) ($unit['icon'] ?: '🏢')) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h3><?= htmlspecialchars((string) ($unit['name'] ?? '')) ?></h3>
                                                <span class="cmc-badge">🎓 وحدة تابعة لـ <?= htmlspecialchars($collegeName) ?></span>
                                                <span class="cmc-slug-tag">
                                                    <?= htmlspecialchars((string) (($unit['role_title'] ?: 'مسؤول الوحدة') . (!empty($unit['manager_name']) ? ': ' . $unit['manager_name'] : ''))) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="cmc-actions-bar">
                                            <a href="<?= $baseUrl ?>/administration/<?= $unitId ?>" target="_blank" class="button button-secondary cmc-btn-preview">معاينة ↗</a>
                                            <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleCollegeItemDrawer('unit-<?= $unitId ?>')">✏️ تعديل</button>
                                            <form method="post" action="<?= $baseUrl ?>/admin/administration/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذه الوحدة الإدارية؟');" style="display:inline;">
                                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                <input type="hidden" name="id" value="<?= $unitId ?>">
                                                <button type="submit" class="button button-danger cmc-btn-delete">🗑️ حذف</button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="cmc-quick-details">
                                        <div class="cmc-detail-item">
                                            <span class="cmc-label">البريد الإلكتروني:</span>
                                            <strong dir="ltr"><?= htmlspecialchars((string) ($unit['email'] ?: ($college['email'] ?? 'info@stu.edu.sd'))) ?></strong>
                                        </div>
                                        <div class="cmc-detail-item">
                                            <span class="cmc-label">الهاتف:</span>
                                            <strong dir="ltr"><?= htmlspecialchars((string) ($unit['phone'] ?: '+249 183 712345')) ?></strong>
                                        </div>
                                        <div class="cmc-detail-item">
                                            <span class="cmc-label">الموقع والمكتب:</span>
                                            <strong><?= htmlspecialchars((string) ($unit['location'] ?: 'مقر الكلية')) ?></strong>
                                        </div>
                                    </div>

                                    <div class="cmc-edit-drawer" id="drawer-unit-<?= $unitId ?>" style="display: none;">
                                        <form method="post" action="<?= $baseUrl ?>/admin/administration/update" enctype="multipart/form-data" class="cmc-edit-form">
                                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                            <input type="hidden" name="id" value="<?= $unitId ?>">

                                            <div class="drawer-header-bar">
                                                <h4>تعديل الوحدة: <?= htmlspecialchars((string) ($unit['name'] ?? '')) ?></h4>
                                                <button type="button" class="drawer-close-btn" onclick="toggleCollegeItemDrawer('unit-<?= $unitId ?>')">✕ إغلاق</button>
                                            </div>

                                            <div class="drawer-fields-grid">
                                                <label>
                                                    <span>اسم الإدارة / الوحدة <strong style="color:#ef4444;">*</strong></span>
                                                    <input type="text" name="name" value="<?= htmlspecialchars((string) ($unit['name'] ?? '')) ?>" required>
                                                </label>
                                                <label>
                                                    <span>اسم المسؤول / المشرف</span>
                                                    <input type="text" name="manager_name" value="<?= htmlspecialchars((string) ($unit['manager_name'] ?? '')) ?>">
                                                </label>
                                                <label>
                                                    <span>رابط صورة المسؤول (اختياري)</span>
                                                    <input type="text" name="manager_photo" value="<?= htmlspecialchars((string) ($unit['manager_photo'] ?? '')) ?>" dir="ltr" placeholder="https://...">
                                                </label>
                                                <label>
                                                    <span>أو رفع صورة المسؤول (JPG, PNG, WebP)</span>
                                                    <input type="file" name="manager_photo_upload" accept=".jpg,.jpeg,.png,.webp">
                                                </label>
                                                <label>
                                                    <span>المسمى الوظيفي</span>
                                                    <input type="text" name="role_title" value="<?= htmlspecialchars((string) ($unit['role_title'] ?: 'مسؤول الوحدة')) ?>">
                                                </label>
                                                <label>
                                                    <span>الأيقونة الرمزية (Emoji)</span>
                                                    <input type="text" name="icon" value="<?= htmlspecialchars((string) ($unit['icon'] ?: '🏢')) ?>">
                                                </label>
                                                <label>
                                                    <span>البريد الإلكتروني</span>
                                                    <input type="email" name="email" value="<?= htmlspecialchars((string) ($unit['email'] ?? '')) ?>" dir="ltr">
                                                </label>
                                                <label>
                                                    <span>رقم الهاتف / التحويلة</span>
                                                    <input type="text" name="phone" value="<?= htmlspecialchars((string) ($unit['phone'] ?? '')) ?>" dir="ltr">
                                                </label>
                                                <label>
                                                    <span>المقر والمكتب داخل الكلية</span>
                                                    <input type="text" name="location" value="<?= htmlspecialchars((string) ($unit['location'] ?? '')) ?>">
                                                </label>
                                                <label>
                                                    <span>ساعات العمل واستقبال المراجعين</span>
                                                    <input type="text" name="office_hours" value="<?= htmlspecialchars((string) ($unit['office_hours'] ?? '')) ?>">
                                                </label>
                                                <label class="drawer-span-full">
                                                    <span>المهام والاختصاصات</span>
                                                    <textarea name="description" rows="3"><?= htmlspecialchars((string) ($unit['description'] ?? '')) ?></textarea>
                                                </label>
                                                <label class="drawer-span-full">
                                                    <span>الرؤية والأهداف</span>
                                                    <textarea name="vision" rows="2"><?= htmlspecialchars((string) ($unit['vision'] ?? '')) ?></textarea>
                                                </label>
                                            </div>

                                            <div class="drawer-form-actions">
                                                <button type="submit" class="button button-primary">💾 حفظ تحديثات الوحدة</button>
                                                <button type="button" class="button button-secondary" onclick="toggleCollegeItemDrawer('unit-<?= $unitId ?>')">إلغاء</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- CREATE NEW UNIT FOR THIS COLLEGE ONLY -->
                <div id="college-admins-view-create" style="display: none;">
                    <form method="post" action="<?= $baseUrl ?>/admin/administration/create" enctype="multipart/form-data" class="create-college-form-wrapper">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                        <div class="form-section-block">
                            <h3 class="fsb-title">🏢 إنشاء وحدة أو إدارة جديدة داخل <?= htmlspecialchars($collegeName) ?></h3>
                            <p style="margin: 0 0 1rem; color: #475569; font-size: 0.9rem;">
                                تُربط هذه الوحدة تلقائياً بصفحة كليتكم وتظهر ضمن الهيكل الفرعي للكلية في دليل الإدارات.
                            </p>
                            <div class="drawer-fields-grid">
                                <label>
                                    <span>اسم الإدارة / الوحدة <strong style="color:#ef4444;">*</strong></span>
                                    <input type="text" name="name" placeholder="مثال: مكتب مسجل الكلية أو وحدة المعامل" required>
                                </label>
                                <label>
                                    <span>اسم المسؤول / المشرف</span>
                                    <input type="text" name="manager_name" placeholder="أ. الاسم الكامل">
                                </label>
                                <label>
                                    <span>رابط صورة المسؤول (اختياري)</span>
                                    <input type="text" name="manager_photo" dir="ltr" placeholder="https://...">
                                </label>
                                <label>
                                    <span>أو رفع صورة المسؤول (JPG, PNG, WebP)</span>
                                    <input type="file" name="manager_photo_upload" accept=".jpg,.jpeg,.png,.webp">
                                </label>
                                <label>
                                    <span>المسمى الوظيفي</span>
                                    <input type="text" name="role_title" value="مسؤول الوحدة">
                                </label>
                                <label>
                                    <span>الأيقونة الرمزية (Emoji)</span>
                                    <input type="text" name="icon" value="🏢">
                                </label>
                                <label>
                                    <span>البريد الإلكتروني</span>
                                    <input type="email" name="email" value="<?= htmlspecialchars((string) ($college['email'] ?? 'info@stu.edu.sd')) ?>" dir="ltr">
                                </label>
                                <label>
                                    <span>رقم الهاتف / التحويلة</span>
                                    <input type="text" name="phone" value="<?= htmlspecialchars((string) ($college['phone'] ?? '+249 183 712345')) ?>" dir="ltr">
                                </label>
                                <label>
                                    <span>الموقع داخل الكلية</span>
                                    <input type="text" name="location" value="مقر <?= htmlspecialchars($collegeName) ?>">
                                </label>
                                <label>
                                    <span>ساعات استقبال المراجعين</span>
                                    <input type="text" name="office_hours" value="الأحد - الخميس: 8:00 ص - 3:00 م">
                                </label>
                                <label class="drawer-span-full">
                                    <span>المهام والخدمات التي تقدمها للطلاب</span>
                                    <textarea name="description" rows="3" placeholder="نبذة عن خدمات الوحدة وإجراءات المراجعة..."></textarea>
                                </label>
                                <label class="drawer-span-full">
                                    <span>الرؤية والأهداف (اختياري)</span>
                                    <textarea name="vision" rows="2"></textarea>
                                </label>
                            </div>
                        </div>

                        <div class="drawer-form-actions">
                            <button type="submit" class="button button-primary">✨ اعتماد وإضافة الوحدة للكلية</button>
                            <button type="button" class="button button-secondary" onclick="switchCollegeAdminsTab('list')">إلغاء</button>
                        </div>
                    </form>
                </div>
            </section>

        <?php elseif ($activeTab === 'inquiries'): ?>
            <section class="admin-panel" id="inquiries">
                <div class="colleges-manager-header">
                    <div>
                        <span class="builder-block-type">Inquiries Inbox</span>
                        <h2>صندوق استفسارات ورسائل <?= htmlspecialchars($collegeName) ?> (<?= $counts['inquiries'] ?>)</h2>
                        <p>متابعة طلبات الطلاب وأولياء الأمور الواردة عبر نموذج التواصل الخاص بالكلية.</p>
                    </div>
                </div>

                <?php if (empty($inquiries)): ?>
                    <div style="padding: 2rem; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b; margin-top: 1.25rem;">
                        لا توجد رسائل أو استفسارات واردة حالياً.
                    </div>
                <?php else: ?>
                    <div class="colleges-cards-grid" style="margin-top: 1.25rem;">
                        <?php foreach ($inquiries as $inq): ?>
                            <?php
                            $inqId = (int) ($inq['id'] ?? 0);
                            $inqStatus = (string) ($inq['status'] ?? 'new');
                            ?>
                            <div class="college-manage-card">
                                <div class="cmc-top">
                                    <div class="cmc-identity">
                                        <span class="cmc-badge">
                                            <?= htmlspecialchars($statusLabels[$inqStatus] ?? $inqStatus) ?>
                                        </span>
                                        <div>
                                            <h3><?= htmlspecialchars((string) ($inq['subject'] ?: 'استفسار عام')) ?></h3>
                                            <span class="cmc-slug-tag">
                                                <?= htmlspecialchars((string) ($inq['sender_name'] ?? '')) ?>
                                                <?php if (!empty($inq['sender_email'])): ?>
                                                    &bull; <span dir="ltr"><?= htmlspecialchars((string) $inq['sender_email']) ?></span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <form method="post" action="<?= $baseUrl ?>/admin/inquiry/delete" onsubmit="return confirm('حذف هذا الاستفسار نهائياً؟');">
                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                        <input type="hidden" name="id" value="<?= $inqId ?>">
                                        <button type="submit" class="button button-danger cmc-btn-delete">🗑️ حذف</button>
                                    </form>
                                </div>

                                <p style="margin: 0.75rem 0; color: #1e293b; background: #f8fafc; padding: 0.85rem 1rem; border-radius: 10px; line-height: 1.7;">
                                    <?= nl2br(htmlspecialchars((string) ($inq['message'] ?? ''))) ?>
                                </p>

                                <form method="post" action="<?= $baseUrl ?>/admin/inquiry/update" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; margin-top: 0.75rem;">
                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                    <input type="hidden" name="id" value="<?= $inqId ?>">

                                    <label style="flex: 0 0 180px;">
                                        <span style="display:block;font-size:0.82rem;font-weight:700;margin-bottom:4px;">حالة الاستفسار</span>
                                        <select name="status">
                                            <option value="new" <?= $inqStatus === 'new' ? 'selected' : '' ?>>جديد</option>
                                            <option value="in_progress" <?= $inqStatus === 'in_progress' ? 'selected' : '' ?>>قيد المعالجة</option>
                                            <option value="resolved" <?= $inqStatus === 'resolved' ? 'selected' : '' ?>>تم الرد / مكتمل</option>
                                        </select>
                                    </label>
                                    <label style="flex: 1 1 260px;">
                                        <span style="display:block;font-size:0.82rem;font-weight:700;margin-bottom:4px;">ملاحظة الإدارة / خلاصة الرد</span>
                                        <input type="text" name="admin_note" value="<?= htmlspecialchars((string) ($inq['admin_note'] ?? '')) ?>" placeholder="ملاحظة داخلية أو ملخص الإجراء المتخذ...">
                                    </label>
                                    <button type="submit" class="button button-primary">حفظ الحالة</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($activeTab === 'stu-pass'): ?>
            <?php require __DIR__ . '/partials/stu-pass-manager.php'; ?>

        <?php elseif ($activeTab === 'profile'): ?>
            <section class="admin-panel" id="college-profile">
                <div class="builder-section-head">
                    <div>
                        <span class="builder-block-type">College Identity</span>
                        <h2>ملف وهوية <?= htmlspecialchars($collegeName) ?></h2>
                    </div>
                    <p>تحديث النبذة التعريفية، الشعار، صورة الغلاف، بيانات الموقع والولاية، ووسائل التواصل الرسمية للكلية.</p>
                </div>

                <form method="post" action="<?= $baseUrl ?>/admin/college/update" enctype="multipart/form-data" class="create-college-form-wrapper" style="margin-top: 1.25rem;">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                    <div class="drawer-fields-grid">
                        <label class="drawer-span-full">
                            <span>الشعار الوصفي للكلية (Headline)</span>
                            <input type="text" name="headline" value="<?= htmlspecialchars((string) ($college['headline'] ?? '')) ?>">
                        </label>
                        <label class="drawer-span-full">
                            <span>نبذة عن الكلية</span>
                            <textarea name="about" rows="4"><?= htmlspecialchars((string) ($college['about'] ?? '')) ?></textarea>
                        </label>
                        <label>
                            <span>الولاية</span>
                            <input type="text" name="state" list="sudan-states-list" value="<?= htmlspecialchars((string) ($college['state'] ?? 'ولاية الخرطوم')) ?>">
                        </label>
                        <label>
                            <span>المدينة</span>
                            <input type="text" name="city" value="<?= htmlspecialchars((string) ($college['city'] ?? 'الخرطوم')) ?>">
                        </label>
                        <label class="drawer-span-full">
                            <span>العنوان الكامل</span>
                            <input type="text" name="address" value="<?= htmlspecialchars((string) ($college['address'] ?? 'مقر الكلية')) ?>">
                        </label>
                        <label>
                            <span>البريد الإلكتروني</span>
                            <input type="email" name="email" value="<?= htmlspecialchars((string) ($college['email'] ?? 'info@stu.edu.sd')) ?>" dir="ltr">
                        </label>
                        <label>
                            <span>رقم الهاتف</span>
                            <input type="text" name="phone" value="<?= htmlspecialchars((string) ($college['phone'] ?? '+249 183 000000')) ?>" dir="ltr">
                        </label>

                        <label>
                            <span>رفع شعار الكلية (ملف)</span>
                            <input type="file" name="logo_image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <label>
                            <span>أو رابط شعار الكلية</span>
                            <input type="text" name="logo_image" value="<?= htmlspecialchars((string) ($college['logo_image'] ?? '')) ?>" dir="ltr">
                        </label>
                        <label>
                            <span>رفع صورة الغلاف (ملف)</span>
                            <input type="file" name="cover_image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <label>
                            <span>أو رابط صورة الغلاف</span>
                            <input type="text" name="cover_image" value="<?= htmlspecialchars((string) ($college['cover_image'] ?? '')) ?>" dir="ltr">
                        </label>
                        <label>
                            <span>رفع صورة المعرض (ملف)</span>
                            <input type="file" name="gallery_image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <label>
                            <span>أو رابط صورة المعرض</span>
                            <input type="text" name="gallery_image" value="<?= htmlspecialchars((string) ($college['gallery_image'] ?? '')) ?>" dir="ltr">
                        </label>
                    </div>

                    <div class="drawer-form-actions" style="margin-top: 1.5rem;">
                        <button type="submit" class="button button-primary">💾 حفظ بيانات وهوية الكلية</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </main>
</div>

<script>
function toggleCollegeItemDrawer(key) {
    const drawer = document.getElementById('drawer-' + key);
    if (!drawer) return;
    const isHidden = drawer.style.display === 'none' || drawer.style.display === '';
    document.querySelectorAll('.cmc-edit-drawer').forEach(d => {
        if (d !== drawer) d.style.display = 'none';
    });
    drawer.style.display = isHidden ? 'block' : 'none';
    if (isHidden) {
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function switchCollegeAdminsTab(tabKey) {
    const listBtn = document.getElementById('btn-college-admins-list');
    const createBtn = document.getElementById('btn-college-admins-create');
    const listView = document.getElementById('college-admins-view-list');
    const createView = document.getElementById('college-admins-view-create');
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

document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;
    const params = new URLSearchParams(window.location.search);
    if (!params.get('tab') && hash) {
        const hashToTab = {
            '#overview': 'overview',
            '#publish': 'publish',
            '#content-list': 'content',
            '#departments': 'departments',
            '#administrations': 'administrations',
            '#inquiries': 'inquiries',
            '#stu-pass-manager': 'stu-pass',
            '#college-profile': 'profile'
        };
        if (hashToTab[hash]) {
            window.location.replace('<?= $baseAdmin ?>?tab=' + encodeURIComponent(hashToTab[hash]) + hash);
        }
    }
});
</script>
</body>
</html>
