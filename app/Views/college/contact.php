<?php
$college = $college ?? [];
$slug = (string) ($college['slug'] ?? '');
$name = Lang::collegeName($slug, (string) ($college['name'] ?? ''));
$state = Lang::term((string) ($college['state'] ?? 'ولاية الخرطوم'));
$city = Lang::term((string) ($college['city'] ?? 'الخرطوم'));
$address = Lang::term((string) ($college['address'] ?? 'مقر الكلية'));
$email = (string) ($college['email'] ?? 'info@stu.edu.sd');
$phone = (string) ($college['phone'] ?? '+249 183 000000');
$dean = Lang::personName((string) ($college['dean'] ?? ''));
$collegeUrl = $config['base_url'] . '/college/' . urlencode($slug);
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="college-contact-wrapper">
    <!-- Top banner / Hero -->
    <section class="college-contact-hero">
        <div class="college-contact-container">
            <nav class="college-hero-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
                <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('بوابة الجامعة', 'University Portal')) ?></a>
                <span class="sep">/</span>
                <a href="<?= htmlspecialchars($collegeUrl) ?>"><?= htmlspecialchars($name) ?></a>
                <span class="sep">/</span>
                <span class="current"><?= htmlspecialchars(__t('اتصل بالكلية', 'Contact College')) ?></span>
            </nav>

            <div class="contact-hero-content">
                <div class="state-pill-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span><?= htmlspecialchars($state) ?> &bull; <?= htmlspecialchars($city) ?></span>
                </div>
                <h1 class="contact-hero-title"><?= htmlspecialchars(__t('تواصل مع ', 'Contact ')) . htmlspecialchars($name) ?></h1>
                <p class="contact-hero-sub">
                    <?= htmlspecialchars(__t('يسعدنا استقبال استفسارات الطلاب والباحثين والمراجعين عبر قنوات التواصل المباشرة الخاصة بمقر الكلية في ', 'We welcome student, researcher, and visitor inquiries through our direct channels at our campus in ')) . htmlspecialchars($state) ?>.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="college-contact-main-section">
        <div class="college-contact-container">

            <?php if (!empty($successMessage)): ?>
                <div class="alert-box alert-success" style="margin-bottom: 24px; padding: 16px 20px; border-radius: 12px; background: #ecfdf5; border: 1px solid #10b981; color: #065f46; display: flex; align-items: center; gap: 12px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <div>
                        <strong style="display: block; font-size: 1.05rem;"><?= htmlspecialchars(__t('تم إرسال الرسالة بنجاح!', 'Message Sent Successfully!')) ?></strong>
                        <span><?= htmlspecialchars($successMessage) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMessage)): ?>
                <div class="alert-box alert-error" style="margin-bottom: 24px; padding: 16px 20px; border-radius: 12px; background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; display: flex; align-items: center; gap: 12px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <div>
                        <strong style="display: block; font-size: 1.05rem;"><?= htmlspecialchars(__t('تنبيه:', 'Notice:')) ?></strong>
                        <span><?= htmlspecialchars($errorMessage) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="college-contact-grid">
                <!-- Direct Inquiry Form -->
                <div class="contact-form-card">
                    <div class="contact-card-header">
                        <h2><?= htmlspecialchars(__t('إرسال استفسار أو طلب إلى عمادة الكلية', 'Send an Inquiry to College Administration')) ?></h2>
                        <p><?= htmlspecialchars(__t('املأ النموذج أدناه لتوجيه رسالتك مباشرة إلى إدارة الكلية وشؤون الطلاب.', 'Fill out the form below to route your message directly to the college office and student affairs.')) ?></p>
                    </div>

                    <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/college/<?= urlencode($slug) ?>/contact" class="college-inquiry-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                        <div class="form-row">
                            <div class="form-field">
                                <label for="sender_name"><?= htmlspecialchars(__t('الاسم بالكامل', 'Full Name')) ?> <span class="req">*</span></label>
                                <input type="text" id="sender_name" name="name" placeholder="<?= htmlspecialchars(__t('مثال: أحمد محمد عثمان', 'e.g. Ahmed Mohammed')) ?>" required>
                            </div>

                            <div class="form-field">
                                <label for="sender_email"><?= htmlspecialchars(__t('البريد الإلكتروني', 'Email Address')) ?> <span class="req">*</span></label>
                                <input type="email" id="sender_email" name="email" placeholder="example@email.com" required>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="inquiry_subject"><?= htmlspecialchars(__t('موضوع الاستفسار', 'Subject')) ?> <span class="req">*</span></label>
                            <input type="text" id="inquiry_subject" name="subject" placeholder="<?= htmlspecialchars(__t('مثال: استفسار عن شروط القبول والتسجيل، الشهادات...', 'e.g. Admissions, certificates, programs...')) ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="inquiry_message"><?= htmlspecialchars(__t('نص الرسالة / الاستفسار', 'Message')) ?> <span class="req">*</span></label>
                            <textarea id="inquiry_message" name="message" rows="5" placeholder="<?= htmlspecialchars(__t('اكتب تفاصيل استفسارك أو طلبك هنا...', 'Write your inquiry details here...')) ?>" required></textarea>
                        </div>

                        <div class="form-action-strip">
                            <button type="submit" class="button button-primary inquiry-submit-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                                <span><?= htmlspecialchars(__t('إرسال الاستفسار الآن', 'Send Inquiry Now')) ?></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Contact & Campus Directory Info -->
                <div class="contact-info-column">
                    <!-- College Identity Box -->
                    <div class="contact-info-box">
                        <h3><?= htmlspecialchars(__t('بيانات مقر الكلية', 'Campus Contact Details')) ?></h3>
                        <ul class="campus-info-list">
                            <li>
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </div>
                                <div class="info-body">
                                    <span class="info-label"><?= htmlspecialchars(__t('الموقع الجغرافي والولاية:', 'Location & State:')) ?></span>
                                    <strong class="info-val"><?= htmlspecialchars($state) ?> &bull; <?= htmlspecialchars($city) ?></strong>
                                    <span class="info-sub"><?= htmlspecialchars($address) ?></span>
                                </div>
                            </li>

                            <li>
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </div>
                                <div class="info-body">
                                    <span class="info-label"><?= htmlspecialchars(__t('البريد الإلكتروني الرسمي للكلية:', 'Official College Email:')) ?></span>
                                    <strong class="info-val" dir="ltr"><a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></strong>
                                </div>
                            </li>

                            <li>
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                </div>
                                <div class="info-body">
                                    <span class="info-label"><?= htmlspecialchars(__t('الهاتف المباشر للكلية:', 'Direct Phone:')) ?></span>
                                    <strong class="info-val" dir="ltr"><a href="tel:<?= htmlspecialchars($phone) ?>"><?= htmlspecialchars($phone) ?></a></strong>
                                </div>
                            </li>

                            <?php if (!empty($dean)): ?>
                                <li>
                                    <div class="info-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    </div>
                                    <div class="info-body">
                                        <span class="info-label"><?= htmlspecialchars(__t('عميد الكلية:', 'Dean:')) ?></span>
                                        <strong class="info-val"><?= htmlspecialchars($dean) ?></strong>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Campus Working Hours & Navigation Back -->
                    <div class="contact-info-box working-hours-box">
                        <h3><?= htmlspecialchars(__t('ساعات استقبال المراجعين', 'Office Hours')) ?></h3>
                        <div class="hours-row">
                            <span><?= htmlspecialchars(__t('الأحد - الخميس:', 'Sunday - Thursday:')) ?></span>
                            <strong><?= htmlspecialchars(__t('8:00 صباحاً - 3:30 عصراً', '8:00 AM - 3:30 PM')) ?></strong>
                        </div>
                        <div class="hours-row">
                            <span><?= htmlspecialchars(__t('الجمعة والسبت:', 'Friday & Saturday:')) ?></span>
                            <span class="badge-closed"><?= htmlspecialchars(__t('عطلة رسمية', 'Closed')) ?></span>
                        </div>
                        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 16px 0;">
                        <div class="box-quick-links">
                            <a href="<?= htmlspecialchars($collegeUrl) ?>" class="quick-link-btn">
                                <?= htmlspecialchars(__t('← العودة لصفحة الكلية الرئيسية', '← Back to College Home')) ?>
                            </a>
                            <a href="<?= htmlspecialchars($config['base_url']) ?>/" class="quick-link-btn btn-outline">
                                🏛️ <?= htmlspecialchars(__t('الانتقال لبوابة الجامعة', 'University Portal')) ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $jsPath = __DIR__ . '/../../../public/assets/js/app.js'; ?>
<?php $jsVersion = is_file($jsPath) ? (string) filemtime($jsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/app.js?v=<?= urlencode($jsVersion) ?>"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
