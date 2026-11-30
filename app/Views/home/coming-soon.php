<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جامعة السودان التقانية | البوابة الإلكترونية قيد التدشين</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800;900&family=Readex+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #082B4C;
            --primary-dark: #04172a;
            --tech-blue: #0B5DAA;
            --emerald: #00B86B;
            --emerald-glow: rgba(0, 184, 107, 0.4);
            --gold-accent: #E5A823;
            --text-light: #F8FAFC;
            --text-muted: #94A3B8;
            --card-bg: rgba(8, 43, 76, 0.55);
            --card-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Alexandria', 'Readex Pro', system-ui, -apple-system, sans-serif;
            background-color: var(--primary-dark);
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(11, 93, 170, 0.25) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(0, 184, 107, 0.15) 0%, transparent 50%),
                linear-gradient(180deg, #04172a 0%, #082B4C 100%);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 2.5rem 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle background grid pattern */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 1;
        }

        .cs-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 860px;
            text-align: center;
            margin: auto;
        }

        /* University Emblem Branding */
        .cs-brand {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .cs-logo-wrap {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #ffffff;
            padding: 6px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4), 0 0 0 3px rgba(0, 184, 107, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cs-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .cs-university-titles {
            text-align: center;
        }

        .cs-uni-name-ar {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .cs-uni-name-en {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* Live Status Badge */
        .cs-live-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            border-radius: 999px;
            background: rgba(0, 184, 107, 0.12);
            border: 1px solid rgba(0, 184, 107, 0.35);
            font-size: 0.92rem;
            font-weight: 600;
            color: #2ae895;
            margin-bottom: 1.75rem;
            box-shadow: 0 4px 20px rgba(0, 184, 107, 0.15);
            animation: fadeIn 1s ease-out;
        }

        .cs-pulse-dot {
            width: 10px;
            height: 10px;
            background-color: var(--emerald);
            border-radius: 50%;
            position: relative;
        }

        .cs-pulse-dot::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background-color: var(--emerald);
            animation: pulseWave 1.8s infinite ease-out;
        }

        @keyframes pulseWave {
            0% { transform: scale(0.6); opacity: 1; }
            100% { transform: scale(2.2); opacity: 0; }
        }

        /* Main Headlines */
        .cs-headline {
            font-size: 2.35rem;
            font-weight: 900;
            line-height: 1.35;
            color: #ffffff;
            margin-bottom: 1.25rem;
            letter-spacing: -0.5px;
            animation: fadeInUp 0.9s ease-out;
        }

        .cs-lead {
            font-size: 1.15rem;
            line-height: 1.8;
            color: #cbd5e1;
            font-weight: 400;
            max-width: 680px;
            margin: 0 auto 2.5rem;
            animation: fadeInUp 1s ease-out;
        }

        /* Contact & Direct Support Box */
        .cs-contact-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 2rem 2.5rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            animation: fadeInUp 1.1s ease-out;
        }

        .cs-whatsapp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: linear-gradient(135deg, #00B86B 0%, #009657 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-size: 1.08rem;
            font-weight: 700;
            box-shadow: 0 8px 24px rgba(0, 184, 107, 0.35);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-bottom: 2rem;
            width: 100%;
            max-width: 440px;
        }

        .cs-whatsapp-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 184, 107, 0.5);
            color: #ffffff;
        }

        .cs-whatsapp-btn svg {
            width: 24px;
            height: 24px;
            fill: currentColor;
            flex-shrink: 0;
        }

        /* Contact Channels Grid */
        .cs-channels-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 1.75rem;
        }

        .cs-channel-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
        }

        .cs-channel-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(11, 93, 170, 0.25);
            border: 1px solid rgba(11, 93, 170, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
        }

        .cs-channel-icon svg {
            width: 20px;
            height: 20px;
        }

        .cs-channel-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .cs-channel-val {
            font-size: 0.92rem;
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            direction: ltr;
            transition: color 0.2s ease;
        }

        .cs-channel-val:hover {
            color: #2ae895;
        }

        .cs-channel-val.rtl-text {
            direction: rtl;
        }

        /* Footer */
        .cs-footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding-top: 2rem;
            font-size: 0.84rem;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .cs-login-link {
            color: rgba(255, 255, 255, 0.25);
            text-decoration: none;
            font-size: 0.76rem;
            transition: color 0.2s;
        }

        .cs-login-link:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .cs-headline {
                font-size: 1.75rem;
            }
            .cs-lead {
                font-size: 1rem;
            }
            .cs-contact-card {
                padding: 1.5rem 1.25rem;
            }
            .cs-channels-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .cs-whatsapp-btn {
                font-size: 0.98rem;
                padding: 12px 20px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="cs-container">
        <!-- University Branding -->
        <header class="cs-brand">
            <div class="cs-logo-wrap">
                <img src="<?= htmlspecialchars($config['base_url']) ?>/public/assets/images/stu-emblem.png" alt="شعار جامعة السودان التقانية">
            </div>
            <div class="cs-university-titles">
                <h2 class="cs-uni-name-ar">جامعة السودان التقانية</h2>
                <p class="cs-uni-name-en">Sudan Technological University</p>
            </div>
        </header>

        <!-- Live Status Badge (مؤشر تفاعلي للحالة) -->
        <div>
            <div class="cs-live-badge">
                <span class="cs-pulse-dot"></span>
                <span>مرحلة التجهيز والتدشين النهائي جارية الآن</span>
            </div>
        </div>

        <!-- Main Heading & Subtitle -->
        <h1 class="cs-headline">الصرح التقاني الرائد في السودان يتهيأ لإطلاقه الرقمي الجديد</h1>
        <p class="cs-lead">نعمل حالياً على تهيئة البوابة الإلكترونية الموحدة لجامعة السودان التقانية</p>

        <!-- Contact & Direct Inquiry Card -->
        <div class="cs-contact-card">
            <!-- WhatsApp Direct Button -->
            <a href="https://wa.me/249183712345?text=<?= urlencode('السلام عليكم، استفسار بخصوص جامعة السودان التقانية ومكتب القبول والتسجيل') ?>" target="_blank" rel="noopener noreferrer" class="cs-whatsapp-btn">
                <svg viewBox="0 0 24 24">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 20.15C10.57 20.15 9.12 19.75 7.85 19L7.55 18.82L4.44 19.64L5.27 16.61L5.07 16.3C4.24 14.98 3.81 13.46 3.81 11.91C3.81 7.37 7.5 3.68 12.04 3.68C14.25 3.68 16.31 4.54 17.87 6.11C19.43 7.67 20.28 9.74 20.28 11.92C20.28 16.46 16.59 20.15 12.05 20.15ZM16.56 14.34C16.31 14.21 15.09 13.61 14.86 13.53C14.64 13.44 14.47 13.4 14.31 13.65C14.14 13.9 13.67 14.46 13.52 14.63C13.38 14.79 13.23 14.82 12.98 14.69C12.73 14.57 11.93 14.3 10.98 13.46C10.24 12.8 9.74 11.99 9.6 11.74C9.45 11.49 9.58 11.36 9.71 11.23C9.82 11.12 9.96 10.94 10.08 10.8C10.2 10.65 10.25 10.55 10.33 10.39C10.41 10.22 10.37 10.08 10.31 9.95C10.25 9.83 9.75 8.6 9.55 8.09C9.35 7.6 9.14 7.66 8.98 7.65H8.5C8.33 7.65 8.06 7.71 7.84 7.96C7.61 8.21 6.97 8.81 6.97 10.02C6.97 11.23 7.86 12.4 7.98 12.56C8.11 12.73 9.72 15.22 12.19 16.29C12.78 16.54 13.24 16.7 13.59 16.81C14.18 17 14.72 16.97 15.15 16.91C15.63 16.84 16.62 16.31 16.82 15.73C17.03 15.15 17.03 14.66 16.97 14.56C16.9 14.45 16.75 14.38 16.56 14.34Z"/>
                </svg>
                <span>مكتب القبول والتسجيل والاستفسارات</span>
            </a>

            <!-- Official Channels Info -->
            <div class="cs-channels-grid">
                <!-- Email -->
                <div class="cs-channel-item">
                    <div class="cs-channel-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <span class="cs-channel-label">البريد الإلكتروني الجامعي</span>
                    <a href="mailto:info@stu.edu.sd" class="cs-channel-val">info@stu.edu.sd</a>
                </div>

                <!-- Phone -->
                <div class="cs-channel-item">
                    <div class="cs-channel-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <span class="cs-channel-label">هاتف الاستفسار</span>
                    <a href="tel:+249183712345" class="cs-channel-val">+249 183 712345</a>
                </div>

                <!-- Location -->
                <div class="cs-channel-item">
                    <div class="cs-channel-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <span class="cs-channel-label">المقر الرئيسي</span>
                    <span class="cs-channel-val rtl-text">الخرطوم - أم درمان - شارع الإذاعة</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="cs-footer">
        <p>&copy; <?= date('Y') ?> جميع الحقوق محفوظة لجامعة السودان التقانية</p>
        <a href="<?= htmlspecialchars($config['base_url']) ?>/login" class="cs-login-link" title="بوابة المشرفين">تسجيل دخول المشرفين</a>
    </footer>

</body>
</html>
