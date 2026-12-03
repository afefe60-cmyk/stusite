        <!-- Users Management Section -->
        <section class="builder-section admin-panel" id="users-manager" style="margin-top: 2rem;">
            <div class="builder-section-head">
                <div>
                    <span class="builder-block-type">User &amp; Account Access</span>
                    <h2>إدارة حسابات المشرفين ومنح الصلاحيات</h2>
                </div>
                <p>إضافة مستخدمين جدد، تعيين الأدوار (مدير عام، محرر كلية، مراقب مسح STU Pass)، تعديل الكلية التابعة، وتحديث كلمات المرور.</p>
            </div>

            <?php
            $roleOptions = [
                'college_editor' => '🎓 محرر كلية (إدارة الكلية وطلابها)',
                'stu_pass_scanner' => '🛡️ مراقب بوابة (ماسح STU Pass فقط)',
                'site_admin' => '👑 مدير الموقع العام (صلاحية كاملة)',
            ];
            $currentAdminId = (int) (($user['id'] ?? 0));
            ?>

            <!-- Add New User & Grant Permissions Form -->
            <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/users/create" class="create-college-form-wrapper" style="margin-bottom: 1.75rem; padding: 1.35rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 1rem;">
                    <div>
                        <h3 style="margin: 0 0 4px;">➕ إضافة مستخدم جديد ومنح الصلاحيات</h3>
                        <small style="color: #64748b;">اختر نوع الصلاحية والكلية المخصصة لهذا المستخدم قبل الحفظ.</small>
                    </div>
                </div>

                <div class="builder-field-grid">
                    <label>
                        <span>الاسم الكامل <strong style="color:#ef4444;">*</strong></span>
                        <input type="text" name="name" placeholder="مثال: د. أحمد محمد / مشرف المعمل" required>
                    </label>
                    <label>
                        <span>اسم الدخول (Username) <strong style="color:#ef4444;">*</strong></span>
                        <input type="text" name="username" placeholder="damazin_admin" dir="ltr" pattern="[a-zA-Z0-9._-]{3,50}" required>
                    </label>
                    <label>
                        <span>كلمة المرور المبدئية <strong style="color:#ef4444;">*</strong></span>
                        <input type="password" name="password" placeholder="6 أحرف على الأقل" minlength="6" required>
                    </label>
                    <label>
                        <span>الدور / الصلاحية <strong style="color:#ef4444;">*</strong></span>
                        <select name="role" id="new-user-role" required onchange="syncNewUserCollegeRequirement()">
                            <?php foreach ($roleOptions as $rKey => $rLabel): ?>
                                <option value="<?= htmlspecialchars($rKey) ?>"><?= htmlspecialchars($rLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label style="grid-column: span 2;">
                        <span>الكلية التابع لها (تُطلب لمحرر الكلية، واختيارية لمراقب البوابة)</span>
                        <select name="college_slug" id="new-user-college">
                            <option value="">🌐 المنظومة العامة (كافة الكليات)</option>
                            <?php foreach (($colleges ?? []) as $c): ?>
                                <option value="<?= htmlspecialchars((string) $c['slug']) ?>">
                                    🎓 <?= htmlspecialchars((string) $c['name']) ?> (<?= htmlspecialchars((string) $c['slug']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <div style="margin-top: 1rem;">
                    <button class="button button-primary" type="submit">✅ إنشاء المستخدم ومنح الصلاحية</button>
                </div>
            </form>

            <!-- Users Table -->
            <div class="admin-table-wrap">
                <table class="admin-table modern-user-table">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>اسم الدخول</th>
                            <th>الدور / الصلاحية والكلية</th>
                            <th>إعادة تعيين كلمة المرور</th>
                            <th>حذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($users ?? []) as $usr): ?>
                            <?php
                            $usrId = (int) ($usr['id'] ?? 0);
                            $usrRole = (string) ($usr['role'] ?? 'college_editor');
                            $usrCollege = (string) ($usr['college_slug'] ?? '');
                            $isSelf = ($usrId > 0 && $usrId === $currentAdminId);
                            ?>
                            <tr>
                                <td>
                                    <div class="table-user-cell">
                                        <div class="table-user-avatar"><?= mb_substr($usr['name'] ?? 'م', 0, 1, 'UTF-8') ?></div>
                                        <div>
                                            <strong><?= htmlspecialchars((string) ($usr['name'] ?? '')) ?></strong>
                                            <?php if ($isSelf): ?>
                                                <span style="display:inline-block;margin-inline-start:6px;padding:1px 7px;border-radius:999px;font-size:0.72rem;background:#dbeafe;color:#1e40af;font-weight:700;">أنت</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="username-code"><?= htmlspecialchars((string) ($usr['username'] ?? '')) ?></code></td>
                                <td style="min-width: 280px;">
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/users/update-role" style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="user_id" value="<?= $usrId ?>">
                                        <select name="role" style="font-size: 0.82rem; padding: 5px 8px; max-width: 210px;">
                                            <?php foreach ($roleOptions as $rKey => $rLabel): ?>
                                                <option value="<?= htmlspecialchars($rKey) ?>" <?= $usrRole === $rKey ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($rLabel) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <select name="college_slug" style="font-size: 0.82rem; padding: 5px 8px; max-width: 200px;">
                                            <option value="" <?= $usrCollege === '' ? 'selected' : '' ?>>🌐 المنظومة العامة</option>
                                            <?php foreach (($colleges ?? []) as $c): ?>
                                                <option value="<?= htmlspecialchars((string) $c['slug']) ?>" <?= $usrCollege === (string) $c['slug'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars((string) $c['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="button button-secondary btn-reset-save" type="submit">حفظ الصلاحية</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/users/reset-password" class="reset-pass-form">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="user_id" value="<?= $usrId ?>">
                                        <input type="password" name="new_password" placeholder="كلمة مرور جديدة" required class="reset-pass-input">
                                        <button class="button button-secondary btn-reset-save" type="submit">حفظ</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if (!$isSelf): ?>
                                        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/users/delete" onsubmit="return confirm('هل أنت متأكد من حذف حساب هذا المستخدم؟');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="user_id" value="<?= $usrId ?>">
                                            <button class="button button-danger" type="submit" style="padding: 6px 10px; font-size: 0.8rem;">🗑️ حذف</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #94a3b8; font-size: 0.8rem;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <script>
        function syncNewUserCollegeRequirement() {
            const roleEl = document.getElementById('new-user-role');
            const collegeEl = document.getElementById('new-user-college');
            if (!roleEl || !collegeEl) return;
            if (roleEl.value === 'site_admin') {
                collegeEl.value = '';
                collegeEl.required = false;
                collegeEl.disabled = true;
            } else if (roleEl.value === 'college_editor') {
                collegeEl.disabled = false;
                collegeEl.required = true;
            } else {
                collegeEl.disabled = false;
                collegeEl.required = false;
            }
        }
        syncNewUserCollegeRequirement();
        </script>
    </main>
</div>
