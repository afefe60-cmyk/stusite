<?php
$siteData = $siteData ?? [];
$siteSettings = $siteData['site_settings'] ?? [];
$footerLogoPath = __DIR__ . '/../../../public/assets/images/footer-logo.png';
$footerLogoUrl = $config['base_url'] . '/public/assets/images/footer-logo.png';
$defaultLogoPath = __DIR__ . '/../../../public/assets/images/logo.png';
$defaultLogoUrl = $config['base_url'] . '/public/assets/images/logo.png';
$footerHasLogo = is_file($footerLogoPath) || is_file($defaultLogoPath);
$resolvedFooterLogoUrl = is_file($footerLogoPath) ? $footerLogoUrl : $defaultLogoUrl;
?>
</main>

<footer class="slim-university-footer">
    <div class="suf-container">
        <div class="suf-main-row">
            <!-- Brand Column -->
            <div class="suf-brand-col">
                <a href="<?= htmlspecialchars($config['base_url']) ?>/" class="suf-brand-link">
                    <?php if ($footerHasLogo): ?>
                        <img src="<?= htmlspecialchars($resolvedFooterLogoUrl) ?>" alt="<?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?>" class="suf-logo">
                    <?php endif; ?>
                    <div class="suf-brand-text">
                        <strong class="suf-univ-name"><?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?></strong>
                        <span class="suf-univ-en"><?= htmlspecialchars($siteSettings['university_name_en'] ?? 'Sudan Technological University') ?></span>
                    </div>
                </a>
                <p class="suf-summary">
                    <?= htmlspecialchars($siteSettings['footer_about'] ?? 'صرح أكاديمي رائد في التعليم التقني والتطبيقي، يهدف إلى إعداد كوادر مؤهلة تسهم في التنمية المستدامة وبناء المستقبل عبر ولايات السودان.') ?>
                </p>
                <div class="suf-status-tag">
                    <span class="suf-status-dot"></span>
                    <span>مؤسسة جامعية حكومية معتمدة &bull; وزارة التعليم العالي</span>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="suf-nav-col">
                <h4 class="suf-heading">روابط سريعة</h4>
                <ul class="suf-link-list">
                    <li><a href="<?= htmlspecialchars($config['base_url']) ?>/">الصفحة الرئيسية</a></li>
                    <li><a href="<?= htmlspecialchars($config['base_url']) ?>/#colleges">كليات الجامعة والولايات</a></li>
                    <li><a href="<?= htmlspecialchars($config['base_url']) ?>/news">الأخبار والفعاليات الجامعية</a></li>
                    <li><a href="<?= htmlspecialchars($config['base_url']) ?>/articles">المقالات والبحوث التطبيقية</a></li>
                </ul>
            </div>

            <!-- Contact & Campuses -->
            <div class="suf-contact-col">
                <h4 class="suf-heading">المقر والتواصل</h4>
                <div class="suf-contact-details">
                    <div class="suf-contact-item">
                        <svg class="suf-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>جمهورية السودان - الخرطوم - أم درمان - شارع الإذاعة</span>
                    </div>
                    <div class="suf-contact-item">
                        <svg class="suf-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <a href="mailto:info@stu.edu.sd" class="suf-contact-link" dir="ltr">info@stu.edu.sd</a>
                    </div>
                    <div class="suf-contact-item">
                        <svg class="suf-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span class="suf-contact-link" dir="ltr">+249 183 712345</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sleek Bottom Line -->
        <div class="suf-bottom-line">
            <div class="suf-copyright">
                جميع الحقوق محفوظة &copy; <?= date('Y') ?> <?= htmlspecialchars($siteSettings['university_name_ar'] ?? 'جامعة السودان التقانية') ?>
            </div>
            <div class="suf-republic">
                جمهورية السودان &bull; وزارة التعليم العالي والبحث العلمي
            </div>
        </div>
    </div>
</footer>

<!-- ======================================================================= -->
<!-- RAFIQ AL-TALIB (رفيق الطالب - المساعد الذكي لجامعة السودان التقانية)   -->
<!-- ======================================================================= -->
<div id="rafiq-assistant-widget" class="rafiq-widget" data-base-url="<?= htmlspecialchars($config['base_url']) ?>">
    <!-- Floating Trigger Container (Circular Mascot + Interactive Hover Bubble) -->
    <div class="rafiq-trigger-wrap" id="rafiq-trigger-wrap">
        <div class="rafiq-hover-bubble" id="rafiq-hover-bubble" role="tooltip">
            <span class="rafiq-hover-title">أهلاً! أنا رفيق الطالب 👋</span>
            <span class="rafiq-hover-sub">اضغط هنا للاستفسار</span>
        </div>

        <button type="button" class="rafiq-mascot-btn" id="rafiq-trigger-btn" aria-label="فتح المساعد الذكي رفيق الطالب" aria-expanded="false">
            <div class="rafiq-mascot-circle">
                <img src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/rafiq-avatar.png" alt="رفيق الطالب" class="rafiq-mascot-img">
                <span class="rafiq-pulse-status" title="متصل الآن"></span>
            </div>
        </button>
    </div>

    <!-- Floating Chat Modal Box -->
    <div class="rafiq-chat-modal" id="rafiq-chat-modal" style="display: none;" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="rafiq-header-title">
        <!-- Header -->
        <div class="rafiq-modal-header">
            <div class="rafiq-header-brand">
                <div class="rafiq-header-icon">
                    <img src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/stu-emblem.png" alt="جامعة السودان التقانية" class="rafiq-header-emblem-img">
                </div>
                <div class="rafiq-header-text">
                    <h4 id="rafiq-header-title">رفيق الطالب</h4>
                    <small>المساعد الذكي للجامعة</small>
                </div>
            </div>
            <div class="rafiq-header-actions">
                <div class="rafiq-header-status">
                    <span class="rafiq-status-dot"></span>
                    <span class="rafiq-status-text">متصل</span>
                </div>
                <button type="button" class="rafiq-close-btn" id="rafiq-close-btn" aria-label="إغلاق نافذة المحادثة">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <!-- Green decorative accent divider curve -->
            <div class="rafiq-header-curve"></div>
        </div>

        <!-- Chat Conversation Body -->
        <div class="rafiq-modal-body" id="rafiq-chat-messages">
            <!-- Initial Welcome Message from Rafiq -->
            <div class="rafiq-msg rafiq-msg-bot">
                <div class="rafiq-msg-avatar">
                    <img src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/rafiq-avatar.png" alt="رفيق">
                </div>
                <div class="rafiq-msg-content">
                    <div class="rafiq-bubble">
                        <strong class="rafiq-bubble-greeting">أهلاً بك! 👋</strong>
                        <p>أنا <strong>رفيق الطالب</strong>، مساعدك الذكي في رحلتك الجامعية.</p>
                        <p>اسألني عن الكليات، القبول والتسجيل، الرسوم، الفروع، والخدمات الطلابية.</p>
                    </div>
                    <span class="rafiq-msg-time">الآن</span>
                </div>
            </div>

            <!-- WhatsApp Direct Support Banner -->
            <div class="rafiq-whatsapp-banner">
                <a href="https://wa.me/249183712345?text=<?= urlencode('السلام عليكم، استفسار بخصوص جامعة السودان التقانية') ?>" target="_blank" rel="noopener noreferrer" class="rafiq-whatsapp-link" title="تواصل مباشرة عبر واتساب">
                    <div class="rafiq-whatsapp-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 20.15C10.57 20.15 9.12 19.75 7.85 19L7.55 18.82L4.44 19.64L5.27 16.61L5.07 16.3C4.24 14.98 3.81 13.46 3.81 11.91C3.81 7.37 7.5 3.68 12.04 3.68C14.25 3.68 16.31 4.54 17.87 6.11C19.43 7.67 20.28 9.74 20.28 11.92C20.28 16.46 16.59 20.15 12.05 20.15ZM16.56 14.34C16.31 14.21 15.09 13.61 14.86 13.53C14.64 13.44 14.47 13.4 14.31 13.65C14.14 13.9 13.67 14.46 13.52 14.63C13.38 14.79 13.23 14.82 12.98 14.69C12.73 14.57 11.93 14.3 10.98 13.46C10.24 12.8 9.74 11.99 9.6 11.74C9.45 11.49 9.58 11.36 9.71 11.23C9.82 11.12 9.96 10.94 10.08 10.8C10.2 10.65 10.25 10.55 10.33 10.39C10.41 10.22 10.37 10.08 10.31 9.95C10.25 9.83 9.75 8.6 9.55 8.09C9.35 7.6 9.14 7.66 8.98 7.65H8.5C8.33 7.65 8.06 7.71 7.84 7.96C7.61 8.21 6.97 8.81 6.97 10.02C6.97 11.23 7.86 12.4 7.98 12.56C8.11 12.73 9.72 15.22 12.19 16.29C12.78 16.54 13.24 16.7 13.59 16.81C14.18 17 14.72 16.97 15.15 16.91C15.63 16.84 16.62 16.31 16.82 15.73C17.03 15.15 17.03 14.66 16.97 14.56C16.9 14.45 16.75 14.38 16.56 14.34Z"/>
                        </svg>
                    </div>
                    <div class="rafiq-whatsapp-info">
                        <strong>مكتب القبول والتسجيل المباشر</strong>
                        <span>تواصل عبر واتساب: +249 183 712345</span>
                    </div>
                    <span class="rafiq-whatsapp-badge">راسلنا الآن</span>
                </a>
            </div>

            <!-- Quick Service Buttons (Upgraded with STU Academy & University Services) -->
            <div class="rafiq-quick-prompts" id="rafiq-quick-prompts">
                <div class="rafiq-prompts-grid">
                    <button type="button" class="rafiq-prompt-btn" data-query="الكليات والتخصصات">
                        <span class="rafiq-btn-text">الكليات والتخصصات</span>
                        <span class="rafiq-btn-icon">🎓</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn" data-query="الاختبارات والنتائج">
                        <span class="rafiq-btn-text">الاختبارات والنتائج</span>
                        <span class="rafiq-btn-icon">📝</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn" data-query="التعليم الإلكتروني">
                        <span class="rafiq-btn-text">التعليم الإلكتروني</span>
                        <span class="rafiq-btn-icon">💻</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn" data-query="بطاقة STU Pass">
                        <span class="rafiq-btn-text">بطاقة STU Pass</span>
                        <span class="rafiq-btn-icon">🪪</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn" data-query="القبول والتسجيل">
                        <span class="rafiq-btn-text">القبول والتسجيل</span>
                        <span class="rafiq-btn-icon">📋</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn" data-query="الرسوم والدفع الإلكتروني">
                        <span class="rafiq-btn-text">الرسوم وبنكك</span>
                        <span class="rafiq-btn-icon">🪙</span>
                    </button>
                    <button type="button" class="rafiq-prompt-btn rafiq-prompt-full" data-query="العمادات والإدارات ومواقع الفروع">
                        <span class="rafiq-btn-text">العمادات والإدارات ومواقع الفروع</span>
                        <span class="rafiq-btn-icon">🏛️</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer Input Form -->
        <form class="rafiq-modal-footer" id="rafiq-chat-form">
            <div class="rafiq-input-wrap">
                <input type="text" id="rafiq-user-input" class="rafiq-input" placeholder="اكتب استفسارك هنا..." autocomplete="off" required>
                <button type="submit" class="rafiq-send-btn" id="rafiq-send-btn" aria-label="إرسال الاستفسار">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<?php $rafiqJsPath = __DIR__ . '/../../../public/assets/js/rafiq.js'; ?>
<?php $rafiqJsVersion = is_file($rafiqJsPath) ? (string) filemtime($rafiqJsPath) : '1'; ?>
<script src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/js/rafiq.js?v=<?= urlencode($rafiqJsVersion) ?>"></script>

</body>
</html>
