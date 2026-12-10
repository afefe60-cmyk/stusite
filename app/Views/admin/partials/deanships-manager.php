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
                                    <div class="cmc-logo-box" style="font-size: 1.8rem; background: #e6f4ea; border-color: #00b86b; overflow: hidden;">
                                        <?php if (!empty($d['dean_photo'])): ?>
                                            <img src="<?= htmlspecialchars((string) $d['dean_photo']) ?>" alt="<?= htmlspecialchars((string) ($d['dean_name'] ?? '')) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        <?php else: ?>
                                            <?= htmlspecialchars($d['icon'] ?: '🎓') ?>
                                        <?php endif; ?>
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
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanships/update" enctype="multipart/form-data" class="cmc-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                                    <input type="hidden" name="current_dean_photo" value="<?= htmlspecialchars((string) ($d['dean_photo'] ?? '')) ?>">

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
                                            <span>رابط صورة العميد (اختياري)</span>
                                            <input type="text" name="dean_photo" value="<?= htmlspecialchars((string) ($d['dean_photo'] ?? '')) ?>" dir="ltr" placeholder="https://... أو /public/uploads/...">
                                        </label>
                                        <label>
                                            <span>أو رفع صورة العميد (JPG, PNG, WebP)</span>
                                            <input type="file" name="dean_photo_upload" accept=".jpg,.jpeg,.png,.webp">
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
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanships/create" enctype="multipart/form-data" class="create-college-form-wrapper">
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
                            <span>رابط صورة العميد (اختياري)</span>
                            <input type="text" name="dean_photo" dir="ltr" placeholder="https://...">
                        </label>
                        <label>
                            <span>أو رفع صورة العميد (JPG, PNG, WebP)</span>
                            <input type="file" name="dean_photo_upload" accept=".jpg,.jpeg,.png,.webp">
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
        <!-- 2. DEANSHIP ADMINISTRATIONS MANAGEMENT SECTION (إدارة الإدارات التابعة للعمادات) -->
        <!-- ============================================================== -->
        <section class="colleges-management-master-panel admin-panel" id="deanship-administrations-manager" style="margin-top: 2.5rem;">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Deanship Administrations Engine</span>
                    <h2>إدارة الإدارات التابعة للعمادات</h2>
                    <p>إضافة وتعديل الإدارات التابعة لكل عمادة مع إمكانية رفع صورة مدير الإدارة.</p>
                </div>

                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-dean-admins-list" onclick="switchDeanshipAdminsTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                        <span>الإدارات التابعة</span>
                        <span class="cm-tab-counter"><?= count($allAdministrations ?? []) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-dean-admins-create" onclick="switchDeanshipAdminsTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة إدارة تابعة</span>
                    </button>
                </div>
            </div>

            <!-- Filter by deanship -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 1.25rem;">
                <button type="button" class="button button-secondary" onclick="filterDeanshipAdmins('all', this)">الكل (<?= count($allAdministrations ?? []) ?>)</button>
                <?php foreach (($deanships ?? []) as $d): ?>
                    <button type="button" class="button button-secondary" onclick="filterDeanshipAdmins('<?= htmlspecialchars($d['slug']) ?>', this)"><?= htmlspecialchars($d['name']) ?></button>
                <?php endforeach; ?>
            </div>

            <!-- TAB 1: DEANSHIP ADMINISTRATIONS LIST -->
            <div id="dean-admins-view-list" class="colleges-tab-view is-active">
                <div class="colleges-spacious-grid">
                    <?php foreach (($allAdministrations ?? []) as $a): ?>
                        <?php if (!empty($a['deanship_slug'])): ?>
                            <?php
                            $deanship = null;
                            foreach (($deanships ?? []) as $d) {
                                if ($d['slug'] === $a['deanship_slug']) {
                                    $deanship = $d;
                                    break;
                                }
                            }
                            ?>
                            <div class="college-master-card central-admin-card" data-deanship="<?= htmlspecialchars((string) $a['deanship_slug']) ?>" id="dean-admin-card-<?= (int) $a['id'] ?>">
                                <div class="cmc-head">
                                    <div class="cmc-brand-area">
                                        <div class="cmc-logo-box" style="font-size: 1.8rem; background: #e8f0fe; overflow: hidden;">
                                            <?php if (!empty($a['manager_photo'])): ?>
                                                <img src="<?= htmlspecialchars((string) $a['manager_photo']) ?>" alt="<?= htmlspecialchars((string) ($a['manager_name'] ?? '')) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                            <?php else: ?>
                                                <?= htmlspecialchars($a['icon'] ?: '🏛️') ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="cmc-meta">
                                            <h3><?= htmlspecialchars($a['name']) ?></h3>
                                            <div class="cmc-pills">
                                                <span class="cmc-slug-pill" style="background: #0f766e; color:#fff;">تبعية: <?= htmlspecialchars($deanship['name'] ?? 'غير محدد') ?></span>
                                                <span class="cmc-dean-pill"><?= htmlspecialchars($a['role_title'] ?: 'مدير الإدارة') ?>: <?= htmlspecialchars($a['manager_name'] ?: 'غير محدد') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cmc-actions">
                                        <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $a['id'] ?>" target="_blank" class="button button-secondary cmc-btn-visit">
                                            معاينة ↗
                                        </a>
                                        <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleDeanshipAdminEditor(<?= (int) $a['id'] ?>)">
                                            ✏️ تعديل البيانات
                                        </button>
                                        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanship-administrations/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذه الإدارة نهائياً؟');" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                            <input type="hidden" name="deanship_slug" value="<?= htmlspecialchars((string) $a['deanship_slug']) ?>">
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
                                <div class="cmc-edit-drawer" id="edit-dean-admin-drawer-<?= (int) $a['id'] ?>" style="display: none;">
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanship-administrations/update" enctype="multipart/form-data" class="cmc-edit-form">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                        <input type="hidden" name="deanship_slug" value="<?= htmlspecialchars((string) $a['deanship_slug']) ?>">
                                        <input type="hidden" name="current_manager_photo" value="<?= htmlspecialchars((string) ($a['manager_photo'] ?? '')) ?>">

                                        <div class="drawer-header-bar">
                                            <h4>تعديل بيانات: <?= htmlspecialchars($a['name']) ?></h4>
                                            <button type="button" class="drawer-close-btn" onclick="toggleDeanshipAdminEditor(<?= (int) $a['id'] ?>)">✕ إغلاق</button>
                                        </div>

                                        <div class="drawer-fields-grid">
                                            <label>
                                                <span>اسم الإدارة <strong style="color:#ef4444;">*</strong></span>
                                                <input type="text" name="name" value="<?= htmlspecialchars($a['name']) ?>" required>
                                            </label>
                                            <label>
                                                <span>اسم المدير / المشرف</span>
                                                <input type="text" name="manager_name" value="<?= htmlspecialchars($a['manager_name'] ?? '') ?>" placeholder="أ. الاسم">
                                            </label>
                                            <label>
                                                <span>رابط صورة المدير (اختياري)</span>
                                                <input type="text" name="manager_photo" value="<?= htmlspecialchars((string) ($a['manager_photo'] ?? '')) ?>" dir="ltr" placeholder="https://... أو /public/uploads/...">
                                            </label>
                                            <label>
                                                <span>أو رفع صورة المدير (JPG, PNG, WebP)</span>
                                                <input type="file" name="manager_photo_upload" accept=".jpg,.jpeg,.png,.webp">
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
                                            <button type="button" class="button button-secondary" onclick="toggleDeanshipAdminEditor(<?= (int) $a['id'] ?>)">إلغاء</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: CREATE NEW DEANSHIP ADMINISTRATION -->
            <div id="dean-admins-view-create" class="colleges-tab-view" style="display: none;">
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/deanship-administrations/create" enctype="multipart/form-data" class="create-college-form-wrapper">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="college_slug" value="">
                    <input type="hidden" name="supervisor_office" value="president">

                    <div class="cgc-header">
                        <h3>إضافة إدارة تابعة لعمادة</h3>
                        <p>تُضاف هذه الإدارة للعمادة المحددة.</p>
                    </div>

                    <div class="builder-field-grid" style="margin-top: 1.5rem;">
                        <label>
                            <span>العمادة التابعة <strong style="color: #ef4444;">*</strong></span>
                            <select name="deanship_slug" required>
                                <?php foreach (($deanships ?? []) as $d): ?>
                                    <option value="<?= htmlspecialchars($d['slug']) ?>"><?= htmlspecialchars($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <span>اسم الإدارة <strong style="color: #ef4444;">*</strong></span>
                            <input type="text" name="name" placeholder="مثال: إدارة القبول والتسجيل" required>
                        </label>
                        <label>
                            <span>اسم المدير / المشرف</span>
                            <input type="text" name="manager_name" placeholder="أ. الاسم الكامل">
                        </label>
                        <label>
                            <span>رابط صورة المدير (اختياري)</span>
                            <input type="text" name="manager_photo" dir="ltr" placeholder="https://...">
                        </label>
                        <label>
                            <span>أو رفع صورة المدير (JPG, PNG, WebP)</span>
                            <input type="file" name="manager_photo_upload" accept=".jpg,.jpeg,.png,.webp">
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
                            <input type="text" name="location" placeholder="مقر العمادة">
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

        <script>
        function filterDeanshipAdmins(deanshipSlug, btn) {
            document.querySelectorAll('.central-admin-card').forEach(card => {
                card.style.display = (deanshipSlug === 'all' || card.dataset.deanship === deanshipSlug) ? '' : 'none';
            });
        }
        function switchDeanshipAdminsTab(tab) {
            document.getElementById('dean-admins-view-list').classList.toggle('is-active', tab === 'list');
            document.getElementById('dean-admins-view-list').style.display = tab === 'list' ? '' : 'none';
            document.getElementById('dean-admins-view-create').classList.toggle('is-active', tab === 'create');
            document.getElementById('dean-admins-view-create').style.display = tab === 'create' ? '' : 'none';
            document.getElementById('btn-tab-dean-admins-list').classList.toggle('is-active', tab === 'list');
            document.getElementById('btn-tab-dean-admins-create').classList.toggle('is-active', tab === 'create');
        }
        function toggleDeanshipAdminEditor(id) {
            const drawer = document.getElementById('edit-dean-admin-drawer-' + id);
            drawer.style.display = drawer.style.display === 'none' ? '' : 'none';
        }
        </script>

