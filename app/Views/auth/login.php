<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-wrap">
    <form class="auth-card" method="post" action="<?= htmlspecialchars($config['base_url']) ?>/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <span class="eyebrow"><?= htmlspecialchars(__t('بوابة الجامعة • النظام الإداري', 'STU Portal • Admin System')) ?></span>
        <h1><?= htmlspecialchars(__t('تسجيل الدخول', 'Sign In')) ?></h1>
        <p><?= htmlspecialchars(__t('تسجيل الدخول المخصص لمدير الموقع العام وعمداء ومحرري كليات جامعة السودان التقانية.', 'Dedicated portal login for STU site administrators, college deans, and editors.')) ?></p>
        <?php if (!empty($message)): ?><div class="flash success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="flash error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <label><?= htmlspecialchars(__t('اسم المستخدم', 'Username')) ?> <input type="text" name="username" required></label>
        <label><?= htmlspecialchars(__t('كلمة المرور', 'Password')) ?> <input type="password" name="password" required></label>
        <button class="button button-primary" type="submit"><?= htmlspecialchars(__t('دخول', 'Login')) ?></button>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
