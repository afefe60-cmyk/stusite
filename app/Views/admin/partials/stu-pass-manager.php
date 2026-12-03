<?php
$stuPassStudents = $stuPassStudents ?? [];
$stuPassStats = $stuPassStats ?? ['total_students' => 0, 'active_students' => 0, 'active_cards' => 0, 'today_scans' => 0];
$stuPassLogs = $stuPassLogs ?? [];
$isSiteAdminView = ($user['role'] ?? '') === 'site_admin';
$allCollegesList = $colleges ?? ($siteData['colleges'] ?? []);
$statusMap = [
    'active' => 'مقيد (نشط)',
    'suspended' => 'موقوف',
    'graduated' => 'متخرج',
];
?>

<section class="admin-panel" id="stu-pass-manager" style="margin-top: 2rem;">
    <div class="admin-panel-head" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h2>🪪 إدارة بطاقات STU Pass والطلاب</h2>
            <span>إصدار، تجميد، استيراد جماعي (CSV)، ومتابعة التحقق عبر QR</span>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a class="button button-primary" href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/scanner" target="_blank">📷 فتح ماسح التحقق</a>
            <a class="button button-secondary" href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass" target="_blank">🪪 بوابة الطالب</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1.5rem;">
        <div style="background: #f8fafc; padding: 14px; border-radius: 10px; border: 1px solid #e2e8f0;">
            <small style="color: #64748b;">إجمالي الطلاب</small>
            <strong style="display: block; font-size: 1.4rem; color: #082B4C;"><?= (int) ($stuPassStats['total_students'] ?? 0) ?></strong>
        </div>
        <div style="background: #f0fdf4; padding: 14px; border-radius: 10px; border: 1px solid #bbf7d0;">
            <small style="color: #166534;">البطاقات السارية</small>
            <strong style="display: block; font-size: 1.4rem; color: #15803d;"><?= (int) ($stuPassStats['active_cards'] ?? 0) ?></strong>
        </div>
        <div style="background: #eff6ff; padding: 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
            <small style="color: #1e40af;">مسح اليوم</small>
            <strong style="display: block; font-size: 1.4rem; color: #1d4ed8;"><?= (int) ($stuPassStats['today_scans'] ?? 0) ?></strong>
        </div>
    </div>

    <!-- Add Single Student Form -->
    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/stu-pass/create" style="background: #f8fafc; padding: 16px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 1.25rem;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <strong style="display: block; margin-bottom: 10px;">+ تسجيل طالب وإصدار بطاقة STU Pass فورية</strong>
        <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px;">
            <label>الرقم الجامعي *
                <input type="text" name="student_number" placeholder="STU-2026-ALJ-0010" dir="ltr" required>
            </label>
            <label>الاسم الكامل (عربي) *
                <input type="text" name="full_name" placeholder="الاسم الرباعي" required>
            </label>
            <label>الاسم بالإنجليزية
                <input type="text" name="full_name_en" placeholder="Full Name in English" dir="ltr">
            </label>
            <?php if ($isSiteAdminView): ?>
                <label>الكلية *
                    <select name="college_slug" required>
                        <option value="">اختر الكلية...</option>
                        <?php foreach ($allCollegesList as $c): ?>
                            <option value="<?= htmlspecialchars((string) $c['slug']) ?>"><?= htmlspecialchars((string) $c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
            <label>القسم / التخصص
                <input type="text" name="department_name" placeholder="هندسة الاتصالات...">
            </label>
            <label>المستوى الدراسي
                <input type="text" name="academic_level" value="المستوى الأول">
            </label>
            <label>رمز المرور المبدئي (PIN)
                <input type="text" name="pin" value="123456" dir="ltr">
            </label>
            <label>صلاحية البطاقة حتى
                <input type="date" name="expires_at" value="<?= htmlspecialchars(date('Y-m-d', strtotime('+1 year'))) ?>" dir="ltr">
            </label>
        </div>
        <div class="form-actions" style="margin-top: 12px;">
            <button type="submit" class="button button-primary">إصدار البطاقة وحفظ الطالب</button>
        </div>
    </form>

    <!-- CSV Bulk Import -->
    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/stu-pass/import" enctype="multipart/form-data" style="background: #f8fafc; padding: 14px; border-radius: 12px; border: 1px dashed #cbd5e1; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <strong>📥 استيراد جماعي (CSV):</strong>
        <input type="file" name="csv_file" accept=".csv,.txt" required>
        <?php if ($isSiteAdminView): ?>
            <select name="default_college_slug" style="max-width: 220px;">
                <option value="">الكلية الافتراضية...</option>
                <?php foreach ($allCollegesList as $c): ?>
                    <option value="<?= htmlspecialchars((string) $c['slug']) ?>"><?= htmlspecialchars((string) $c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <button type="submit" class="button button-secondary">استيراد وإصدار البطاقات</button>
        <small style="color: #64748b; width: 100%;">الأعمدة بالترتيب: <code>student_number, full_name, full_name_en, department_name, academic_level, pin<?= $isSiteAdminView ? ', college_slug' : '' ?></code></small>
    </form>

    <!-- Students & Cards Table -->
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>الرقم الجامعي</th>
                    <th>الطالب والكلية</th>
                    <th>البطاقة</th>
                    <th>الحالة</th>
                    <th>إجراءات STU Pass</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stuPassStudents)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b; padding: 1.5rem;">لا يوجد طلاب مسجلون في STU Pass بعد.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($stuPassStudents as $stu): ?>
                        <?php $hasActiveCard = !empty($stu['active_card_code']); ?>
                        <tr>
                            <td><strong dir="ltr"><?= htmlspecialchars((string) $stu['student_number']) ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars((string) $stu['full_name']) ?></strong>
                                <small style="display: block; color: #64748b;">
                                    <?= htmlspecialchars((string) ($stu['college_name'] ?? $stu['college_slug'])) ?>
                                    <?= !empty($stu['department_name']) ? ' &bull; ' . htmlspecialchars((string) $stu['department_name']) : '' ?>
                                </small>
                            </td>
                            <td>
                                <?php if ($hasActiveCard): ?>
                                    <code dir="ltr" style="font-size: 0.78rem; background: #ecfdf5; color: #065f46; padding: 3px 7px; border-radius: 6px;"><?= htmlspecialchars((string) $stu['active_card_code']) ?></code>
                                <?php else: ?>
                                    <span class="status-badge" style="background: #fee2e2; color: #991b1b;">موقوفة</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/stu-pass/status" style="display: flex; gap: 4px; align-items: center;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="student_id" value="<?= (int) $stu['id'] ?>">
                                    <select name="enrollment_status" style="font-size: 0.8rem; padding: 4px 6px;">
                                        <?php foreach ($statusMap as $sKey => $sLbl): ?>
                                            <option value="<?= $sKey ?>" <?= ($stu['enrollment_status'] ?? 'active') === $sKey ? 'selected' : '' ?>><?= $sLbl ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="button button-secondary" style="padding: 4px 8px; font-size: 0.78rem;">حفظ</button>
                                </form>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/stu-pass/reissue" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="student_id" value="<?= (int) $stu['id'] ?>">
                                        <button type="submit" class="button button-secondary" style="padding: 4px 10px; font-size: 0.78rem;">🔄 تجديد QR</button>
                                    </form>
                                    <?php if ($hasActiveCard): ?>
                                        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/admin/stu-pass/revoke" onsubmit="return confirm('إيقاف بطاقة هذا الطالب؟');" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="student_id" value="<?= (int) $stu['id'] ?>">
                                            <button type="submit" class="button button-secondary button-danger" style="padding: 4px 10px; font-size: 0.78rem;">⛔ إيقاف</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
