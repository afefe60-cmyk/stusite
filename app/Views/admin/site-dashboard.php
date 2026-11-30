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

        <!-- General Settings Form (Branding, Slider, Tabs, Navigation) -->
        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/settings/update" class="builder-editor-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="builder-layout">
                <div class="builder-canvas">
                    <!-- Branding Section -->
                    <section class="builder-section admin-panel" id="branding">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Global Identity</span>
                                <h2>الهوية العامة للموقع</h2>
                            </div>
                            <p>المعلومات الرسمية والأساسية التي تظهر في رأس الصفحة (Header) وتذييلها (Footer).</p>
                        </div>

                        <div class="builder-field-grid">
                            <label>
                                <span>اسم الجامعة بالعربية</span>
                                <input type="text" name="university_name_ar" value="<?= htmlspecialchars($siteSettings['university_name_ar'] ?? '') ?>" required>
                            </label>
                            <label>
                                <span>اسم الجامعة بالإنجليزية</span>
                                <input type="text" name="university_name_en" value="<?= htmlspecialchars($siteSettings['university_name_en'] ?? '') ?>" required>
                            </label>
                        </div>

                        <label>
                            <span>عنوان واجهة الهيرو الرئيسية</span>
                            <input type="text" name="hero_title" value="<?= htmlspecialchars($hero['title'] ?? '') ?>" required>
                        </label>

                        <label>
                            <span>الوصف والرسالة في واجهة الهيرو</span>
                            <textarea name="hero_subtitle" rows="3" required><?= htmlspecialchars($hero['subtitle'] ?? '') ?></textarea>
                        </label>

                        <div class="builder-field-grid">
                            <label>
                                <span>النبذة المؤسسية في الفوتر</span>
                                <textarea name="footer_about" rows="3" required><?= htmlspecialchars($siteSettings['footer_about'] ?? '') ?></textarea>
                            </label>
                            <label>
                                <span>بيانات المقر الرئيسي والاتصال في الفوتر</span>
                                <textarea name="footer_next_step" rows="3" required><?= htmlspecialchars($siteSettings['footer_next_step'] ?? '') ?></textarea>
                            </label>
                        </div>
                    </section>

                    <!-- Hero Slider Section -->
                    <section class="builder-section admin-panel" id="hero">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Hero Slides</span>
                                <h2>محرر شرائح الواجهة الرئيسية</h2>
                            </div>
                            <p>تخصيص صور وعناوين الشرائح التفاعلية المعروضة في الصفحة الرئيسية.</p>
                        </div>

                        <div class="builder-slide-stack">
                            <?php foreach ($slides as $index => $slide): ?>
                                <article class="builder-slide-card">
                                    <div class="builder-slide-label">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="slide-num-badge"><?= $index + 1 ?></span>
                                            <strong>الشريحة <?= $index + 1 ?></strong>
                                        </div>
                                        <span>Slide <?= $index + 1 ?></span>
                                    </div>
                                    <label>
                                        <span>رابط الصورة</span>
                                        <input type="url" name="slide_<?= $index + 1 ?>_image" value="<?= htmlspecialchars($slide['image']) ?>" required placeholder="https://... أو /StuSite/public/assets/images/...">
                                    </label>
                                    <label>
                                        <span>عنوان الشريحة</span>
                                        <input type="text" name="slide_<?= $index + 1 ?>_title" value="<?= htmlspecialchars($slide['title']) ?>" required>
                                    </label>
                                    <label>
                                        <span>وصف الشريحة</span>
                                        <textarea name="slide_<?= $index + 1 ?>_caption" rows="2" required><?= htmlspecialchars($slide['caption']) ?></textarea>
                                    </label>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- About Tabs Section -->
                    <section class="builder-section admin-panel" id="about-tabs">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Institutional Overview</span>
                                <h2>تبويبات عن الجامعة (الرؤية، الرسالة، الأهداف)</h2>
                            </div>
                            <p>تحرير النصوص التأسيسية التي تعرض ضمن قسم "عن الجامعة" في الصفحة الرئيسية.</p>
                        </div>

                        <div class="builder-tab-stack">
                            <label class="builder-text-card">
                                <span class="tab-card-header">👁️ الرؤية (Vision)</span>
                                <textarea name="vision_content" rows="4" required><?= htmlspecialchars($aboutTabs[0]['content'] ?? '') ?></textarea>
                            </label>
                            <label class="builder-text-card">
                                <span class="tab-card-header">🎯 الرسالة (Mission)</span>
                                <textarea name="mission_content" rows="4" required><?= htmlspecialchars($aboutTabs[1]['content'] ?? '') ?></textarea>
                            </label>
                            <label class="builder-text-card">
                                <span class="tab-card-header">🏁 الأهداف (Goals)</span>
                                <textarea name="goals_content" rows="4" required><?= htmlspecialchars($aboutTabs[2]['content'] ?? '') ?></textarea>
                            </label>
                        </div>
                    </section>

                    <!-- Navigation Links Section -->
                    <section class="builder-section admin-panel" id="navigation">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Header Navigator</span>
                                <h2>تحرير روابط القائمة العلوية الرئيسية</h2>
                            </div>
                            <p>تخصيص الروابط الأساسية الظاهرة في شريط التنقل العلوي للزوار.</p>
                        </div>

                        <div class="builder-nav-grid-modern">
                            <?php for ($index = 0; $index < 6; $index++): ?>
                                <div class="builder-nav-card">
                                    <div class="nav-card-badge">الرابط <?= $index + 1 ?></div>
                                    <label>
                                        <span>النص الظاهر</span>
                                        <input type="text" name="nav_<?= $index + 1 ?>_label" value="<?= htmlspecialchars($navLinks[$index]['label'] ?? '') ?>" placeholder="مثال: الأخبار">
                                    </label>
                                    <label>
                                        <span>مسار الرابط (URL)</span>
                                        <input type="text" name="nav_<?= $index + 1 ?>_url" value="<?= htmlspecialchars($navLinks[$index]['url'] ?? '') ?>" placeholder="/StuSite/news">
                                    </label>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </section>
                </div>

                <!-- Sticky Actions & Summary Sidebar -->
                <aside class="builder-inspector">
                    <section class="admin-panel builder-side-card">
                        <div class="builder-section-head compact">
                            <div>
                                <span class="builder-block-type">Save & Apply</span>
                                <h2>حفظ التغييرات</h2>
                            </div>
                        </div>
                        <p style="font-size: 0.9rem; color: #64748b; line-height: 1.6;">عند الضغط على حفظ، سيتم تطبيق جميع التعديلات أعلاه فوراً على الواجهة العامة للموقع.</p>
                        <div class="form-actions" style="margin-top: 14px;">
                            <button class="button button-primary" type="submit" style="width: 100%; justify-content: center; padding: 12px; font-size: 1rem;">
                                💾 حفظ إعدادات الموقع
                            </button>
                        </div>
                    </section>

                    <section class="admin-panel builder-side-card">
                        <div class="builder-section-head compact">
                            <div>
                                <span class="builder-block-type">Architecture</span>
                                <h2>توزيع الصلاحيات</h2>
                            </div>
                        </div>
                        <div class="admin-preview-card" style="font-size: 0.88rem; line-height: 1.6;">
                            <strong style="color: #0284c7; display: block; margin-bottom: 4px;">👑 الإدارة المركزية (هذه اللوحة):</strong>
                            <p style="margin-bottom: 12px; color: #475569;">تدير الهوية العامة، السلايدر، الروابط، إنشاء وتعديل وحذف الكليات، وإدارة كلمات مرور المشرفين.</p>
                            
                            <strong style="color: #10b981; display: block; margin-bottom: 4px;">🎓 إدارة الكلية (محرر الكلية):</strong>
                            <p style="margin: 0; color: #475569;">يدير الأقسام الأكاديمية والمنشورات والفعاليات واستفسارات المراجعين الخاصة بكليته حصراً.</p>
                        </div>
                    </section>
                </aside>
            </div>
        </form>

        <!-- ============================================================== -->
        <!-- UPGRADED & RESTRUCTURED: COLLEGES MANAGEMENT SECTION           -->
        <!-- ============================================================== -->
        <section class="colleges-management-master-panel admin-panel" id="colleges-manager">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Colleges & Faculties Engine</span>
                    <h2>إدارة كليات الجامعة</h2>
                    <p>استعراض وتعديل بيانات الكليات المسجلة بالكامل، أو إضافة كلية جديدة للنظام وتعيين حساب محرر مرتبط بها.</p>
                </div>
                
                <!-- Modern Tab Switcher -->
                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-list" onclick="switchCollegesTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v4M12 14v4M16 14v4"/>
                        </svg>
                        <span>الكليات المسجلة</span>
                        <span class="cm-tab-counter"><?= count($colleges) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-create" onclick="switchCollegesTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة كلية جديدة</span>
                    </button>
                </div>
            </div>

            <!-- SUB-TAB 1: REGISTERED COLLEGES LIST -->
            <div id="colleges-view-list" class="colleges-tab-view is-active">
                <div class="colleges-view-toolbar">
                    <span class="cvt-hint">تتوزع كليات الجامعة عبر ولايات السودان، ويمكنك استعراض أو تعديل بيانات أي كلية أو إدارتها مباشرة أدناه:</span>
                </div>

                <div class="colleges-spacious-grid">
                    <?php foreach ($colleges as $col): ?>
                        <div class="college-master-card" id="college-card-<?= htmlspecialchars($col['slug']) ?>">
                            <div class="cmc-head">
                                <div class="cmc-brand-area">
                                    <div class="cmc-logo-box">
                                        <?php if (!empty($col['logo_image'])): ?>
                                            <img src="<?= htmlspecialchars($col['logo_image']) ?>" alt="<?= htmlspecialchars($col['name']) ?>">
                                        <?php else: ?>
                                            <span class="cmc-logo-fallback"><?= mb_substr($col['name'], 0, 1, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="cmc-meta">
                                        <h3><?= htmlspecialchars($col['name']) ?></h3>
                                        <div class="cmc-pills">
                                            <span class="cmc-pill-state">
                                                📍 <?= htmlspecialchars($col['state'] ?? 'ولاية الخرطوم') ?> &bull; <?= htmlspecialchars($col['city'] ?? 'الخرطوم') ?>
                                            </span>
                                            <span class="cmc-pill-slug">
                                                المعرف: <code><?= htmlspecialchars($col['slug']) ?></code>
                                            </span>
                                            <?php if (!empty($col['dean'])): ?>
                                                <span class="cmc-pill-dean">
                                                    العميد: <?= htmlspecialchars($col['dean']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="cmc-actions">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($col['slug']) ?>" target="_blank" class="button button-secondary cmc-btn-preview" title="معاينة صفحة الكلية في نافذة جديدة">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                            <polyline points="15 3 21 3 21 9"></polyline>
                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                        </svg>
                                        <span>معاينة</span>
                                    </a>

                                    <button type="button" class="button button-secondary cmc-btn-edit" onclick="toggleCollegeEditor('<?= htmlspecialchars($col['slug']) ?>')" title="فتح نموذج تعديل بيانات الكلية">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        <span>تعديل البيانات</span>
                                    </button>

                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/colleges/delete" style="display: inline; margin: 0;" onsubmit="return confirm('⚠️ تنبيه هام: هل أنت متأكد تماماً من رغبتك في حذف (<?= htmlspecialchars(addslashes($col['name'])) ?>)؟\nسيتم حذف كافة أقسامها، فعالياتها، منشوراتها، وحساب محررها نهائياً.');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="college_slug" value="<?= htmlspecialchars($col['slug']) ?>">
                                        <button type="submit" class="button button-secondary button-danger cmc-btn-delete" title="حذف الكلية نهائياً">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                            <span>حذف</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cmc-contact-row">
                                <span class="cmc-contact-item">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                    <strong dir="ltr"><?= htmlspecialchars($col['email'] ?? 'info@stu.edu.sd') ?></strong>
                                </span>
                                <span class="cmc-contact-item">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                    <strong dir="ltr"><?= htmlspecialchars($col['phone'] ?? '+249 183 000000') ?></strong>
                                </span>
                                <span class="cmc-contact-item">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                                    <span><?= htmlspecialchars($col['headline'] ?? 'كلية رائدة') ?></span>
                                </span>
                            </div>

                            <!-- Expandable Form Container (Wide & Organized) -->
                            <div class="cmc-edit-drawer" id="edit-drawer-<?= htmlspecialchars($col['slug']) ?>" style="display: none;">
                                <div class="drawer-divider"></div>
                                <h4 class="drawer-title">✏️ تعديل كامل بيانات الكلية (<?= htmlspecialchars($col['name']) ?>)</h4>
                                
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/colleges/update" class="college-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="college_slug" value="<?= htmlspecialchars($col['slug']) ?>">

                                    <div class="drawer-sections-grid">
                                        <!-- Section A: Basic & Academic -->
                                        <div class="drawer-group-box">
                                            <div class="dgb-head">📋 البيانات الأساسية والأكاديمية</div>
                                            <div class="builder-field-grid">
                                                <label>
                                                    <span>اسم الكلية</span>
                                                    <input type="text" name="name" value="<?= htmlspecialchars($col['name']) ?>" required>
                                                </label>
                                                <label>
                                                    <span>اسم العميد</span>
                                                    <input type="text" name="dean" value="<?= htmlspecialchars($col['dean'] ?? '') ?>" placeholder="مثال: د. أحمد محمد">
                                                </label>
                                            </div>
                                            <label>
                                                <span>العنوان التعريفي للكلية (Headline)</span>
                                                <input type="text" name="headline" value="<?= htmlspecialchars($col['headline']) ?>" required>
                                            </label>
                                            <label>
                                                <span>نبذة عن الكلية</span>
                                                <textarea name="about" rows="3" required><?= htmlspecialchars($col['about']) ?></textarea>
                                            </label>
                                        </div>

                                        <!-- Section B: Location & Contacts -->
                                        <div class="drawer-group-box">
                                            <div class="dgb-head">📍 الموقع والاتصال في السودان</div>
                                            <div class="builder-field-grid">
                                                <label>
                                                    <span>الولاية في السودان</span>
                                                    <input type="text" name="state" list="sudan-states-list" value="<?= htmlspecialchars($col['state'] ?? 'ولاية الخرطوم') ?>" required placeholder="اختر أو اكتب الولاية...">
                                                </label>
                                                <label>
                                                    <span>المدينة / المنطقة</span>
                                                    <input type="text" name="city" value="<?= htmlspecialchars($col['city'] ?? 'الخرطوم') ?>" required>
                                                </label>
                                            </div>
                                            <div class="builder-field-grid">
                                                <label>
                                                    <span>البريد الإلكتروني للكلية</span>
                                                    <input type="email" name="email" value="<?= htmlspecialchars($col['email'] ?? 'info@stu.edu.sd') ?>" required dir="ltr">
                                                </label>
                                                <label>
                                                    <span>هاتف الكلية المباشر</span>
                                                    <input type="text" name="phone" value="<?= htmlspecialchars($col['phone'] ?? '+249 183 000000') ?>" required dir="ltr">
                                                </label>
                                            </div>
                                            <label>
                                                <span>العنوان التفصيلي للمقر</span>
                                                <input type="text" name="address" value="<?= htmlspecialchars($col['address'] ?? '') ?>" placeholder="مثال: الخرطوم - الجريف شرق">
                                            </label>
                                        </div>

                                        <!-- Section C: Visual Identity & Media -->
                                        <div class="drawer-group-box">
                                            <div class="dgb-head">🖼️ الهوية البصرية والوسائط</div>
                                            <label>
                                                <span>رابط شعار الكلية المستقل (Logo)</span>
                                                <input type="text" name="logo_image" value="<?= htmlspecialchars($col['logo_image'] ?? '') ?>" placeholder="https://... أو data:image/svg+xml...">
                                            </label>
                                            <div class="builder-field-grid">
                                                <label>
                                                    <span>صورة الغلاف (Cover)</span>
                                                    <input type="url" name="cover_image" value="<?= htmlspecialchars($col['cover_image']) ?>" required>
                                                </label>
                                                <label>
                                                    <span>الصورة الداخلية (Gallery)</span>
                                                    <input type="url" name="gallery_image" value="<?= htmlspecialchars($col['gallery_image']) ?>" required>
                                                </label>
                                            </div>
                                            <input type="hidden" name="subdomain" value="<?= htmlspecialchars($col['subdomain'] ?? '') ?>">
                                        </div>
                                    </div>

                                    <div class="drawer-actions-bar">
                                        <button type="submit" class="button button-primary" style="padding: 10px 24px;">
                                            💾 حفظ وتحديث بيانات الكلية
                                        </button>
                                        <button type="button" class="button button-secondary" onclick="toggleCollegeEditor('<?= htmlspecialchars($col['slug']) ?>')">
                                            إلغاء الإغلاق
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SUB-TAB 2: ADD NEW COLLEGE FORM (EXPANSIVE & GROUPED) -->
            <div id="colleges-view-create" class="colleges-tab-view" style="display: none;">
                <div class="create-college-container">
                    <div class="ccc-intro">
                        <h3>➕ إضافة واعتماد كلية جديدة</h3>
                        <p>عند إنشاء كلية جديدة، سيتم إنشاء مساحتها وبوابتها المستقلة تلقائياً، وتعيين حساب محرر مخصص لها ليتمكن من إدارة أقسامها ومقالاتها.</p>
                    </div>

                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/colleges/create" class="create-college-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                        <div class="create-sections-stack">
                            <!-- Group 1: Basic Information -->
                            <div class="create-group-card">
                                <div class="cgc-header">
                                    <div class="cgc-badge">1</div>
                                    <div>
                                        <h4>المعلومات الأساسية والأكاديمية للكلية</h4>
                                        <small>الاسم والمعرف والرؤية التعريفية للكلية</small>
                                    </div>
                                </div>
                                <div class="cgc-body">
                                    <div class="builder-field-grid">
                                        <label>
                                            <span>اسم الكلية <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_name" placeholder="مثال: كلية العلوم التطبيقية" required>
                                        </label>
                                        <label>
                                            <span>المعرف في الرابط (slug) <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_slug" placeholder="applied-sciences (بالإنجليزية وبدون مسافات)" required dir="ltr">
                                        </label>
                                    </div>

                                    <div class="builder-field-grid">
                                        <label>
                                            <span>العنوان التعريفي (Headline) <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_headline" placeholder="مثال: صرح رائد في التعليم التقني والتطبيقي" required>
                                        </label>
                                        <label>
                                            <span>اسم عميد الكلية</span>
                                            <input type="text" name="college_dean" placeholder="مثال: د. إبراهيم أحمد">
                                        </label>
                                    </div>

                                    <label>
                                        <span>نبذة تعريفية شاملة عن الكلية <strong style="color: #ef4444;">*</strong></span>
                                        <textarea name="college_about" rows="3" placeholder="اكتب نبذة عن تاريخ الكلية وأهدافها ورسالتها الأكاديمية..." required></textarea>
                                    </label>
                                </div>
                            </div>

                            <!-- Group 2: Geographic Location & Contact -->
                            <div class="create-group-card">
                                <div class="cgc-header">
                                    <div class="cgc-badge">2</div>
                                    <div>
                                        <h4>الموقع الجغرافي وبيانات الاتصال في السودان</h4>
                                        <small>تحديد الولاية والمدينة وقنوات التواصل المباشرة</small>
                                    </div>
                                </div>
                                <div class="cgc-body">
                                    <div class="builder-field-grid">
                                        <label>
                                            <span>الولاية في السودان <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_state" list="sudan-states-list" value="ولاية الخرطوم" placeholder="اختر أو اكتب اسم الولاية..." required>
                                        </label>
                                        <label>
                                            <span>المدينة / المنطقة <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_city" value="الخرطوم" placeholder="مثال: أم درمان، بحري، بورتسودان..." required>
                                        </label>
                                    </div>

                                    <div class="builder-field-grid">
                                        <label>
                                            <span>البريد الإلكتروني الرسمي للكلية <strong style="color: #ef4444;">*</strong></span>
                                            <input type="email" name="college_email" value="info@stu.edu.sd" placeholder="example@stu.edu.sd" required dir="ltr">
                                        </label>
                                        <label>
                                            <span>رقم الهاتف المباشر <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_phone" value="+249 183 000000" placeholder="+249 183 ..." required dir="ltr">
                                        </label>
                                    </div>

                                    <label>
                                        <span>العنوان التفصيلي للمقر</span>
                                        <input type="text" name="college_address" placeholder="مثال: الخرطوم - الملازمين">
                                    </label>
                                </div>
                            </div>

                            <!-- Group 3: Visual Identity & Media -->
                            <div class="create-group-card">
                                <div class="cgc-header">
                                    <div class="cgc-badge">3</div>
                                    <div>
                                        <h4>الهوية البصرية وشعار الكلية والوسائط</h4>
                                        <small>تخصيص الشعار المستقل وصور الغلاف والمعرض</small>
                                    </div>
                                </div>
                                <div class="cgc-body">
                                    <label>
                                        <span>رابط شعار الكلية المستقل (Logo)</span>
                                        <input type="text" name="college_logo_image" placeholder="رابط مباشر لصورة الشعار https://... أو مسار داخلي">
                                    </label>

                                    <div class="builder-field-grid">
                                        <label>
                                            <span>رابط صورة الغلاف الرئيسية (Cover) <strong style="color: #ef4444;">*</strong></span>
                                            <input type="url" name="college_cover_image" value="/StuSite/public/assets/images/slide1.jpg" required>
                                        </label>
                                        <label>
                                            <span>رابط الصورة الداخلية (Gallery) <strong style="color: #ef4444;">*</strong></span>
                                            <input type="url" name="college_gallery_image" value="/StuSite/public/assets/images/slide2.jpg" required>
                                        </label>
                                    </div>

                                    <label>
                                        <span>الدومين الفرعي مستقبلاً (Subdomain)</span>
                                        <input type="text" name="college_subdomain" placeholder="مثال: applied">
                                    </label>
                                </div>
                            </div>

                            <!-- Group 4: College Editor Account -->
                            <div class="create-group-card cgc-account-highlight">
                                <div class="cgc-header">
                                    <div class="cgc-badge cgc-badge-gold">4</div>
                                    <div>
                                        <h4>بيانات حساب محرر الكلية (College Editor)</h4>
                                        <small>الحساب الإداري الذي سيتولى تحرير محتوى وأقسام هذه الكلية</small>
                                    </div>
                                </div>
                                <div class="cgc-body">
                                    <div class="builder-field-grid">
                                        <label>
                                            <span>الاسم الكامل للمحرر / المسؤول <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="editor_name" placeholder="مثال: د. حسام السر" required>
                                        </label>
                                        <label>
                                            <span>اسم المستخدم لتسجيل الدخول <strong style="color: #ef4444;">*</strong></span>
                                            <input type="text" name="college_username" placeholder="editor_applied" required dir="ltr">
                                        </label>
                                    </div>

                                    <label>
                                        <span>كلمة المرور المبدئية <strong style="color: #ef4444;">*</strong></span>
                                        <input type="text" name="college_password" placeholder="اكتب كلمة مرور قوية..." required dir="ltr">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions create-college-actions">
                            <button class="button button-primary btn-submit-college" type="submit">
                                🚀 اعتماد وإنشاء الكلية وحساب المحرر الآن
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 1. DEANSHIPS MANAGEMENT SECTION (إدارة العمادات المركزية)       -->
        <!-- ============================================================== -->
        <section class="colleges-management-master-panel admin-panel" id="deanships-manager" style="margin-top: 2.5rem;">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Academic Deanships Engine</span>
                    <h2>إدارة عمادات الجامعة</h2>
                    <p>التحكم الكامل في عمادات جامعة السودان التقانية المعتمدة، تعديل بياناتها ورؤيتها، أو إضافة عمادات جديدة.</p>
                </div>
                
                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-deanships-list" onclick="switchDeanshipsTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <span>العمادات المعتمدة</span>
                        <span class="cm-tab-counter"><?= count($deanships ?? []) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-deanships-create" onclick="switchDeanshipsTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة عمادة جديدة</span>
                    </button>
                </div>
            </div>

            <!-- TAB 1: DEANSHIPS LIST -->
            <div id="deanships-view-list" class="colleges-tab-view is-active">
                <div class="colleges-spacious-grid">
                    <?php foreach (($deanships ?? []) as $d): ?>
                        <div class="college-master-card" id="deanship-card-<?= (int)$d['id'] ?>">
                            <div class="cmc-head">
                                <div class="cmc-brand-area">
                                    <div class="cmc-logo-box" style="font-size: 1.8rem; background: #e6f4ea; border-color: #00b86b;">
                                        <?= htmlspecialchars($d['icon'] ?: '🎓') ?>
                                    </div>
                                    <div class="cmc-meta">
                                        <h3><?= htmlspecialchars($d['name']) ?></h3>
                                        <div class="cmc-pills">
                                            <span class="cmc-slug-pill">المعرف: <?= htmlspecialchars($d['slug']) ?></span>
                                            <span class="cmc-dean-pill">العميد: <?= htmlspecialchars($d['dean_name'] ?: 'غير محدد') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="cmc-actions">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/deanship/<?= htmlspecialchars($d['slug']) ?>" target="_blank" class="button button-secondary cmc-btn-visit">
                                        معاينة ↗
                                    </a>
                                    <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleDeanshipEditor(<?= (int)$d['id'] ?>)">
                                        ✏️ تعديل البيانات
                                    </button>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanships/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذه العمادة نهائياً؟');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                                        <button type="submit" class="button button-danger cmc-btn-delete" title="حذف العمادة">
                                            🗑️ حذف
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cmc-quick-details">
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">البريد الإلكتروني:</span>
                                    <strong><?= htmlspecialchars($d['contact_email'] ?: 'info@stu.edu.sd') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">الهاتف المباشر:</span>
                                    <strong dir="ltr"><?= htmlspecialchars($d['phone'] ?: '+249 183 712345') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">الموقع والمقر:</span>
                                    <strong><?= htmlspecialchars($d['location'] ?: 'المقر المركزي - الخرطوم') ?></strong>
                                </div>
                            </div>

                            <!-- EDIT DRAWER -->
                            <div class="cmc-edit-drawer" id="edit-deanship-drawer-<?= (int)$d['id'] ?>" style="display: none;">
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanships/update" class="cmc-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">

                                    <div class="drawer-header-bar">
                                        <h4>تعديل بيانات: <?= htmlspecialchars($d['name']) ?></h4>
                                        <button type="button" class="drawer-close-btn" onclick="toggleDeanshipEditor(<?= (int)$d['id'] ?>)">✕ إغلاق</button>
                                    </div>

                                    <div class="drawer-fields-grid">
                                        <label>
                                            <span>اسم العمادة <strong style="color:#ef4444;">*</strong></span>
                                            <input type="text" name="name" value="<?= htmlspecialchars($d['name']) ?>" required>
                                        </label>
                                        <label>
                                            <span>المعرف الرابط (Slug) <strong style="color:#ef4444;">*</strong></span>
                                            <input type="text" name="slug" value="<?= htmlspecialchars($d['slug']) ?>" required dir="ltr">
                                        </label>
                                        <label>
                                            <span>اسم العميد المكلف</span>
                                            <input type="text" name="dean_name" value="<?= htmlspecialchars($d['dean_name'] ?? '') ?>" placeholder="د. الاسم الكامل">
                                        </label>
                                        <label>
                                            <span>الأيقونة الرمزية (Emoji)</span>
                                            <input type="text" name="icon" value="<?= htmlspecialchars($d['icon'] ?: '🎓') ?>">
                                        </label>
                                        <label>
                                            <span>البريد الإلكتروني للعمادة</span>
                                            <input type="email" name="contact_email" value="<?= htmlspecialchars($d['contact_email'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>هاتف الاتصال</span>
                                            <input type="text" name="phone" value="<?= htmlspecialchars($d['phone'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>موقع المقر</span>
                                            <input type="text" name="location" value="<?= htmlspecialchars($d['location'] ?? '') ?>">
                                        </label>
                                        <label>
                                            <span>ساعات العمل الرسمية</span>
                                            <input type="text" name="office_hours" value="<?= htmlspecialchars($d['office_hours'] ?? '') ?>">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>نبذة تعريفية عن العمادة</span>
                                            <textarea name="description" rows="3"><?= htmlspecialchars($d['description'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>المهام والاختصاصات الرئيسية</span>
                                            <textarea name="duties" rows="3"><?= htmlspecialchars($d['duties'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>رؤية العمادة</span>
                                            <textarea name="vision" rows="2"><?= htmlspecialchars($d['vision'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>رسالة العمادة</span>
                                            <textarea name="mission" rows="2"><?= htmlspecialchars($d['mission'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>كلمة العميد</span>
                                            <textarea name="dean_message" rows="3"><?= htmlspecialchars($d['dean_message'] ?? '') ?></textarea>
                                        </label>
                                    </div>

                                    <div class="drawer-form-actions">
                                        <button class="button button-primary" type="submit">💾 حفظ تحديثات العمادة</button>
                                        <button type="button" class="button button-secondary" onclick="toggleDeanshipEditor(<?= (int)$d['id'] ?>)">إلغاء</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: CREATE NEW DEANSHIP -->
            <div id="deanships-view-create" class="colleges-tab-view" style="display: none;">
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanships/create" class="create-college-form-wrapper">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    
                    <div class="cgc-header">
                        <h3>إضافة عمادة جديدة للمنظومة المركزية</h3>
                        <p>أدخل المعلومات والبيانات التأسيسية لاعتماد العمادة وإتاحة صفحتها المستقلة للزوار والطلاب.</p>
                    </div>

                    <div class="builder-field-grid" style="margin-top: 1.5rem;">
                        <label>
                            <span>اسم العمادة <strong style="color: #ef4444;">*</strong></span>
                            <input type="text" name="name" placeholder="مثال: عمادة البحث العلمي والابتكار" required>
                        </label>
                        <label>
                            <span>المعرف الرابط (Slug بالإنجليزية)</span>
                            <input type="text" name="slug" placeholder="scientific-research" dir="ltr">
                        </label>
                        <label>
                            <span>اسم العميد المكلف</span>
                            <input type="text" name="dean_name" placeholder="بروفيسور / د. الاسم">
                        </label>
                        <label>
                            <span>الأيقونة الرمزية (Emoji)</span>
                            <input type="text" name="icon" value="🎓" placeholder="🎓">
                        </label>
                        <label>
                            <span>البريد الإلكتروني</span>
                            <input type="email" name="contact_email" placeholder="dean@stu.edu.sd" dir="ltr">
                        </label>
                        <label>
                            <span>الهاتف المباشر</span>
                            <input type="text" name="phone" placeholder="+249 183 000000" dir="ltr">
                        </label>
                        <label>
                            <span>موقع ومقر العمادة</span>
                            <input type="text" name="location" placeholder="المقر المركزي - الخرطوم">
                        </label>
                        <label>
                            <span>ساعات العمل الرسمية</span>
                            <input type="text" name="office_hours" placeholder="الأحد - الخميس: 8:00 ص - 3:00 م">
                        </label>
                    </div>

                    <label style="display:block; margin-top: 1rem;">
                        <span>النبذة التعريفية</span>
                        <textarea name="description" rows="3" placeholder="مقدمة موجزة عن دور العمادة ومجال عملها..."></textarea>
                    </label>

                    <label style="display:block; margin-top: 1rem;">
                        <span>المهام والمسؤوليات الرئيسية</span>
                        <textarea name="duties" rows="3" placeholder="أهم المهام والاختصاصات المناطة بها..."></textarea>
                    </label>

                    <div class="form-actions" style="margin-top: 1.5rem;">
                        <button class="button button-primary" type="submit">🚀 حفظ واعتماد العمادة الجديدة الآن</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 2. ADMINISTRATIONS & UNITS MANAGEMENT SECTION                   -->
        <!-- ============================================================== -->
        <section class="colleges-management-master-panel admin-panel" id="administrations-manager" style="margin-top: 2.5rem;">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Directorates & Units Engine</span>
                    <h2>إدارة الإدارات والوحدات المركزية والفرعية</h2>
                    <p>إدارة الهياكل الإدارية للجامعة وإدارات الكليات الميدانية، وتحديث مهامها ومديريها ومعلومات الاتصال.</p>
                </div>
                
                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-admins-list" onclick="switchAdministrationsTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                        <span>الإدارات والوحدات المعتمدة</span>
                        <span class="cm-tab-counter"><?= count($administrations ?? []) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-admins-create" onclick="switchAdministrationsTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة إدارة / وحدة جديدة</span>
                    </button>
                </div>
            </div>

            <!-- TAB 1: ADMINISTRATIONS LIST -->
            <div id="admins-view-list" class="colleges-tab-view is-active">
                <div class="colleges-spacious-grid">
                    <?php 
                    $collegeNameMap = [];
                    foreach ($colleges as $cItem) {
                        $collegeNameMap[$cItem['slug']] = $cItem['name'];
                    }
                    ?>
                    <?php foreach (($administrations ?? []) as $a): ?>
                        <?php 
                        $isUnivAdmin = empty($a['college_slug']);
                        $affiliationLabel = $isUnivAdmin ? '🏛️ إدارة جامعية مركزية' : '🎓 كلية: ' . ($collegeNameMap[$a['college_slug']] ?? $a['college_slug']);
                        ?>
                        <div class="college-master-card" id="admin-card-<?= (int)$a['id'] ?>">
                            <div class="cmc-head">
                                <div class="cmc-brand-area">
                                    <div class="cmc-logo-box" style="font-size: 1.8rem; background: <?= $isUnivAdmin ? '#e8f0fe' : '#fef7e0' ?>;">
                                        <?= htmlspecialchars($a['icon'] ?: '🏛️') ?>
                                    </div>
                                    <div class="cmc-meta">
                                        <h3><?= htmlspecialchars($a['name']) ?></h3>
                                        <div class="cmc-pills">
                                            <span class="cmc-slug-pill" style="background: <?= $isUnivAdmin ? '#082b4c' : '#0b5daa' ?>; color:#fff;"><?= htmlspecialchars($affiliationLabel) ?></span>
                                            <span class="cmc-dean-pill"><?= htmlspecialchars($a['role_title'] ?: 'مدير الإدارة') ?>: <?= htmlspecialchars($a['manager_name'] ?: 'غير محدد') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="cmc-actions">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int)$a['id'] ?>" target="_blank" class="button button-secondary cmc-btn-visit">
                                        معاينة ↗
                                    </a>
                                    <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleAdminEditor(<?= (int)$a['id'] ?>)">
                                        ✏️ تعديل البيانات
                                    </button>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذه الإدارة نهائياً؟');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                                        <button type="submit" class="button button-danger cmc-btn-delete" title="حذف الإدارة">
                                            🗑️ حذف
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cmc-quick-details">
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">البريد الإلكتروني:</span>
                                    <strong><?= htmlspecialchars($a['email'] ?: 'admin@stu.edu.sd') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">الهاتف المباشر:</span>
                                    <strong dir="ltr"><?= htmlspecialchars($a['phone'] ?: '+249 183 712345') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">المقر والمكتب:</span>
                                    <strong><?= htmlspecialchars($a['location'] ?: 'مقر الإدارة') ?></strong>
                                </div>
                            </div>

                            <!-- EDIT DRAWER -->
                            <div class="cmc-edit-drawer" id="edit-admin-drawer-<?= (int)$a['id'] ?>" style="display: none;">
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/update" class="cmc-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">

                                    <div class="drawer-header-bar">
                                        <h4>تعديل بيانات: <?= htmlspecialchars($a['name']) ?></h4>
                                        <button type="button" class="drawer-close-btn" onclick="toggleAdminEditor(<?= (int)$a['id'] ?>)">✕ إغلاق</button>
                                    </div>

                                    <div class="drawer-fields-grid">
                                        <label>
                                            <span>اسم الإدارة / الوحدة <strong style="color:#ef4444;">*</strong></span>
                                            <input type="text" name="name" value="<?= htmlspecialchars($a['name']) ?>" required>
                                        </label>
                                        <label>
                                            <span>التبعية (الجامعة المركزية أو كلية معينة) <strong style="color:#ef4444;">*</strong></span>
                                            <select name="college_slug" required>
                                                <option value="" <?= empty($a['college_slug']) ? 'selected' : '' ?>>🏛️ إدارة جامعية عامة (المقر المركزي)</option>
                                                <?php foreach ($colleges as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['slug']) ?>" <?= ($a['college_slug'] ?? '') === $c['slug'] ? 'selected' : '' ?>>
                                                        🎓 <?= htmlspecialchars($c['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>
                                        <label>
                                            <span>اسم المدير / المشرف</span>
                                            <input type="text" name="manager_name" value="<?= htmlspecialchars($a['manager_name'] ?? '') ?>" placeholder="أ. الاسم">
                                        </label>
                                        <label>
                                            <span>المسمى الوظيفي للمسؤول</span>
                                            <input type="text" name="role_title" value="<?= htmlspecialchars($a['role_title'] ?: 'مدير الإدارة') ?>">
                                        </label>
                                        <label>
                                            <span>الأيقونة الرمزية (Emoji)</span>
                                            <input type="text" name="icon" value="<?= htmlspecialchars($a['icon'] ?: '🏛️') ?>">
                                        </label>
                                        <label>
                                            <span>البريد الإلكتروني</span>
                                            <input type="email" name="email" value="<?= htmlspecialchars($a['email'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>هاتف الاتصال</span>
                                            <input type="text" name="phone" value="<?= htmlspecialchars($a['phone'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>الموقع والمكتب</span>
                                            <input type="text" name="location" value="<?= htmlspecialchars($a['location'] ?? '') ?>">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>ساعات استقبال المراجعين</span>
                                            <input type="text" name="office_hours" value="<?= htmlspecialchars($a['office_hours'] ?? '') ?>">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>الوصف والمهام والاختصاصات</span>
                                            <textarea name="description" rows="3"><?= htmlspecialchars($a['description'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>الرؤية والأهداف الاستراتيجية</span>
                                            <textarea name="vision" rows="2"><?= htmlspecialchars($a['vision'] ?? '') ?></textarea>
                                        </label>
                                    </div>

                                    <div class="drawer-form-actions">
                                        <button class="button button-primary" type="submit">💾 حفظ تحديثات الإدارة</button>
                                        <button type="button" class="button button-secondary" onclick="toggleAdminEditor(<?= (int)$a['id'] ?>)">إلغاء</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: CREATE NEW ADMINISTRATION -->
            <div id="admins-view-create" class="colleges-tab-view" style="display: none;">
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/create" class="create-college-form-wrapper">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    
                    <div class="cgc-header">
                        <h3>إضافة إدارة أو وحدة جديدة</h3>
                        <p>يمكنك ربط الإدارة بالرئاسة المركزية للجامعة أو بكلية تقانية محددة.</p>
                    </div>

                    <div class="builder-field-grid" style="margin-top: 1.5rem;">
                        <label>
                            <span>اسم الإدارة / الوحدة <strong style="color: #ef4444;">*</strong></span>
                            <input type="text" name="name" placeholder="مثال: إدارة العلاقات الثقافية والتعاون الدولي" required>
                        </label>
                        <label>
                            <span>التبعية <strong style="color: #ef4444;">*</strong></span>
                            <select name="college_slug" required>
                                <option value="">🏛️ إدارة جامعية عامة (المقر المركزي)</option>
                                <?php foreach ($colleges as $c): ?>
                                    <option value="<?= htmlspecialchars($c['slug']) ?>">🎓 <?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <span>اسم المدير / المشرف</span>
                            <input type="text" name="manager_name" placeholder="أ. الاسم الكامل">
                        </label>
                        <label>
                            <span>المسمى الوظيفي</span>
                            <input type="text" name="role_title" value="مدير الإدارة">
                        </label>
                        <label>
                            <span>الأيقونة الرمزية</span>
                            <input type="text" name="icon" value="🏛️">
                        </label>
                        <label>
                            <span>البريد الإلكتروني</span>
                            <input type="email" name="email" placeholder="admin@stu.edu.sd" dir="ltr">
                        </label>
                        <label>
                            <span>الهاتف المباشر</span>
                            <input type="text" name="phone" placeholder="+249 183 000000" dir="ltr">
                        </label>
                        <label>
                            <span>الموقع والمقر</span>
                            <input type="text" name="location" placeholder="المقر المركزي / الكلية">
                        </label>
                    </div>

                    <label style="display:block; margin-top: 1rem;">
                        <span>الوصف والمهام المنوطة بها</span>
                        <textarea name="description" rows="3" placeholder="أهم الخدمات والمهام التي تقدمها الإدارة..."></textarea>
                    </label>

                    <div class="form-actions" style="margin-top: 1.5rem;">
                        <button class="button button-primary" type="submit">🚀 حفظ وإنشاء الإدارة الآن</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 3. FACULTY MEMBERS MANAGEMENT SECTION                           -->
        <!-- ============================================================== -->
        <section class="colleges-management-master-panel admin-panel" id="faculty-manager" style="margin-top: 2.5rem;">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Faculty & Scholars Engine</span>
                    <h2>إدارة هيئة التدريس</h2>
                    <p>إدارة الكادر الأكاديمي، الرتب العلمية، التخصصات، وملفات أعضاء هيئة التدريس في كافة كليات الجامعة.</p>
                </div>
                
                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-faculty-list" onclick="switchFacultyTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>أعضاء هيئة التدريس</span>
                        <span class="cm-tab-counter"><?= count($facultyMembers ?? []) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-faculty-create" onclick="switchFacultyTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة عضو هيئة تدريس</span>
                    </button>
                </div>
            </div>

            <!-- TAB 1: FACULTY LIST -->
            <div id="faculty-view-list" class="colleges-tab-view is-active">
                <div class="colleges-spacious-grid">
                    <?php foreach (($facultyMembers ?? []) as $f): ?>
                        <?php 
                        $fColName = $collegeNameMap[$f['college_slug']] ?? $f['college_slug'];
                        $fAvatar = !empty($f['avatar_image']) ? $f['avatar_image'] : ('https://ui-avatars.com/api/?name=' . urlencode($f['name']) . '&background=082B4C&color=fff&size=100');
                        ?>
                        <div class="college-master-card" id="faculty-card-<?= (int)$f['id'] ?>">
                            <div class="cmc-head">
                                <div class="cmc-brand-area">
                                    <div class="cmc-logo-box" style="padding:0; overflow:hidden; border-radius:50%;">
                                        <img src="<?= htmlspecialchars($fAvatar) ?>" alt="<?= htmlspecialchars($f['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
                                    </div>
                                    <div class="cmc-meta">
                                        <h3><?= htmlspecialchars($f['name']) ?></h3>
                                        <div class="cmc-pills">
                                            <span class="cmc-slug-pill" style="background:#082B4C; color:#fff;"><?= htmlspecialchars($f['title'] ?: 'عضو هيئة تدريس') ?></span>
                                            <span class="cmc-dean-pill">🎓 <?= htmlspecialchars($fColName) ?></span>
                                            <?php if (!empty($f['department_name'])): ?>
                                                <span class="cmc-subdomain-pill">قسم: <?= htmlspecialchars($f['department_name']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="cmc-actions">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/faculty/<?= (int)$f['id'] ?>" target="_blank" class="button button-secondary cmc-btn-visit">
                                        الملف الأكاديمي ↗
                                    </a>
                                    <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleFacultyEditor(<?= (int)$f['id'] ?>)">
                                        ✏️ تعديل
                                    </button>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/faculty/delete" onsubmit="return confirm('هل أنت متأكد من حذف عضو هيئة التدريس؟');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                                        <button type="submit" class="button button-danger cmc-btn-delete" title="حذف العضو">
                                            🗑️ حذف
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cmc-quick-details">
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">الدرجة العلمية:</span>
                                    <strong><?= htmlspecialchars($f['degree'] ?: 'دكتوراه') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">التخصص الدقيق:</span>
                                    <strong><?= htmlspecialchars($f['specialization'] ?: 'عام') ?></strong>
                                </div>
                                <div class="cmc-detail-item">
                                    <span class="cmc-label">البريد الجامعي:</span>
                                    <strong dir="ltr"><?= htmlspecialchars($f['email'] ?: 'faculty@stu.edu.sd') ?></strong>
                                </div>
                            </div>

                            <!-- EDIT DRAWER -->
                            <div class="cmc-edit-drawer" id="edit-faculty-drawer-<?= (int)$f['id'] ?>" style="display: none;">
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/faculty/update" class="cmc-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

                                    <div class="drawer-header-bar">
                                        <h4>تعديل الملف الأكاديمي: <?= htmlspecialchars($f['name']) ?></h4>
                                        <button type="button" class="drawer-close-btn" onclick="toggleFacultyEditor(<?= (int)$f['id'] ?>)">✕ إغلاق</button>
                                    </div>

                                    <div class="drawer-fields-grid">
                                        <label>
                                            <span>الاسم الكامل <strong style="color:#ef4444;">*</strong></span>
                                            <input type="text" name="name" value="<?= htmlspecialchars($f['name']) ?>" required>
                                        </label>
                                        <label>
                                            <span>الكلية التابع لها <strong style="color:#ef4444;">*</strong></span>
                                            <select name="college_slug" required>
                                                <?php foreach ($colleges as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['slug']) ?>" <?= $f['college_slug'] === $c['slug'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($c['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>
                                        <label>
                                            <span>القسم العلمي</span>
                                            <input type="text" name="department_name" value="<?= htmlspecialchars($f['department_name'] ?? '') ?>" placeholder="مثال: هندسة البرمجيات">
                                        </label>
                                        <label>
                                            <span>اللقب والرتبة الأكاديمية</span>
                                            <input type="text" name="title" value="<?= htmlspecialchars($f['title'] ?? '') ?>" placeholder="أستاذ مشارك / أستاذ مساعد">
                                        </label>
                                        <label>
                                            <span>الدرجة العلمية</span>
                                            <input type="text" name="degree" value="<?= htmlspecialchars($f['degree'] ?? '') ?>" placeholder="دكتوراه في الهندسة">
                                        </label>
                                        <label>
                                            <span>التخصص الدقيق</span>
                                            <input type="text" name="specialization" value="<?= htmlspecialchars($f['specialization'] ?? '') ?>">
                                        </label>
                                        <label>
                                            <span>البريد الإلكتروني</span>
                                            <input type="email" name="email" value="<?= htmlspecialchars($f['email'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>الهاتف / الواتساب</span>
                                            <input type="text" name="phone" value="<?= htmlspecialchars($f['phone'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>رابط الصورة الشخصية</span>
                                            <input type="text" name="avatar_image" value="<?= htmlspecialchars($f['avatar_image'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>موقع المكتب</span>
                                            <input type="text" name="office_location" value="<?= htmlspecialchars($f['office_location'] ?? '') ?>">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>الساعات المكتبية</span>
                                            <input type="text" name="office_hours" value="<?= htmlspecialchars($f['office_hours'] ?? '') ?>">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>السيرة الذاتية الموجزة</span>
                                            <textarea name="bio" rows="3"><?= htmlspecialchars($f['bio'] ?? '') ?></textarea>
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>الاهتمامات البحثية</span>
                                            <textarea name="research_interests" rows="2"><?= htmlspecialchars($f['research_interests'] ?? '') ?></textarea>
                                        </label>
                                        <label>
                                            <span>رابط Google Scholar</span>
                                            <input type="text" name="google_scholar" value="<?= htmlspecialchars($f['google_scholar'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label>
                                            <span>رابط ResearchGate</span>
                                            <input type="text" name="research_gate" value="<?= htmlspecialchars($f['research_gate'] ?? '') ?>" dir="ltr">
                                        </label>
                                        <label class="drawer-span-full">
                                            <span>رابط LinkedIn</span>
                                            <input type="text" name="linkedin" value="<?= htmlspecialchars($f['linkedin'] ?? '') ?>" dir="ltr">
                                        </label>
                                    </div>

                                    <div class="drawer-form-actions">
                                        <button class="button button-primary" type="submit">💾 حفظ تحديثات الملف الأكاديمي</button>
                                        <button type="button" class="button button-secondary" onclick="toggleFacultyEditor(<?= (int)$f['id'] ?>)">إلغاء</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: CREATE FACULTY MEMBER -->
            <div id="faculty-view-create" class="colleges-tab-view" style="display: none;">
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/faculty/create" class="create-college-form-wrapper">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    
                    <div class="cgc-header">
                        <h3>إضافة عضو هيئة تدريس جديد</h3>
                        <p>تسجيل أستاذ أو باحث جديد وربطه بالكلية والقسم التابع له.</p>
                    </div>

                    <div class="builder-field-grid" style="margin-top: 1.5rem;">
                        <label>
                            <span>الاسم الكامل <strong style="color: #ef4444;">*</strong></span>
                            <input type="text" name="name" placeholder="مثال: د. عبد الله إبراهيم أحمد" required>
                        </label>
                        <label>
                            <span>الكلية التابع لها <strong style="color: #ef4444;">*</strong></span>
                            <select name="college_slug" required>
                                <option value="">-- اختر الكلية --</option>
                                <?php foreach ($colleges as $c): ?>
                                    <option value="<?= htmlspecialchars($c['slug']) ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <span>القسم العلمي</span>
                            <input type="text" name="department_name" placeholder="مثال: تقنية المعلومات">
                        </label>
                        <label>
                            <span>الرتبة واللقب العلمي</span>
                            <input type="text" name="title" value="أستاذ مساعد" placeholder="أستاذ مساعد / أستاذ مشارك">
                        </label>
                        <label>
                            <span>الدرجة العلمية</span>
                            <input type="text" name="degree" value="دكتوراه" placeholder="دكتوراه في الذكاء الاصطناعي">
                        </label>
                        <label>
                            <span>التخصص الدقيق</span>
                            <input type="text" name="specialization" placeholder="شبكات ونظم موزعة">
                        </label>
                        <label>
                            <span>البريد الإلكتروني الجامعي</span>
                            <input type="email" name="email" placeholder="faculty@stu.edu.sd" dir="ltr">
                        </label>
                        <label>
                            <span>الهاتف المباشر</span>
                            <input type="text" name="phone" placeholder="+249 912 000000" dir="ltr">
                        </label>
                    </div>

                    <label style="display:block; margin-top: 1rem;">
                        <span>السيرة الذاتية والنبذة الموجزة</span>
                        <textarea name="bio" rows="3" placeholder="موجز الخبرات العلمية والمسيرة الأكاديمية..."></textarea>
                    </label>

                    <label style="display:block; margin-top: 1rem;">
                        <span>الاهتمامات البحثية</span>
                        <textarea name="research_interests" rows="2" placeholder="المجالات والمشاريع البحثية الحالية..."></textarea>
                    </label>

                    <div class="form-actions" style="margin-top: 1.5rem;">
                        <button class="button button-primary" type="submit">🚀 حفظ واعتماد عضو هيئة التدريس الآن</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Users Management Section -->
        <section class="builder-section admin-panel" id="users-manager" style="margin-top: 2rem;">
            <div class="builder-section-head">
                <div>
                    <span class="builder-block-type">User & Account Access</span>
                    <h2>إدارة حسابات المشرفين ومحرري الكليات</h2>
                </div>
                <p>قائمة المستخدمين المعتمدين في النظام مع إمكانية تحديث كلمات المرور بشكل مباشر وآمن.</p>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table modern-user-table">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>اسم الدخول</th>
                            <th>الدور / الصلاحية</th>
                            <th>الكلية التابع لها</th>
                            <th>إعادة تعيين كلمة المرور</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($users ?? []) as $usr): ?>
                            <tr>
                                <td>
                                    <div class="table-user-cell">
                                        <div class="table-user-avatar"><?= mb_substr($usr['name'] ?? 'م', 0, 1, 'UTF-8') ?></div>
                                        <div>
                                            <strong><?= htmlspecialchars((string) ($usr['name'] ?? '')) ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="username-code"><?= htmlspecialchars((string) ($usr['username'] ?? '')) ?></code></td>
                                <td>
                                    <?php if (($usr['role'] ?? '') === 'site_admin'): ?>
                                        <span class="role-pill role-pill-admin">👑 مدير الموقع العام</span>
                                    <?php else: ?>
                                        <span class="role-pill role-pill-editor">🎓 محرر كلية</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="college-assign-pill">
                                        <?= htmlspecialchars((string) ($usr['college_slug'] ?: 'المنظومة العامة')) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/users/reset-password" class="reset-pass-form">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="user_id" value="<?= htmlspecialchars((string) ($usr['id'] ?? '')) ?>">
                                        <input type="password" name="new_password" placeholder="كلمة مرور جديدة" required class="reset-pass-input">
                                        <button class="button button-secondary btn-reset-save" type="submit">حفظ</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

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
