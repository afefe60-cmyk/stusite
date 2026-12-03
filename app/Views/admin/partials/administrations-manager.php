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

