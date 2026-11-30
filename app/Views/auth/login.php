<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-wrap">
    <form class="auth-card" method="post" action="<?= htmlspecialchars($config['base_url']) ?>/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <span class="eyebrow">بوابة الجامعة &bull; النظام الإداري</span>
        <h1>تسجيل الدخول</h1>
        <p>تسجيل الدخول المخصص لمدير الموقع العام وعمداء ومحرري كليات جامعة السودان التقانية.</p>
        <?php if (!empty($message)): ?><div class="flash success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="flash error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <label>اسم المستخدم <input type="text" name="username" required></label>
        <label>كلمة المرور <input type="password" name="password" required></label>
        <button class="button button-primary" type="submit">دخول</button>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
