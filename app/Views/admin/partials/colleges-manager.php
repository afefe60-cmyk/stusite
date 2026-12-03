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

