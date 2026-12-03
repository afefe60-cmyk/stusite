<?php
$typeLabels = [
    'news' => 'الأخبار',
    'event' => 'الفعاليات',
    'article' => 'المقالات',
];

$counts = [
    'news' => 0,
    'event' => 0,
    'article' => 0,
];

foreach ($items as $item) {
    if (isset($counts[$item['type']])) {
        $counts[$item['type']]++;
    }
}

$inquiries = $inquiries ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?= htmlspecialchars($college['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($config['base_url']) ?>/public/assets/css/app.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="<?= htmlspecialchars($config['base_url']) ?>/">
            <span class="admin-logo-mark">STU</span>
            <span>
                <strong>لوحة الكليات</strong>
                <small>College CMS</small>
            </span>
        </a>

        <div class="admin-user-card">
            <?php if (!empty($college['logo_image'])): ?>
                <img src="<?= htmlspecialchars($college['logo_image']) ?>" alt="" style="width: 44px; height: 44px; border-radius: 8px; object-fit: contain; margin-bottom: 8px; background: #fff; padding: 2px;">
            <?php endif; ?>
            <strong><?= htmlspecialchars($user['name']) ?></strong>
            <small><?= htmlspecialchars($college['name']) ?></small>
            <span style="font-size: 0.78rem; color: #38bdf8; display: block; margin-top: 4px;">📍 <?= htmlspecialchars($college['state'] ?? 'ولاية الخرطوم') ?></span>
        </div>

        <nav class="admin-menu">
            <a class="is-active" href="#overview">الرئيسية</a>
            <a href="#publish">إضافة محتوى</a>
            <a href="#departments">الأقسام الأكاديمية</a>
            <a href="#inquiries">استفسارات المراجعين (<?= count($inquiries) ?>)</a>
            <a href="#stu-pass-manager">بطاقات STU Pass (<?= count($stuPassStudents ?? []) ?>)</a>
            <a href="#college-profile">الهوية والإعدادات</a>
            <a href="#content-list">كل المنشورات</a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>">صفحة الكلية</a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>/contact">صفحة التواصل</a>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/">بوابة الجامعة</a>
        </nav>

        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/logout">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <button class="button button-secondary admin-logout" type="submit">تسجيل الخروج</button>
        </form>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="eyebrow">إدارة الكلية &bull; <?= htmlspecialchars($college['state'] ?? 'ولاية الخرطوم') ?></span>
                <h1><?= htmlspecialchars($college['name']) ?></h1>
            </div>
            <div style="display: flex; gap: 10px;">
                <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($college['slug']) ?>" target="_blank">معاينة الكلية &nearr;</a>
                <a class="button button-primary" href="#publish">إضافة جديد</a>
            </div>
        </header>

        <?php if (!empty($message)): ?>
            <div class="admin-notice success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <section class="admin-overview" id="overview">
            <article class="admin-stat-card">
                <span>إجمالي المحتوى</span>
                <strong><?= count($items) ?></strong>
                <small>منشورات هذه الكلية</small>
            </article>
            <article class="admin-stat-card">
                <span>الأقسام الأكاديمية</span>
                <strong><?= count($departments) ?></strong>
                <small>برامج دراسية</small>
            </article>
            <article class="admin-stat-card">
                <span>الاستفسارات الواردة</span>
                <strong><?= count($inquiries) ?></strong>
                <small>رسائل مباشرة</small>
            </article>
            <article class="admin-stat-card">
                <span>الموقع والولاية</span>
                <strong style="font-size: 1.1rem; line-height: 1.4; color: #0284c7;"><?= htmlspecialchars($college['city'] ?? 'الخرطوم') ?></strong>
                <small><?= htmlspecialchars($college['state'] ?? 'ولاية الخرطوم') ?></small>
            </article>
        </section>

        <section class="admin-columns">
            <div class="admin-column-wide">
                <section class="admin-panel" id="publish">
                    <div class="admin-panel-head">
                        <h2>نشر محتوى جديد</h2>
                        <span>خبر، فعالية، أو مقال</span>
                    </div>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/content/create" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="form-grid">
                            <label>نوع المحتوى
                                <select name="type">
                                    <option value="news">خبر</option>
                                    <option value="event">فعالية</option>
                                    <option value="article">مقال</option>
                                </select>
                            </label>
                            <label>عنوان المحتوى
                                <input type="text" name="title" placeholder="أدخل العنوان التحريري" required>
                            </label>
                        </div>
                        <label>الموجز
                            <textarea name="excerpt" rows="3" placeholder="اكتب نبذة مختصرة عن الموضوع" required></textarea>
                        </label>
                        <label>التفاصيل الكاملة (اختياري)
                            <textarea name="body" rows="5" placeholder="النص الكامل للخبر أو المقال أو تفاصيل الفعالية..."></textarea>
                        </label>
                        <div class="form-grid">
                            <label>رابط صورة المنشور (اختياري)
                                <input type="url" name="image" placeholder="https://...">
                            </label>
                            <label>أو رفع صورة مرفقة (PNG, JPG, WebP)
                                <input type="file" name="image_upload" accept=".jpg,.jpeg,.png,.webp">
                            </label>
                        </div>
                        <div class="form-actions">
                            <button class="button button-primary" type="submit">نشر فوري</button>
                        </div>
                    </form>
                </section>

                <section class="admin-panel" id="departments">
                    <div class="admin-panel-head">
                        <h2>الأقسام والبرامج الأكاديمية بالكلية</h2>
                        <span><?= count($departments) ?> تخصص دراسي</span>
                    </div>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/department/create" style="margin-bottom: 2rem; background: #f8fafc; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="form-grid" style="grid-template-columns: 2fr 1fr 1fr;">
                            <label>اسم القسم / البرنامج
                                <input type="text" name="name" placeholder="مثال: هندسة التحكم والآلات الدقيقة" required>
                            </label>
                            <label>الدرجة الممنوحة
                                <select name="degree">
                                    <option value="بكالوريوس الشرف">بكالوريوس الشرف</option>
                                    <option value="بكالوريوس" selected>بكالوريوس</option>
                                    <option value="دبلوم تقني">دبلوم تقني</option>
                                    <option value="ماجستير">ماجستير</option>
                                </select>
                            </label>
                            <label>مدة الدراسة
                                <input type="text" name="duration" value="4 سنوات" required>
                            </label>
                        </div>
                        <div style="margin-top: 1rem;">
                            <label>وصف مختصر للقسم ومجالاته
                                <input type="text" name="description" placeholder="نبذة موجزة عن طبيعة التخصص وأهدافه" required>
                            </label>
                        </div>
                        <div class="form-actions" style="margin-top: 1rem;">
                            <button class="button button-primary" type="submit">إضافة القسم</button>
                        </div>
                    </form>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>القسم / التخصص</th>
                                    <th>الدرجة</th>
                                    <th>المدة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($departments)): ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: #64748b; padding: 1.5rem;">لا توجد أقسام مضافة بعد.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($departments as $dept): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($dept['name']) ?></strong>
                                                <p><?= htmlspecialchars($dept['description']) ?></p>
                                            </td>
                                            <td><span class="status-badge"><?= htmlspecialchars($dept['degree']) ?></span></td>
                                            <td><?= htmlspecialchars($dept['duration']) ?></td>
                                            <td>
                                                <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: flex-start;">
                                                    <details style="width: 100%; max-width: 340px;">
                                                        <summary class="button button-secondary" style="cursor: pointer; list-style: none; display: inline-block; padding: 6px 12px; font-size: 0.82rem;">تعديل</summary>
                                                        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/department/update" style="margin-top: 8px; padding: 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; display: grid; gap: 8px;">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $dept['id']) ?>">
                                                            <input type="text" name="name" value="<?= htmlspecialchars($dept['name']) ?>" required placeholder="اسم القسم">
                                                            <select name="degree">
                                                                <?php foreach (['بكالوريوس الشرف', 'بكالوريوس', 'دبلوم تقني', 'ماجستير'] as $deg): ?>
                                                                    <option value="<?= htmlspecialchars($deg) ?>" <?= ($dept['degree'] ?? '') === $deg ? 'selected' : '' ?>><?= htmlspecialchars($deg) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <input type="text" name="duration" value="<?= htmlspecialchars($dept['duration']) ?>" required placeholder="مدة الدراسة">
                                                            <textarea name="description" rows="2" required><?= htmlspecialchars($dept['description']) ?></textarea>
                                                            <button class="button button-primary" type="submit" style="padding: 6px 12px; font-size: 0.82rem;">حفظ التعديل</button>
                                                        </form>
                                                    </details>
                                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/department/delete" onsubmit="return confirm('تأكيد حذف هذا القسم؟');">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $dept['id']) ?>">
                                                        <button class="button button-secondary button-danger" type="submit">حذف</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Inquiries Section -->
                <section class="admin-panel" id="inquiries">
                    <div class="admin-panel-head">
                        <h2>رسائل واستفسارات المراجعين</h2>
                        <span><?= count($inquiries) ?> رسالة واردة</span>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>المرسل</th>
                                    <th>الموضوع والرسالة</th>
                                    <th>الحالة والمتابعة</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($inquiries)): ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: #64748b; padding: 2rem;">لا توجد استفسارات واردة بعد. الرسائل المرسلة من صفحة "اتصل بنا" ستظهر هنا.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php
                                    $inqStatuses = [
                                        'new' => 'جديد',
                                        'in_progress' => 'قيد المراجعة',
                                        'resolved' => 'تمت المعالجة',
                                    ];
                                    ?>
                                    <?php foreach ($inquiries as $inq): ?>
                                        <?php $currStatus = (string) ($inq['status'] ?? 'new'); ?>
                                        <tr>
                                            <td style="min-width: 150px;">
                                                <strong><?= htmlspecialchars($inq['name']) ?></strong>
                                                <small style="display: block; color: #0284c7;" dir="ltr"><a href="mailto:<?= htmlspecialchars($inq['email']) ?>"><?= htmlspecialchars($inq['email']) ?></a></small>
                                            </td>
                                            <td>
                                                <strong style="color: #0f172a;"><?= htmlspecialchars($inq['subject']) ?></strong>
                                                <p style="margin-top: 4px; color: #475569; font-size: 0.9rem;"><?= nl2br(htmlspecialchars($inq['message'])) ?></p>
                                            </td>
                                            <td style="min-width: 220px;">
                                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/inquiry/update" style="display: grid; gap: 6px; margin-bottom: 6px;">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $inq['id'] ?>">
                                                    <select name="status" style="font-size: 0.82rem; padding: 4px 8px;">
                                                        <?php foreach ($inqStatuses as $stKey => $stLabel): ?>
                                                            <option value="<?= $stKey ?>" <?= $currStatus === $stKey ? 'selected' : '' ?>><?= $stLabel ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <input type="text" name="admin_note" value="<?= htmlspecialchars((string) ($inq['admin_note'] ?? '')) ?>" placeholder="ملاحظة المتابعة..." style="font-size: 0.82rem; padding: 4px 8px;">
                                                    <button class="button button-primary" type="submit" style="padding: 4px 10px; font-size: 0.8rem;">تحديث</button>
                                                </form>
                                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/inquiry/delete" onsubmit="return confirm('حذف هذا الاستفسار؟');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $inq['id'] ?>">
                                                    <button class="button button-secondary button-danger" type="submit" style="padding: 4px 10px; font-size: 0.8rem; width: 100%;">حذف</button>
                                                </form>
                                            </td>
                                            <td style="white-space: nowrap; font-size: 0.85rem; color: #64748b;">
                                                <?= htmlspecialchars($inq['created_at']) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="admin-panel" id="content-list">
                    <div class="admin-panel-head">
                        <h2>كل المنشورات</h2>
                        <span><?= count($items) ?> عنصر</span>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>العنوان</th>
                                    <th>النوع</th>
                                    <th>التاريخ</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <strong>
                                                <a href="<?= htmlspecialchars($config['base_url']) ?>/content/<?= urlencode((string) $item['id']) ?>" target="_blank" style="color: inherit; text-decoration: none;">
                                                    <?= htmlspecialchars($item['title']) ?>
                                                </a>
                                            </strong>
                                            <p><?= htmlspecialchars($item['excerpt']) ?></p>
                                        </td>
                                        <td><span class="status-badge"><?= htmlspecialchars($typeLabels[$item['type']] ?? $item['type']) ?></span></td>
                                        <td><?= htmlspecialchars($item['created_at']) ?></td>
                                        <td>
                                            <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: flex-start;">
                                                <details style="width: 100%; max-width: 360px;">
                                                    <summary class="button button-secondary" style="cursor: pointer; list-style: none; display: inline-block; padding: 6px 12px; font-size: 0.82rem;">تعديل</summary>
                                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/content/update" enctype="multipart/form-data" style="margin-top: 8px; padding: 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; display: grid; gap: 8px;">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">
                                                        <select name="type">
                                                            <?php foreach ($typeLabels as $tKey => $tLabel): ?>
                                                                <option value="<?= $tKey ?>" <?= ($item['type'] ?? '') === $tKey ? 'selected' : '' ?>><?= $tLabel ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" required placeholder="العنوان">
                                                        <textarea name="excerpt" rows="2" required placeholder="الموجز"><?= htmlspecialchars($item['excerpt']) ?></textarea>
                                                        <textarea name="body" rows="3" placeholder="التفاصيل الكاملة..."><?= htmlspecialchars((string) ($item['body'] ?? '')) ?></textarea>
                                                        <input type="url" name="image" value="<?= htmlspecialchars((string) ($item['image'] ?? '')) ?>" placeholder="رابط الصورة (اختياري)">
                                                        <input type="file" name="image_upload" accept=".jpg,.jpeg,.png,.webp">
                                                        <button class="button button-primary" type="submit" style="padding: 6px 12px; font-size: 0.82rem;">حفظ التعديل</button>
                                                    </form>
                                                </details>
                                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/content/delete" onsubmit="return confirm('تأكيد حذف هذا المنشور؟');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">
                                                    <button class="button button-secondary button-danger" type="submit">حذف</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <?php require __DIR__ . '/partials/stu-pass-manager.php'; ?>
            </div>

            <div class="admin-column-side">
                <section class="admin-panel" id="college-profile">
                    <div class="admin-panel-head">
                        <h2>هوية وإعدادات الكلية</h2>
                        <span>اللوقو، الموقع، والاتصال</span>
                    </div>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/college/update" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                        <div style="background: #f1f5f9; padding: 12px; border-radius: 8px; margin-bottom: 14px;">
                            <strong style="display: block; font-size: 0.9rem; margin-bottom: 6px;">شعار الكلية المستقل (Logo)</strong>
                            <?php if (!empty($college['logo_image'])): ?>
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                    <img src="<?= htmlspecialchars($college['logo_image']) ?>" alt="College Logo" style="width: 50px; height: 50px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; object-fit: contain;">
                                    <small style="color: #64748b;">الشعار المعتمد حالياً للكلية</small>
                                </div>
                            <?php endif; ?>
                            <label>رفع ملف شعار جديد (PNG, JPG, WebP)
                                <input type="file" name="logo_image_upload" accept=".jpg,.jpeg,.png,.webp">
                            </label>
                            <label style="margin-top: 8px;">أو رابط الشعار المباشر
                                <input type="text" name="logo_image" value="<?= htmlspecialchars($college['logo_image'] ?? '') ?>" placeholder="https://... أو /public/uploads/...">
                            </label>
                        </div>

                        <div style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 14px; border: 1px solid #e2e8f0;">
                            <strong style="display: block; font-size: 0.9rem; margin-bottom: 6px;">الموقع الجغرافي بالولايات السودانية</strong>
                            <label>الولاية
                                <input type="text" name="state" value="<?= htmlspecialchars($college['state'] ?? 'ولاية الخرطوم') ?>" required placeholder="مثال: ولاية البحر الأحمر، ولاية الجزيرة...">
                            </label>
                            <label style="margin-top: 8px;">المدينة
                                <input type="text" name="city" value="<?= htmlspecialchars($college['city'] ?? 'الخرطوم') ?>" required placeholder="مثال: بورتسودان، ود مدني...">
                            </label>
                            <label style="margin-top: 8px;">العنوان التفصيلي
                                <input type="text" name="address" value="<?= htmlspecialchars($college['address'] ?? '') ?>" placeholder="مثال: شارع الجامعة، مجمع الكليات">
                            </label>
                        </div>

                        <div style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 14px; border: 1px solid #e2e8f0;">
                            <strong style="display: block; font-size: 0.9rem; margin-bottom: 6px;">قنوات التواصل الرسمية للكلية</strong>
                            <label>البريد الإلكتروني للكلية
                                <input type="email" name="email" value="<?= htmlspecialchars($college['email'] ?? 'info@stu.edu.sd') ?>" required dir="ltr">
                            </label>
                            <label style="margin-top: 8px;">هاتف الكلية المباشر
                                <input type="text" name="phone" value="<?= htmlspecialchars($college['phone'] ?? '+249 183 000000') ?>" required dir="ltr">
                            </label>
                        </div>

                        <label>العنوان التعريفي
                            <input type="text" name="headline" value="<?= htmlspecialchars($college['headline']) ?>" required>
                        </label>
                        <label>نبذة الكلية
                            <textarea name="about" rows="5" required><?= htmlspecialchars($college['about']) ?></textarea>
                        </label>

                        <label>رابط صورة الغلاف
                            <input type="url" name="cover_image" value="<?= htmlspecialchars($college['cover_image']) ?>">
                        </label>
                        <label>رفع صورة غلاف
                            <input type="file" name="cover_image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <label>رابط الصورة الداخلية
                            <input type="url" name="gallery_image" value="<?= htmlspecialchars($college['gallery_image']) ?>">
                        </label>
                        <label>رفع صورة داخلية
                            <input type="file" name="gallery_image_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <div class="form-actions">
                            <button class="button button-primary" type="submit">حفظ التغييرات</button>
                        </div>
                    </form>
                </section>

                <section class="admin-panel">
                    <div class="admin-panel-head">
                        <h2>معاينة سريعة</h2>
                        <span>واجهة الكلية الحالية</span>
                    </div>
                    <div class="admin-preview-card">
                        <img src="<?= htmlspecialchars($college['cover_image']) ?>" alt="<?= htmlspecialchars($college['name']) ?>">
                        <div style="padding: 12px;">
                            <strong><?= htmlspecialchars($college['name']) ?></strong>
                            <span style="display: block; color: #0284c7; font-size: 0.85rem; margin-top: 4px;">📍 <?= htmlspecialchars($college['state'] ?? '') ?> - <?= htmlspecialchars($college['city'] ?? '') ?></span>
                            <p style="margin-top: 6px; font-size: 0.88rem; color: #64748b;"><?= htmlspecialchars($college['headline']) ?></p>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>
</div>
</body>
</html>
