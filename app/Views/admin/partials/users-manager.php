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

