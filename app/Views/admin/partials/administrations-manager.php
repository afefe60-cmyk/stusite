        <?php
        $officeMeta = [
            'president' => ['label' => 'مدير الجامعة', 'badge' => '👑 مدير الجامعة', 'bg' => '#082b4c'],
            'deputy_president' => ['label' => 'نائب مدير الجامعة', 'badge' => '🎓 نائب مدير الجامعة', 'bg' => '#0b5daa'],
            'provost' => ['label' => 'وكيل الجامعة', 'badge' => '🏛️ وكيل الجامعة', 'bg' => '#0f766e'],
        ];
        ?>

        <!-- 1. EXECUTIVE LEADERSHIP SECTION (المدير، نائب المدير، والوكيل) -->
        <section class="colleges-management-master-panel admin-panel" id="leadership-manager" style="margin-top: 2rem;">
            <div class="colleges-management-header" style="margin-bottom: 1.5rem;">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Executive Leadership</span>
                    <h2>القيادات العليا للجامعة (المدير، نائب المدير، والوكيل)</h2>
                    <p>تحديث بيانات وصورة ورسالة كل قيادي أعلى، والتي تظهر في قمة الهيكل الإداري بالواجهة العامة وترتبط بها الإدارات المركزية.</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px;">
                <?php foreach (($leadership ?? []) as $leader): ?>
                    <?php
                    $officeKey = (string) ($leader['office_key'] ?? 'president');
                    $meta = $officeMeta[$officeKey] ?? $officeMeta['president'];
                    $photoPath = trim((string) ($leader['photo_path'] ?? ''));
                    ?>
                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/leadership/update" enctype="multipart/form-data" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; display: grid; gap: 10px;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="office_key" value="<?= htmlspecialchars($officeKey) ?>">
                        <input type="hidden" name="current_photo" value="<?= htmlspecialchars($photoPath) ?>">

                        <div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                            <?php if ($photoPath !== ''): ?>
                                <img src="<?= htmlspecialchars($photoPath) ?>" alt="" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid <?= $meta['bg'] ?>;">
                            <?php else: ?>
                                <div style="width: 56px; height: 56px; border-radius: 50%; background: <?= $meta['bg'] ?>; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem;">
                                    <?= htmlspecialchars(mb_substr((string) ($leader['person_name'] ?? 'ق'), 0, 2, 'UTF-8')) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <span style="display: inline-block; padding: 2px 10px; border-radius: 999px; background: <?= $meta['bg'] ?>; color: #fff; font-size: 0.75rem; font-weight: 700;">
                                    <?= htmlspecialchars($meta['badge']) ?>
                                </span>
                                <h3 style="margin: 4px 0 0; font-size: 1rem;"><?= htmlspecialchars((string) ($leader['person_name'] ?? '')) ?></h3>
                            </div>
                        </div>

                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">المسمى الوظيفي (عربي)</span>
                            <input type="text" name="office_title" value="<?= htmlspecialchars((string) ($leader['office_title'] ?? '')) ?>" required>
                        </label>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">المسمى الوظيفي (إنجليزي)</span>
                            <input type="text" name="office_title_en" value="<?= htmlspecialchars((string) ($leader['office_title_en'] ?? '')) ?>" dir="ltr">
                        </label>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">الاسم واللقب العلمي (عربي)</span>
                            <input type="text" name="person_name" value="<?= htmlspecialchars((string) ($leader['person_name'] ?? '')) ?>" required>
                        </label>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">الاسم (إنجليزي)</span>
                            <input type="text" name="person_name_en" value="<?= htmlspecialchars((string) ($leader['person_name_en'] ?? '')) ?>" dir="ltr">
                        </label>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">
                                <?= $officeKey === 'president' ? 'كلمة مدير الجامعة (تظهر كاملة في الرئيسية ودليل الإدارات)' : 'رسالة / اختصاص المنصب' ?>
                            </span>
                            <textarea name="message" rows="<?= $officeKey === 'president' ? '6' : '3' ?>" style="line-height:1.7;"><?= htmlspecialchars((string) ($leader['message'] ?? '')) ?></textarea>
                        </label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <label>
                                <span style="font-size: 0.8rem;">البريد</span>
                                <input type="email" name="email" value="<?= htmlspecialchars((string) ($leader['email'] ?? '')) ?>" dir="ltr">
                            </label>
                            <label>
                                <span style="font-size: 0.8rem;">الهاتف</span>
                                <input type="text" name="phone" value="<?= htmlspecialchars((string) ($leader['phone'] ?? '')) ?>" dir="ltr">
                            </label>
                        </div>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">رابط الصورة (اختياري)</span>
                            <input type="text" name="photo_path" value="<?= htmlspecialchars($photoPath) ?>" dir="ltr" placeholder="https://... أو /public/uploads/...">
                        </label>
                        <label>
                            <span style="font-size: 0.82rem; font-weight: 600;">أو رفع صورة جديدة (JPG, PNG, WebP)</span>
                            <input type="file" name="photo_upload" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                        <button class="button button-primary" type="submit" style="margin-top: 4px;">💾 حفظ بطاقة القيادة</button>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 2. CENTRAL UNIVERSITY ADMINISTRATIONS MANAGEMENT SECTION -->
        <section class="colleges-management-master-panel admin-panel" id="administrations-manager" style="margin-top: 2rem;">
            <div class="colleges-management-header">
                <div class="cm-head-copy">
                    <span class="builder-block-type">Central Directorates Engine</span>
                    <h2>الإدارات المركزية لرئاسة الجامعة</h2>
                    <p>إدارة الإدارات المركزية للجامعة وربط كل إدارة بالمنصب القيادي الأعلى (مدير الجامعة، نائب المدير، أو وكيل الجامعة). <em>(إدارات الكليات تُدار الآن من لوحة كل كلية `/admin` على حدة)</em>.</p>
                </div>

                <div class="colleges-tabs-switcher">
                    <button type="button" class="colleges-tab-btn is-active" id="btn-tab-admins-list" onclick="switchAdministrationsTab('list')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                        <span>الإدارات المركزية</span>
                        <span class="cm-tab-counter"><?= count($administrations ?? []) ?></span>
                    </button>
                    <button type="button" class="colleges-tab-btn" id="btn-tab-admins-create" onclick="switchAdministrationsTab('create')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ إضافة إدارة مركزية</span>
                    </button>
                </div>
            </div>

            <!-- Filter pills by supervisor office -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 1.25rem;">
                <button type="button" class="button button-secondary" onclick="filterCentralAdmins('all', this)">الكل (<?= count($administrations ?? []) ?>)</button>
                <?php foreach ($officeMeta as $oKey => $oInfo): ?>
                    <button type="button" class="button button-secondary" onclick="filterCentralAdmins('<?= $oKey ?>', this)"><?= htmlspecialchars($oInfo['badge']) ?></button>
                <?php endforeach; ?>
            </div>

            <!-- TAB 1: CENTRAL ADMINISTRATIONS LIST -->
            <div id="admins-view-list" class="colleges-tab-view is-active">
                <div class="colleges-spacious-grid">
                    <?php foreach (($administrations ?? []) as $a): ?>
                        <?php
                        $supKey = (string) ($a['supervisor_office'] ?? 'president');
                        $supInfo = $officeMeta[$supKey] ?? $officeMeta['president'];
                        ?>
                        <div class="college-master-card central-admin-card" data-office="<?= htmlspecialchars($supKey) ?>" id="admin-card-<?= (int) $a['id'] ?>">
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
                                            <span class="cmc-slug-pill" style="background: <?= $supInfo['bg'] ?>; color:#fff;">تتبع: <?= htmlspecialchars($supInfo['badge']) ?></span>
                                            <span class="cmc-dean-pill"><?= htmlspecialchars($a['role_title'] ?: 'مدير الإدارة') ?>: <?= htmlspecialchars($a['manager_name'] ?: 'غير محدد') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="cmc-actions">
                                    <a href="<?= htmlspecialchars($config['base_url']) ?>/administration/<?= (int) $a['id'] ?>" target="_blank" class="button button-secondary cmc-btn-visit">
                                        معاينة ↗
                                    </a>
                                    <button type="button" class="button button-primary cmc-btn-edit" onclick="toggleAdminEditor(<?= (int) $a['id'] ?>)">
                                        ✏️ تعديل البيانات
                                    </button>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/delete" onsubmit="return confirm('هل أنت متأكد من حذف هذه الإدارة نهائياً؟');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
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
                            <div class="cmc-edit-drawer" id="edit-admin-drawer-<?= (int) $a['id'] ?>" style="display: none;">
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/update" enctype="multipart/form-data" class="cmc-edit-form">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                    <input type="hidden" name="current_manager_photo" value="<?= htmlspecialchars((string) ($a['manager_photo'] ?? '')) ?>">

                                    <div class="drawer-header-bar">
                                        <h4>تعديل بيانات: <?= htmlspecialchars($a['name']) ?></h4>
                                        <button type="button" class="drawer-close-btn" onclick="toggleAdminEditor(<?= (int) $a['id'] ?>)">✕ إغلاق</button>
                                    </div>

                                    <div class="drawer-fields-grid">
                                        <label>
                                            <span>اسم الإدارة <strong style="color:#ef4444;">*</strong></span>
                                            <input type="text" name="name" value="<?= htmlspecialchars($a['name']) ?>" required>
                                        </label>
                                        <label>
                                            <span>التبعية القيادية العليا <strong style="color:#ef4444;">*</strong></span>
                                            <select name="supervisor_office" required>
                                                <?php foreach ($officeMeta as $oKey => $oInfo): ?>
                                                    <option value="<?= htmlspecialchars($oKey) ?>" <?= $supKey === $oKey ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($oInfo['badge']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>
                                        <label>
                                            <span>التبعية للعمادة (اختياري)</span>
                                            <select name="deanship_slug">
                                                <option value="">-- لا توجد --</option>
                                                <?php foreach (($deanships ?? []) as $d): ?>
                                                    <option value="<?= htmlspecialchars($d['slug']) ?>" <?= (isset($a['deanship_slug']) && $a['deanship_slug'] === $d['slug']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($d['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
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
                                        <button type="button" class="button button-secondary" onclick="toggleAdminEditor(<?= (int) $a['id'] ?>)">إلغاء</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: CREATE NEW CENTRAL ADMINISTRATION -->
            <div id="admins-view-create" class="colleges-tab-view" style="display: none;">
                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/administrations/create" enctype="multipart/form-data" class="create-college-form-wrapper">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                    <div class="cgc-header">
                        <h3>إضافة إدارة مركزية جديدة</h3>
                        <p>تُضاف هذه الإدارة لرئاسة الجامعة وتُربط مباشرة بأحد المناصب القيادية الثلاثة.</p>
                    </div>

                    <div class="builder-field-grid" style="margin-top: 1.5rem;">
                        <label>
                            <span>اسم الإدارة المركزية <strong style="color: #ef4444;">*</strong></span>
                            <input type="text" name="name" placeholder="مثال: إدارة الجودة والتقييم المؤسسي" required>
                        </label>
                        <label>
                            <span>التبعية القيادية العليا <strong style="color: #ef4444;">*</strong></span>
                            <select name="supervisor_office" required>
                                <?php foreach ($officeMeta as $oKey => $oInfo): ?>
                                    <option value="<?= htmlspecialchars($oKey) ?>"><?= htmlspecialchars($oInfo['badge']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <span>التبعية للعمادة (اختياري)</span>
                            <select name="deanship_slug">
                                <option value="">-- لا توجد --</option>
                                <?php foreach (($deanships ?? []) as $d): ?>
                                    <option value="<?= htmlspecialchars($d['slug']) ?>"><?= htmlspecialchars($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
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
                            <input type="text" name="location" placeholder="مبنى رئاسة الجامعة المركزي - أم درمان">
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
        function filterCentralAdmins(officeKey, btn) {
            document.querySelectorAll('.central-admin-card').forEach(card => {
                card.style.display = (officeKey === 'all' || card.dataset.office === officeKey) ? '' : 'none';
            });
        }
        </script>
