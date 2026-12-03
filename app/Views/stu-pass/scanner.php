<?php
$checkpointLabels = [
    'campus_gate' => __t('بوابة الجامعة', 'Campus Gate'),
    'lab' => __t('معمل تخصصي', 'Specialized Lab'),
    'library' => __t('المكتبة', 'Library'),
    'exam_hall' => __t('قاعة الاختبارات', 'Exam Hall'),
];
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="editorial-stream-hero">
    <div class="stream-hero-container">
        <nav class="stream-breadcrumb" aria-label="<?= htmlspecialchars(__t('مسار التنقل', 'Breadcrumb')) ?>">
            <a href="<?= htmlspecialchars($config['base_url']) ?>/"><?= htmlspecialchars(__t('الرئيسية', 'Home')) ?></a>
            <span class="sep">/</span>
            <a href="<?= htmlspecialchars($config['base_url']) ?>/stu-pass">STU Pass</a>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars(__t('ماسح المشرفين', 'Staff Scanner')) ?></span>
        </nav>

        <div class="stream-hero-head">
            <span class="stream-kicker">📷 <?= htmlspecialchars(__t('بوابة مشرفي المعامل والاختبارات والمكتبات', 'Lab, Exam & Library Verification Desk')) ?></span>
            <h1 class="stream-title"><?= htmlspecialchars(__t('ماسح التحقق الفوري STU Pass', 'STU Pass Instant QR Scanner')) ?></h1>
            <p class="stream-subtitle"><?= htmlspecialchars(__t('امسح رمز QR عبر كاميرا الجهاز أو ابحث مباشرة بالرقم الجامعي للطالب.', 'Scan the QR code via camera or look up a student directly by University ID.')) ?></p>
        </div>
    </div>
</section>

<div class="editorial-stream-content">
    <div class="stream-content-container" style="max-width: 1080px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px;">
            <div class="stream-card" style="padding: 18px;">
                <small style="color: #64748b;"><?= htmlspecialchars(__t('إجمالي الطلاب', 'Total Students')) ?></small>
                <strong style="display: block; font-size: 1.6rem; color: #082B4C;"><?= (int) ($stats['total_students'] ?? 0) ?></strong>
            </div>
            <div class="stream-card" style="padding: 18px;">
                <small style="color: #64748b;"><?= htmlspecialchars(__t('البطاقات السارية', 'Active Cards')) ?></small>
                <strong style="display: block; font-size: 1.6rem; color: #059669;"><?= (int) ($stats['active_cards'] ?? 0) ?></strong>
            </div>
            <div class="stream-card" style="padding: 18px;">
                <small style="color: #64748b;"><?= htmlspecialchars(__t('عمليات التحقق اليوم', 'Today’s Scans')) ?></small>
                <strong style="display: block; font-size: 1.6rem; color: #0B5DAA;"><?= (int) ($stats['today_scans'] ?? 0) ?></strong>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; align-items: start;">
            <!-- Camera + Manual Lookup -->
            <div class="stream-card" style="padding: 24px;">
                <h2 style="margin-top: 0;"><?= htmlspecialchars(__t('مسح الكاميرا أو البحث اليدوي', 'Camera Scan or Manual Lookup')) ?></h2>

                <div style="margin-bottom: 18px; padding: 14px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; gap: 10px; margin-bottom: 10px; flex-wrap: wrap;">
                        <button type="button" id="stu-start-cam" class="button button-primary">📷 <?= htmlspecialchars(__t('تشغيل الكاميرا', 'Start Camera')) ?></button>
                        <button type="button" id="stu-stop-cam" class="button button-secondary" style="display: none;">⏹️ <?= htmlspecialchars(__t('إيقاف الكاميرا', 'Stop Camera')) ?></button>
                    </div>
                    <video id="stu-qr-video" playsinline style="width: 100%; border-radius: 10px; display: none; background: #000;"></video>
                    <p id="stu-cam-status" style="margin: 8px 0 0; font-size: 0.85rem; color: #64748b;">
                        <?= htmlspecialchars(__t('اضغط تشغيل الكاميرا لمسح رمز STU Pass تلقائياً.', 'Click Start Camera to scan a STU Pass QR code automatically.')) ?>
                    </p>
                </div>

                <form method="get" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/verify" style="display: grid; gap: 12px; margin-bottom: 16px;">
                    <label><?= htmlspecialchars(__t('البحث بالرقم الجامعي للطالب', 'Lookup by University ID')) ?>
                        <input type="text" name="student" placeholder="STU-2026-ALJ-0001" dir="ltr" required>
                    </label>
                    <button type="submit" class="button button-primary"><?= htmlspecialchars(__t('تحقق بالرقم الجامعي', 'Verify by ID')) ?></button>
                </form>

                <form method="get" action="<?= htmlspecialchars($config['base_url']) ?>/stu-pass/verify" style="display: grid; gap: 12px;">
                    <label><?= htmlspecialchars(__t('أو لصق رابط/رمز التحقق من قارئ الباركود', 'Or Paste QR URL / Token from Barcode Reader')) ?>
                        <input type="text" name="t" placeholder="https://.../stu-pass/verify?t=..." dir="ltr" required>
                    </label>
                    <button type="submit" class="button button-secondary"><?= htmlspecialchars(__t('فحص التوقيع المشفّر', 'Verify Token')) ?></button>
                </form>
            </div>

            <!-- Recent Scans Table -->
            <div class="stream-card" style="padding: 24px;">
                <h2 style="margin-top: 0;"><?= htmlspecialchars(__t('أحدث عمليات المسح', 'Recent Verification Activity')) ?></h2>
                <?php if (empty($recentLogs)): ?>
                    <p style="color: #64748b;"><?= htmlspecialchars(__t('لا توجد سجلات عبور مسجلة بعد.', 'No verification scans logged yet.')) ?></p>
                <?php else: ?>
                    <div style="display: grid; gap: 10px;">
                        <?php foreach ($recentLogs as $log): ?>
                            <?php $ok = ($log['result'] ?? '') === 'valid'; ?>
                            <div style="padding: 12px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <div>
                                    <strong style="display: block; font-size: 0.92rem;"><?= htmlspecialchars((string) $log['full_name']) ?></strong>
                                    <small style="color: #64748b;">
                                        <span dir="ltr"><?= htmlspecialchars((string) $log['student_number']) ?></span> &bull;
                                        <?= htmlspecialchars($checkpointLabels[$log['checkpoint_type'] ?? ''] ?? (string) ($log['checkpoint_type'] ?? '')) ?>
                                        <?= !empty($log['checkpoint_name']) ? '(' . htmlspecialchars((string) $log['checkpoint_name']) . ')' : '' ?>
                                    </small>
                                </div>
                                <span class="status-badge" style="background: <?= $ok ? '#dcfce7' : '#fee2e2' ?>; color: <?= $ok ? '#166534' : '#991b1b' ?>;">
                                    <?= $ok ? htmlspecialchars(__t('مقبول', 'Valid')) : htmlspecialchars(__t('مرفوض', 'Denied')) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startBtn = document.getElementById('stu-start-cam');
    const stopBtn = document.getElementById('stu-stop-cam');
    const video = document.getElementById('stu-qr-video');
    const statusEl = document.getElementById('stu-cam-status');
    let stream = null;
    let timer = null;

    async function stopCamera() {
        if (timer) { clearInterval(timer); timer = null; }
        if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
        video.style.display = 'none';
        stopBtn.style.display = 'none';
        startBtn.style.display = '';
    }

    startBtn?.addEventListener('click', async function () {
        if (!('BarcodeDetector' in window)) {
            statusEl.textContent = <?= json_encode(__t('متصفحك لا يدعم BarcodeDetector، يرجى استخدام البحث بالرقم الجامعي أو قارئ الباركود.', 'Your browser does not support native BarcodeDetector. Please use the ID lookup or barcode reader field below.')) ?>;
            return;
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
            video.srcObject = stream;
            await video.play();
            video.style.display = 'block';
            startBtn.style.display = 'none';
            stopBtn.style.display = '';
            statusEl.textContent = <?= json_encode(__t('وجّه الكاميرا نحو رمز QR لبطاقة STU Pass...', 'Point the camera at a STU Pass QR code...')) ?>;

            const detector = new BarcodeDetector({ formats: ['qr_code'] });
            timer = setInterval(async () => {
                if (video.readyState < 2) return;
                try {
                    const codes = await detector.detect(video);
                    if (codes.length > 0 && codes[0].rawValue) {
                        const raw = codes[0].rawValue;
                        await stopCamera();
                        window.location.href = <?= json_encode($config['base_url'] . '/stu-pass/verify?t=') ?> + encodeURIComponent(raw);
                    }
                } catch (_) {}
            }, 350);
        } catch (err) {
            statusEl.textContent = <?= json_encode(__t('تعذر الوصول إلى الكاميرا. تأكد من منح الإذن أو استخدم البحث اليدوي.', 'Unable to access camera. Check permissions or use manual lookup.')) ?>;
        }
    });

    stopBtn?.addEventListener('click', stopCamera);
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
