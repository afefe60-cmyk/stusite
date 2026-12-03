        <!-- General Settings Form (Branding, Slider, Tabs, Navigation) -->
        <form method="post" action="<?= htmlspecialchars($config['base_url']) ?>/site-admin/settings/update" class="builder-editor-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="builder-layout">
                <div class="builder-canvas">
                    <!-- Branding Section -->
                    <section class="builder-section admin-panel" id="branding">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Global Identity</span>
                                <h2>الهوية العامة للموقع</h2>
                            </div>
                            <p>المعلومات الرسمية والأساسية التي تظهر في رأس الصفحة (Header) وتذييلها (Footer).</p>
                        </div>

                        <div class="builder-field-grid">
                            <label>
                                <span>اسم الجامعة بالعربية</span>
                                <input type="text" name="university_name_ar" value="<?= htmlspecialchars($siteSettings['university_name_ar'] ?? '') ?>" required>
                            </label>
                            <label>
                                <span>اسم الجامعة بالإنجليزية</span>
                                <input type="text" name="university_name_en" value="<?= htmlspecialchars($siteSettings['university_name_en'] ?? '') ?>" required>
                            </label>
                        </div>

                        <label>
                            <span>عنوان واجهة الهيرو الرئيسية</span>
                            <input type="text" name="hero_title" value="<?= htmlspecialchars($hero['title'] ?? '') ?>" required>
                        </label>

                        <label>
                            <span>الوصف والرسالة في واجهة الهيرو</span>
                            <textarea name="hero_subtitle" rows="3" required><?= htmlspecialchars($hero['subtitle'] ?? '') ?></textarea>
                        </label>

                        <div class="builder-field-grid">
                            <label>
                                <span>النبذة المؤسسية في الفوتر</span>
                                <textarea name="footer_about" rows="3" required><?= htmlspecialchars($siteSettings['footer_about'] ?? '') ?></textarea>
                            </label>
                            <label>
                                <span>بيانات المقر الرئيسي والاتصال في الفوتر</span>
                                <textarea name="footer_next_step" rows="3" required><?= htmlspecialchars($siteSettings['footer_next_step'] ?? '') ?></textarea>
                            </label>
                        </div>
                    </section>

                    <!-- Hero Slider Section -->
                    <section class="builder-section admin-panel" id="hero">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Hero Slides</span>
                                <h2>محرر شرائح الواجهة الرئيسية</h2>
                            </div>
                            <p>تخصيص صور وعناوين الشرائح التفاعلية المعروضة في الصفحة الرئيسية.</p>
                        </div>

                        <div class="builder-slide-stack">
                            <?php foreach ($slides as $index => $slide): ?>
                                <article class="builder-slide-card">
                                    <div class="builder-slide-label">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="slide-num-badge"><?= $index + 1 ?></span>
                                            <strong>الشريحة <?= $index + 1 ?></strong>
                                        </div>
                                        <span>Slide <?= $index + 1 ?></span>
                                    </div>
                                    <label>
                                        <span>رابط الصورة</span>
                                        <input type="url" name="slide_<?= $index + 1 ?>_image" value="<?= htmlspecialchars($slide['image']) ?>" required placeholder="https://... أو /StuSite/public/assets/images/...">
                                    </label>
                                    <label>
                                        <span>عنوان الشريحة</span>
                                        <input type="text" name="slide_<?= $index + 1 ?>_title" value="<?= htmlspecialchars($slide['title']) ?>" required>
                                    </label>
                                    <label>
                                        <span>وصف الشريحة</span>
                                        <textarea name="slide_<?= $index + 1 ?>_caption" rows="2" required><?= htmlspecialchars($slide['caption']) ?></textarea>
                                    </label>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- About Tabs Section -->
                    <section class="builder-section admin-panel" id="about-tabs">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Institutional Overview</span>
                                <h2>تبويبات عن الجامعة (الرؤية، الرسالة، الأهداف)</h2>
                            </div>
                            <p>تحرير النصوص التأسيسية التي تعرض ضمن قسم "عن الجامعة" في الصفحة الرئيسية.</p>
                        </div>

                        <div class="builder-tab-stack">
                            <label class="builder-text-card">
                                <span class="tab-card-header">👁️ الرؤية (Vision)</span>
                                <textarea name="vision_content" rows="4" required><?= htmlspecialchars($aboutTabs[0]['content'] ?? '') ?></textarea>
                            </label>
                            <label class="builder-text-card">
                                <span class="tab-card-header">🎯 الرسالة (Mission)</span>
                                <textarea name="mission_content" rows="4" required><?= htmlspecialchars($aboutTabs[1]['content'] ?? '') ?></textarea>
                            </label>
                            <label class="builder-text-card">
                                <span class="tab-card-header">🏁 الأهداف (Goals)</span>
                                <textarea name="goals_content" rows="4" required><?= htmlspecialchars($aboutTabs[2]['content'] ?? '') ?></textarea>
                            </label>
                        </div>
                    </section>

                    <!-- Navigation Links Section -->
                    <section class="builder-section admin-panel" id="navigation">
                        <div class="builder-section-head">
                            <div>
                                <span class="builder-block-type">Header Navigator</span>
                                <h2>تحرير روابط القائمة العلوية الرئيسية</h2>
                            </div>
                            <p>تخصيص الروابط الأساسية الظاهرة في شريط التنقل العلوي للزوار.</p>
                        </div>

                        <div class="builder-nav-grid-modern">
                            <?php for ($index = 0; $index < 8; $index++): ?>
                                <div class="builder-nav-card">
                                    <div class="nav-card-badge">الرابط <?= $index + 1 ?></div>
                                    <label>
                                        <span>النص الظاهر</span>
                                        <input type="text" name="nav_<?= $index + 1 ?>_label" value="<?= htmlspecialchars($navLinks[$index]['label'] ?? '') ?>" placeholder="مثال: الأخبار">
                                    </label>
                                    <label>
                                        <span>مسار الرابط (URL)</span>
                                        <input type="text" name="nav_<?= $index + 1 ?>_url" value="<?= htmlspecialchars($navLinks[$index]['url'] ?? '') ?>" placeholder="/StuSite/news">
                                    </label>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </section>
                </div>

                <!-- Sticky Actions & Summary Sidebar -->
                <aside class="builder-inspector">
                    <section class="admin-panel builder-side-card">
                        <div class="builder-section-head compact">
                            <div>
                                <span class="builder-block-type">Save & Apply</span>
                                <h2>حفظ التغييرات</h2>
                            </div>
                        </div>
                        <p style="font-size: 0.9rem; color: #64748b; line-height: 1.6;">عند الضغط على حفظ، سيتم تطبيق جميع التعديلات أعلاه فوراً على الواجهة العامة للموقع.</p>
                        <div class="form-actions" style="margin-top: 14px;">
                            <button class="button button-primary" type="submit" style="width: 100%; justify-content: center; padding: 12px; font-size: 1rem;">
                                💾 حفظ إعدادات الموقع
                            </button>
                        </div>
                    </section>

                    <section class="admin-panel builder-side-card">
                        <div class="builder-section-head compact">
                            <div>
                                <span class="builder-block-type">Architecture</span>
                                <h2>توزيع الصلاحيات</h2>
                            </div>
                        </div>
                        <div class="admin-preview-card" style="font-size: 0.88rem; line-height: 1.6;">
                            <strong style="color: #0284c7; display: block; margin-bottom: 4px;">👑 الإدارة المركزية (هذه اللوحة):</strong>
                            <p style="margin-bottom: 12px; color: #475569;">تدير الهوية العامة، السلايدر، الروابط، إنشاء وتعديل وحذف الكليات، وإدارة كلمات مرور المشرفين.</p>
                            
                            <strong style="color: #10b981; display: block; margin-bottom: 4px;">🎓 إدارة الكلية (محرر الكلية):</strong>
                            <p style="margin: 0; color: #475569;">يدير الأقسام الأكاديمية والمنشورات والفعاليات واستفسارات المراجعين الخاصة بكليته حصراً.</p>
                        </div>
                    </section>
                </aside>
            </div>
        </form>
