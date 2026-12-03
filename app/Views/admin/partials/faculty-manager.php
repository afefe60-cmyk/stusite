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

