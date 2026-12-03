/**
 * RAFIQ AL-TALIB (رفيق الطالب)
 * The Smart University Student Assistant for Sudan Technological University (STU)
 * Integrated with STU Academy Knowledge Base & Live College Directory
 */

function setupRafiqAssistant() {
    const widget = document.getElementById('rafiq-assistant-widget');
    if (!widget) return;

    const triggerBtn = document.getElementById('rafiq-trigger-btn');
    const modal = document.getElementById('rafiq-chat-modal');
    const closeBtn = document.getElementById('rafiq-close-btn');
    const chatForm = document.getElementById('rafiq-chat-form');
    const userInput = document.getElementById('rafiq-user-input');
    const messagesContainer = document.getElementById('rafiq-chat-messages');
    const baseUrl = widget.getAttribute('data-base-url') || '';
    const isEn = (widget.getAttribute('data-lang') || document.documentElement.lang || 'ar') === 'en';
    const avatarUrl = baseUrl + '/public/assets/images/rafiq-avatar.png';
    const hoverBubble = document.getElementById('rafiq-hover-bubble');

    if (!triggerBtn || !modal || !closeBtn || !chatForm || !userInput || !messagesContainer) return;

    // Toggle Modal State
    const openModal = () => {
        modal.style.display = 'flex';
        requestAnimationFrame(() => {
            modal.classList.add('is-open');
        });
        modal.setAttribute('aria-hidden', 'false');
        triggerBtn.setAttribute('aria-expanded', 'true');
        widget.classList.add('is-modal-open');
        if (hoverBubble) hoverBubble.style.display = 'none';
        setTimeout(() => userInput.focus(), 250);
        scrollToBottom();
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        triggerBtn.setAttribute('aria-expanded', 'false');
        widget.classList.remove('is-modal-open');
        modal.style.display = 'none';
        if (hoverBubble) hoverBubble.style.display = '';
    };

    triggerBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (modal.classList.contains('is-open')) {
            closeModal();
        } else {
            openModal();
        }
    });

    closeBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        closeModal();
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    // Close when clicking outside the modal
    document.addEventListener('click', (e) => {
        if (modal.classList.contains('is-open')) {
            if (!modal.contains(e.target) && !triggerBtn.contains(e.target)) {
                closeModal();
            }
        }
    });

    // Scroll to latest message
    function scrollToBottom() {
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 60);
    }

    // Append Message to Conversation
    function appendMessage(sender, htmlContent) {
        const timeStr = new Intl.DateTimeFormat(isEn ? 'en-US' : 'ar-SD', { hour: 'numeric', minute: 'numeric' }).format(new Date());
        const msgDiv = document.createElement('div');
        msgDiv.className = `rafiq-msg rafiq-msg-${sender}`;

        if (sender === 'bot') {
            msgDiv.innerHTML = `
                <div class="rafiq-msg-avatar">
                    <img src="${avatarUrl}" alt="رفيق">
                </div>
                <div class="rafiq-msg-content">
                    <div class="rafiq-bubble">
                        ${htmlContent}
                    </div>
                    <span class="rafiq-msg-time">${timeStr}</span>
                </div>
            `;
        } else {
            msgDiv.innerHTML = `
                <div class="rafiq-msg-content">
                    <div class="rafiq-bubble">
                        <p>${escapeHtml(htmlContent)}</p>
                    </div>
                    <span class="rafiq-msg-time">${timeStr}</span>
                </div>
            `;
        }

        messagesContainer.appendChild(msgDiv);
        scrollToBottom();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Typing Indicator
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'rafiq-msg rafiq-msg-bot rafiq-typing-indicator-msg';
        typingDiv.id = 'rafiq-typing-box';
        typingDiv.innerHTML = `
            <div class="rafiq-msg-avatar">
                <img src="${avatarUrl}" alt="رفيق">
            </div>
            <div class="rafiq-msg-content">
                <div class="rafiq-bubble rafiq-typing-bubble">
                    <span></span><span></span><span></span>
                </div>
            </div>
        `;
        messagesContainer.appendChild(typingDiv);
        scrollToBottom();
    }

    function removeTypingIndicator() {
        const el = document.getElementById('rafiq-typing-box');
        if (el) el.remove();
    }

    // Handle Quick Prompt Buttons & Dynamic Action Prompts
    messagesContainer.addEventListener('click', (e) => {
        const promptBtn = e.target.closest('.rafiq-prompt-btn');
        if (promptBtn) {
            const query = promptBtn.getAttribute('data-query');
            if (query) {
                processUserQuery(query);
            }
        }
    });

    // Handle Form Submit
    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = userInput.value.trim();
        if (!text) return;

        userInput.value = '';
        processUserQuery(text);
    });

    // Query Processing with Natural Academic Engine + Live API Lookup
    async function processUserQuery(query) {
        appendMessage('user', query);
        showTypingIndicator();

        try {
            const responseHtml = await resolveRafiqResponse(query, baseUrl);
            removeTypingIndicator();
            appendMessage('bot', responseHtml);
        } catch (err) {
            removeTypingIndicator();
            const fallbackHtml = generateRafiqResponse(query, baseUrl) ?? buildFallbackResponse(query, baseUrl);
            appendMessage('bot', fallbackHtml);
        }
    }

    async function resolveRafiqResponse(rawQuery, base) {
        const q = rawQuery.toLowerCase().trim();

        // Live news/events query directly from API
        if (q.includes('أخبار') || q.includes('اخبار') || q.includes('جديد') || q.includes('فعاليات') || q.includes('احداث') || q.includes('أحداث') || q.includes('news') || q.includes('event')) {
            const isEvents = q.includes('فعاليات') || q.includes('احداث') || q.includes('أحداث') || q.includes('event');
            const endpoint = isEvents ? `${base}/api/events?per_page=3` : `${base}/api/news?per_page=3`;
            const res = await fetch(endpoint);
            if (res.ok) {
                const payload = await res.json();
                const items = payload?.data?.items || [];
                if (items.length > 0) {
                    const listHtml = items.map(item => `
                        <li>
                            <a href="${base}/content/${encodeURIComponent(item.id)}" style="font-weight:700; text-decoration:none;">
                                ${escapeHtml(item.title || '')}
                            </a>
                            <small style="color:#64748b;"> (${escapeHtml(item.created_at || '')})</small>
                        </li>
                    `).join('');
                    return isEn ? `
                        <p>📰 <strong>Latest Publications from STU Media Center:</strong></p>
                        <ul>${listHtml}</ul>
                        <div class="rafiq-action-links">
                            <a href="${base}/news" class="rafiq-action-link">All News →</a>
                            <a href="${base}/events" class="rafiq-action-link">Events →</a>
                        </div>
                    ` : `
                        <p>📰 <strong>أحدث المنشورات المباشرة من المركز الإعلامي:</strong></p>
                        <ul>${listHtml}</ul>
                        <div class="rafiq-action-links">
                            <a href="${base}/news" class="rafiq-action-link">كل الأخبار ➔</a>
                            <a href="${base}/events" class="rafiq-action-link">الفعاليات ➔</a>
                        </div>
                    `;
                }
            }
        }

        if (isEn) {
            const enStatic = generateEnglishRafiqResponse(q, base);
            if (enStatic !== null) return enStatic;
        } else {
            const staticResponse = generateRafiqResponse(rawQuery, base);
            if (staticResponse !== null) return staticResponse;
        }

        // Live database search via /api/search for any college, department, faculty, deanship, or content
        const searchRes = await fetch(`${base}/api/search?q=${encodeURIComponent(rawQuery)}`);
        if (searchRes.ok) {
            const payload = await searchRes.json();
            const results = payload?.data?.results || {};
            const colleges = results.colleges || [];
            const departments = results.departments || [];
            const faculty = results.faculty || [];
            const content = results.content || [];
            const deanships = results.deanships || [];
            const administrations = results.administrations || [];
            const total = colleges.length + departments.length + faculty.length + content.length + deanships.length + administrations.length;

            if (total > 0) {
                const bullets = [];
                colleges.slice(0, 3).forEach(c => {
                    bullets.push(`<li>🏛️ <a href="${base}/college/${encodeURIComponent(c.slug)}"><strong>${escapeHtml(c.name)}</strong></a> (${escapeHtml(c.state || '')})</li>`);
                });
                departments.slice(0, 3).forEach(d => {
                    bullets.push(`<li>🎓 <a href="${base}/college/${encodeURIComponent(d.college_slug)}#programs"><strong>${escapeHtml(d.name)}</strong></a> — ${escapeHtml(d.college_name || '')}</li>`);
                });
                faculty.slice(0, 2).forEach(f => {
                    bullets.push(`<li>👨‍🏫 <a href="${base}/faculty/${encodeURIComponent(f.id)}"><strong>${escapeHtml(f.name)}</strong></a> (${escapeHtml(f.title || '')})</li>`);
                });
                content.slice(0, 2).forEach(item => {
                    bullets.push(`<li>📰 <a href="${base}/content/${encodeURIComponent(item.id)}">${escapeHtml(item.title)}</a></li>`);
                });
                deanships.slice(0, 2).forEach(dn => {
                    bullets.push(`<li>📜 <a href="${base}/deanship/${encodeURIComponent(dn.slug)}">${escapeHtml(dn.name)}</a></li>`);
                });
                administrations.slice(0, 2).forEach(ad => {
                    bullets.push(`<li>🏢 <a href="${base}/administration/${encodeURIComponent(ad.id)}">${escapeHtml(ad.name)}</a></li>`);
                });

                return isEn ? `
                    <p>🔍 <strong>Live Results for "${escapeHtml(rawQuery)}":</strong></p>
                    <ul>${bullets.join('')}</ul>
                    <div class="rafiq-action-links">
                        <a href="${base}/search?q=${encodeURIComponent(rawQuery)}" class="rafiq-action-link">View all results (${total}) →</a>
                    </div>
                ` : `
                    <p>🔍 <strong>نتائج حية من قاعدة بيانات الجامعة حول "${escapeHtml(rawQuery)}":</strong></p>
                    <ul>${bullets.join('')}</ul>
                    <div class="rafiq-action-links">
                        <a href="${base}/search?q=${encodeURIComponent(rawQuery)}" class="rafiq-action-link">عرض كل النتائج (${total}) ➔</a>
                    </div>
                `;
            }
        }

        return buildFallbackResponse(rawQuery, base);
    }

    function generateEnglishRafiqResponse(q, base) {
        if (/^(hi|hello|hey|good|who are you)/.test(q)) {
            return `
                <p>Welcome! I am <strong>Rafiq Al-Talib</strong>, your smart student guide at Sudan Technological University 🎓</p>
                <p>Ask me about our <strong>33 colleges across Sudan</strong>, <strong>deanships & directorates</strong>, <strong>exams & labs</strong>, <strong>STU Pass</strong>, <strong>e-learning</strong>, or <strong>admissions & tuition fees</strong>.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">🏛️ 33 Colleges Directory</a>
                    <a href="${base}/deanships" class="rafiq-action-link">🎓 Deanships</a>
                    <a href="${base}/administrations" class="rafiq-action-link">🏢 Administrations</a>
                </div>
            `;
        }
        if (q.includes('college') || q.includes('program') || q.includes('department')) {
            return `
                <p>🏛️ <strong>STU Colleges (33 Technical Colleges Across Sudan):</strong></p>
                <ul>
                    <li><strong>Al-Jereif East (Khartoum):</strong> Telecom, Electrical Power, PLC/SCADA, Automotive, CNC & IT.</li>
                    <li><strong>Port Sudan (Red Sea):</strong> Marine Engines, Ports & Logistics, Maritime Navigation.</li>
                    <li><strong>Kassala (Kassala):</strong> Surveying & GIS, Civil Construction, Solar Energy.</li>
                    <li><strong>Wad Medani (Al-Jazirah):</strong> Textile Engineering, Dyeing, Hydraulics & FinTech.</li>
                    <li><strong>Nyala (South Darfur):</strong> Water Management, Agricultural Mechanics & Rural Energy.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">Browse All 33 Colleges →</a>
                </div>
            `;
        }
        if (q.includes('exam') || q.includes('result') || q.includes('grade')) {
            return `
                <p>📝 <strong>Exams & Continuous Lab Assessment:</strong></p>
                <p>STU combines continuous practical lab/workshop assessment with final written exams. SGPA and CGPA are calculated on a 4.00 scale.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/deanship/scientific-affairs" class="rafiq-action-link">Deanship of Scientific Affairs →</a>
                    <a href="${base}/news" class="rafiq-action-link">Exam Announcements</a>
                </div>
            `;
        }
        if (q.includes('e-learning') || q.includes('learning') || q.includes('library')) {
            return `
                <p>💻 <strong>E-Learning & Digital Library:</strong></p>
                <p>Students across all states can submit lab assignments, attend virtual classes, and access approved references supervised by the Deanship of Libraries.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/deanship/libraries" class="rafiq-action-link">Deanship of Libraries →</a>
                </div>
            `;
        }
        if (q.includes('pass') || q.includes('card') || q.includes('id')) {
            return `
                <p>🪪 <strong>STU Pass Digital Student ID:</strong></p>
                <p>Unified digital ID with an encrypted QR code for instant verification and access to labs, workshops, libraries, and exam halls.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/stu-pass" class="rafiq-action-link">Open STU Pass →</a>
                    <a href="${base}/stu-pass/scanner" class="rafiq-action-link">Staff Scanner →</a>
                </div>
            `;
        }
        if (q.includes('admission') || q.includes('registration')) {
            return `
                <p>📋 <strong>Admissions & Semester Registration:</strong></p>
                <p>Admissions are processed via the Ministry of Higher Education or direct/bridging intake at STU colleges (12–18 credit hours per semester).</p>
                <div class="rafiq-action-links">
                    <a href="tel:+249183712345" class="rafiq-action-link">📞 Call Admissions</a>
                </div>
            `;
        }
        if (q.includes('fee') || q.includes('tuition') || q.includes('payment')) {
            return `
                <p>🪙 <strong>Tuition Fees & Electronic Payment:</strong></p>
                <p>Tuition and certificate fees can be paid electronically via Bankak or Fawry with installment options for parallel admission.</p>
            `;
        }
        if (q.includes('deanship') || q.includes('administration') || q.includes('campus') || q.includes('branch')) {
            return `
                <p>🏛️ <strong>Deanships, Administrations & Campuses:</strong></p>
                <p>Headquarters: Omdurman, Al-Izaa St., Khartoum. Explore 3 academic deanships and 18 central & college administrative units.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/deanships" class="rafiq-action-link">Deanships Directory →</a>
                    <a href="${base}/administrations" class="rafiq-action-link">Administrations Directory →</a>
                </div>
            `;
        }
        if (q.includes('about') || q.includes('university') || q.includes('stu') || q.includes('technological') || q.includes('vision') || q.includes('mission')) {
            return `
                <p>🏛️ <strong>Sudan Technological University (STU):</strong></p>
                <p>A leading accredited public technological university under the Ministry of Higher Education, comprising 33 specialized technical colleges across Sudan focused on applied engineering, IT, and industry-ready diplomas and degrees.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/#about" class="rafiq-action-link">About & Vision →</a>
                    <a href="${base}/#colleges" class="rafiq-action-link">33 Colleges Directory →</a>
                </div>
            `;
        }
        return null;
    }

    // Rafiq Al-Talib Academic Knowledge Engine (Upgraded with STU Academy & Verified 33 Colleges)
    function generateRafiqResponse(rawQuery, base) {
        const q = rawQuery.toLowerCase().trim();

        // 1. Greetings
        if (/^(مرحبا|اهلا|أهلا|سلام|السلام|صباح|مساء|هاي|هلا|من انت|من أنت)/.test(q)) {
            return `
                <p>مرحباً بك يا صديقي! أنا <strong>رفيق الطالب</strong>، مرشدك الذكي في رحاب جامعة السودان التقانية 🎓</p>
                <p>يمكنني مساعدتك في استعراض <strong>الكليات الـ 33 بالولايات</strong>، <strong>العمادات والإدارات</strong>، تفاصيل <strong>الاختبارات المعملية</strong>، <strong>بطاقة STU Pass</strong>، <strong>التعليم الإلكتروني</strong>، وشروط القبول والرسوم.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">🏛️ دليل الكليات الـ 33</a>
                    <a href="${base}/deanships" class="rafiq-action-link">🎓 العمادات</a>
                    <a href="${base}/administrations" class="rafiq-action-link">🏢 الإدارات</a>
                </div>
            `;
        }

        // 2. Specialized College: Al-Jereif East (الجريف شرق التقانية)
        if (q.includes('جريف') || q.includes('سيارات') || q.includes('تبريد') || q.includes('cnc') || q.includes('plc') || q.includes('scada') || q.includes('اتصالات') || q.includes('برمج') || q.includes('شبكات')) {
            return `
                <p>⚙️ <strong>كلية الجريف شرق التقانية (ولاية الخرطوم - شرق النيل):</strong></p>
                <p>تعد من أعرق كليات الجامعة التقانية، وتضم 8 أقسام هندسية وتكنولوجية متقدمة:</p>
                <ul>
                    <li><strong>الاتصالات والشبكات:</strong> معمل الاتصالات اللاسلكية (ELE-311)، معالجة الإشارات (DSP)، وأمن الشبكات الصناعية.</li>
                    <li><strong>القوى والتحكم والآلات الدقيقة:</strong> ورشة التحكم الآلي (PLC ELE-313)، شبكات (SCADA)، والطاقة المتجددة.</li>
                    <li><strong>تكنولوجيا السيارات والتبريد وCNC:</strong> التشخيص الحاسوبي للمركبات (OBD)، التكييف المركزي، وماكينات التحكم الرقمي (CNC).</li>
                    <li><strong>تقنية المعلومات:</strong> هندسة البرمجيات وتطوير الويب، والشبكات وأمن المعلومات (CCNA).</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/aljerf#programs" class="rafiq-action-link">استعراض أقسام ومعامل الجريف شرق ➔</a>
                    <a href="${base}/college/aljerf/contact" class="rafiq-action-link">تواصل مع الكلية</a>
                </div>
            `;
        }

        // 3. Specialized College: Port Sudan (بورتسودان التقانية)
        if (q.includes('بورتسودان') || q.includes('بحر') || q.includes('سفن') || q.includes('موانئ') || q.includes('ميناء') || q.includes('ملاح') || q.includes('لوجست')) {
            return `
                <p>⚓ <strong>كلية بورتسودان التقانية (ولاية البحر الأحمر):</strong></p>
                <p>متخصصة في علوم البحار وتكنولوجيا الموانئ والنقل البحري، وتشمل:</p>
                <ul>
                    <li><strong>صيانة المحركات البحرية:</strong> معمل محركات الديزل البحرية (MAR-201) ومحاكاة غرف المحركات.</li>
                    <li><strong>تقنية الموانئ واللوجستيات:</strong> تشغيل محطات الحاويات (PRT-215) ومعايير السلامة البحرية الدولية (IMO/ISPS).</li>
                    <li><strong>الاتصالات والملاحة البحرية:</strong> أجهزة الرادار (ECDIS) ونظام الاستغاثة العالمي (GMDSS).</li>
                    <li><strong>القوى الساحلية ونظم الموانئ:</strong> كهرباء الأوناش العملاقة، ونظم التخليص الجمركي والملاحي.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/port-sudan#programs" class="rafiq-action-link">زيارة بوابة بورتسودان التقانية ➔</a>
                </div>
            `;
        }

        // 4. Specialized College: Wad Medani (ود مدني التقانية)
        if (q.includes('مدني') || q.includes('نسيج') || q.includes('غزل') || q.includes('صباغ') || q.includes('هيدروليك') || q.includes('fintech') || q.includes('محاسب')) {
            return `
                <p>🧵 <strong>كلية ود مدني التقانية (ولاية الجزيرة):</strong></p>
                <p>تجمع بين الصناعات التحويلية والهندسة الميكانيكية وتكنولوجيا الأعمال، ومن أبرز أقسامها:</p>
                <ul>
                    <li><strong>هندسة الغزل والنسيج:</strong> معمل فحص جودة الألياف والقطن (TEX-210) وماكينات الغزل الآلي.</li>
                    <li><strong>الصباغة والتجهيز الكيميائي:</strong> معمل كيمياء الصباغة والطباعة ومعالجة المياه الصناعية.</li>
                    <li><strong>الإنتاج والهيدروليك والنيوماتيك:</strong> ورش التشغيل والأنظمة الهيدروليكية للآلات الثقيلة والزراعية.</li>
                    <li><strong>المحاسبة والتمويل الرقمي (FinTech):</strong> نظم ERP والتكنولوجيا المالية والدفع الإلكتروني.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/business-technology#programs" class="rafiq-action-link">زيارة بوابة ود مدني التقانية ➔</a>
                </div>
            `;
        }

        // 5. Specialized College: Kassala (كسلا التقانية)
        if (q.includes('كسلا') || q.includes('مساح') || q.includes('gis') || q.includes('شمس') || q.includes('متجدد') || q.includes('بناء') || q.includes('تشييد')) {
            return `
                <p>☀️ <strong>كلية كسلا التقانية (ولاية كسلا):</strong></p>
                <p>تتميز ببرامج هندسة المساحة والطاقة النظيفة والتشييد وتقانة المعلومات:</p>
                <ul>
                    <li><strong>المساحة ونظم المعلومات الجغرافية (GIS):</strong> معمل المحطة الشاملة (Total Station SUR-201) والتحليل المكاني (ArcGIS).</li>
                    <li><strong>الطاقة الشمسية والمتجددة:</strong> الألواح الكهروضوئية وأنظمة الضخ الزراعي الشمسي (PMP-320).</li>
                    <li><strong>تكنولوجيا البناء والتشييد:</strong> مختبر فحص الخرسانة والتربة وهندسة الطرق.</li>
                    <li><strong>القوى الكهربائية وتقنية المعلومات:</strong> التمديدات الصناعية وإدارة الشبكات.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/computer-science#programs" class="rafiq-action-link">زيارة بوابة كسلا التقانية ➔</a>
                </div>
            `;
        }

        // 6. Specialized College: Nyala (نيالا التقانية)
        if (q.includes('نيالا') || q.includes('دارفور') || q.includes('مياه') || q.includes('آبار') || q.includes('زراع') || q.includes('ميكنة')) {
            return `
                <p>🌾 <strong>كلية نيالا التقانية (ولاية جنوب دارفور):</strong></p>
                <p>تخدم التنمية الإقليمية ببرامج تطبيقية متخصصة:</p>
                <ul>
                    <li><strong>الهندسة المدنية وإدارة المياه:</strong> هيدروليكا المياه، حفر الآبار الارتوازية، وحصاد مياه الأمطار.</li>
                    <li><strong>الآلات والميكنة الزراعية:</strong> صيانة الجرارات وآلات الحصاد ومحطات الضخ.</li>
                    <li><strong>الطاقة الشمسية الريفية:</strong> المنظومات الشمسية المستقلة (Off-Grid) لكهربة المناطق الريفية.</li>
                    <li><strong>تقنية المعلومات والاتصالات:</strong> الشبكات اللاسلكية بعيدة المدى والدعم التقني.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/engineering#programs" class="rafiq-action-link">زيارة بوابة نيالا التقانية ➔</a>
                </div>
            `;
        }

        // 7. Exams, Labs & Results (نظام الاختبارات والتقييم المستمر - STU Academy)
        if (q.includes('اختبار') || q.includes('امتحان') || q.includes('جدول') || q.includes('نتيج') || q.includes('درجات') || q.includes('معدل') || q.includes('جلوس')) {
            return `
                <p>📝 <strong>نظام الاختبارات والتقييم الأكاديمي (STU):</strong></p>
                <p>في جامعة السودان التقانية نعتمد نظام <strong>«الاختبارات»</strong> المعملية والتطبيقية والتحريرية المستمرة بدلاً من الامتحانات التقليدية فقط:</p>
                <ul>
                    <li><strong>الاختبارات المعملية والورش:</strong> تعقد داخل المعامل والورش التخصصية وتقييمها أساسي في كل مقرر تطبيقي.</li>
                    <li><strong>الاختبارات التحريرية النهائية:</strong> توزع فيها أرقام الجلوس والقاعات والمدرجات قبل موعدها رسمياً.</li>
                    <li><strong>تقديرات النتائج والمعدل:</strong> يحسب المعدل الفصلي (SGPA) والتراكمي (CGPA) من 4.00 نقاط بناءً على درجات العملي والنهائي والساعات المعتمدة.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/deanships" class="rafiq-action-link">عمادة الشؤون العلمية ➔</a>
                    <a href="${base}/news" class="rafiq-action-link">إعلانات الجداول والنتائج</a>
                </div>
            `;
        }

        // 8. E-Learning Platform & Assignments (التعليم الإلكتروني)
        if (q.includes('تعليم') || q.includes('الكترون') || q.includes('إلكترون') || q.includes('واجب') || q.includes('محاضر') || q.includes('فصل افتراضي') || q.includes('مكتب') || q.includes('خطة')) {
            return `
                <p>💻 <strong>منصة التعليم الإلكتروني والمصادر الرقمية:</strong></p>
                <p>توفر الجامعة منظومة تعليم إلكتروني متكاملة لطلابها في جميع الولايات، وتشمل:</p>
                <ul>
                    <li><strong>الواجبات والتكليفات الفصلية:</strong> تسليم التقارير الهندسية وتقارير المعامل والورش إلكترونياً.</li>
                    <li><strong>الفصول الافتراضية:</strong> محاضرات وشروحات تفاعلية مباشرة ومسجلة.</li>
                    <li><strong>المكتبة الإلكترونية والمقررات:</strong> مراجع ومذكرات تقنية معتمدة بإشراف <strong>عمادة المكتبات</strong>.</li>
                    <li><strong>الخطة الدراسية والنقاش:</strong> متابعة مسار المقررات ومنتديات الحوار الأكاديمي.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/deanship/libraries" class="rafiq-action-link">عمادة المكتبات ➔</a>
                    <a href="${base}/deanships" class="rafiq-action-link">كافة العمادات</a>
                </div>
            `;
        }

        // 9. STU Pass Digital ID Card (بطاقة الطالب الرقمية)
        if (q.includes('بطاق') || q.includes('pass') || q.includes('qr') || q.includes('كارنيه') || q.includes('هوية')) {
            return `
                <p>🪪 <strong>بطاقة الطالب الرقمية الذكية (STU Pass):</strong></p>
                <ul>
                    <li>بطاقة إلكترونية موحدة لكل طالب مقيد بالجامعة تحمل رقمه الجامعي (مثل: <code>STU-2026-ALJ-0001</code>).</li>
                    <li>مزودة برمز <strong>QR Code مشفر</strong> للتحقق الفوري من القيد الأكاديمي.</li>
                    <li>تُستخدم للدخول المعتمد إلى <strong>المعامل التخصصية، الورش التطبيقية، المكتبات، وقاعات الاختبارات</strong>.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/stu-pass" class="rafiq-action-link">فتح بوابة STU Pass ➔</a>
                    <a href="${base}/stu-pass/scanner" class="rafiq-action-link">الماسح الميداني ➔</a>
                </div>
            `;
        }

        // 10. Deanships & Administrations (العمادات والإدارات)
        if (q.includes('عماد') || q.includes('إدار') || q.includes('ادار') || q.includes('هيكل') || q.includes('عميد') || q.includes('مدير')) {
            return `
                <p>🏛️ <strong>العمادات والإدارات بجامعة السودان التقانية:</strong></p>
                <ul>
                    <li><strong>العمادات الأكاديمية:</strong> عمادة الشؤون العلمية، عمادة شؤون الطلاب، وعمادة المكتبات.</li>
                    <li><strong>الإدارات المركزية:</strong> الشؤون العلمية والتعليمية، الشؤون المالية، الموارد البشرية، تقانة المعلومات، العلاقات العامة، والمشروعات الهندسية.</li>
                    <li><strong>إدارات الكليات:</strong> مسجل الكلية وشؤون الطلاب، إدارة المعامل والورش التطبيقية، ووحدة التدريب الميداني والشراكات.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/deanships" class="rafiq-action-link">دليل العمادات ➔</a>
                    <a href="${base}/administrations" class="rafiq-action-link">دليل الإدارات ➔</a>
                </div>
            `;
        }

        // 11. General Colleges & Academic Programs
        if (q.includes('كلية') || q.includes('كليات') || q.includes('تخصص') || q.includes('برنامج') || q.includes('اقسام') || q.includes('أقسام')) {
            return `
                <p>🏛️ <strong>كليات جامعة السودان التقانية (33 كلية بالولايات):</strong></p>
                <p>تنتشر كليات الجامعة في ولايات السودان لتقديم تعليم تقاني تطبيقي رائد، ومن أبرزها:</p>
                <ul>
                    <li><strong>كلية الجريف شرق التقانية (الخرطوم):</strong> الاتصالات، الكهرباء، التحكم <code>PLC/SCADA</code>، السيارات، التبريد، <code>CNC</code>، والبرمجيات.</li>
                    <li><strong>كلية بورتسودان التقانية (البحر الأحمر):</strong> المحركات البحرية، الموانئ واللوجستيات، والملاحة البحرية.</li>
                    <li><strong>كلية كسلا التقانية (كسلا):</strong> المساحة و<code>GIS</code>، البناء والتشييد، والطاقة الشمسية.</li>
                    <li><strong>كلية ود مدني التقانية (الجزيرة):</strong> الغزل والنسيج، الصباغة، الهيدروليك، والمحاسبة <code>FinTech</code>.</li>
                    <li><strong>كلية نيالا التقانية (جنوب دارفور):</strong> إدارة المياه، الميكنة الزراعية، والطاقة الريفية.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">عرض الدليل الكامل (33 كلية) ➔</a>
                    <a href="${base}/college/aljerf" class="rafiq-action-link">الجريف شرق</a>
                    <a href="${base}/college/port-sudan" class="rafiq-action-link">بورتسودان</a>
                </div>
            `;
        }

        // 12. Admission & Semester Registration (القبول والتسجيل الفصلي)
        if (q.includes('قبول') || q.includes('تسجيل') || q.includes('شروط') || q.includes('نسبة') || q.includes('تقديم') || q.includes('مستند') || q.includes('ساعات') || q.includes('تجسير')) {
            return `
                <p>📋 <strong>إرشادات القبول والتسجيل الفصلي:</strong></p>
                <ul>
                    <li><strong>القبول العام والخاص:</strong> عبر الإدارة العامة للقبول بوزارة التعليم العالي، أو التقديم المباشر والتجسير في كليات الجامعة.</li>
                    <li><strong>المستندات المطلوبة:</strong> الرقم الوطني، أصل الشهادة الثانوية (أو الدبلوم للتجسير)، و4 صور شخصية.</li>
                    <li><strong>التسجيل الفصلي والعبء الدراسي:</strong> يختار الطالب مقرراته المعملية والنظرية بحد أدنى <strong>12 ساعة</strong> وحد أقصى <strong>18 ساعة معتمدة</strong> في الفصل.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="https://wa.me/249183712345?text=%D8%A7%D8%B3%D8%AA%D9%81%D8%B3%D8%A7%D8%B1%20%D8%B9%D9%86%20%D8%A7%D9%84%D9%82%D8%A8%D9%88%D9%84%20%D9%88%D8%A7%D9%84%D8%AA%D8%B3%D8%AC%D9%8A%D9%84" target="_blank" rel="noopener noreferrer" class="rafiq-action-link" style="background: #E8F5E9; border-color: #A5D6A7; color: #1B5E20 !important;">💬 واتساب القبول والتسجيل</a>
                    <a href="tel:+249183712345" class="rafiq-action-link">📞 استفسار هاتفي</a>
                </div>
            `;
        }

        // 13. Tuition Fees, Electronic Payment & Grants (الرسوم والدفع الإلكتروني)
        if (q.includes('رسوم') || q.includes('مصروف') || q.includes('قسط') || q.includes('اقساط') || q.includes('منح') || q.includes('دفع') || q.includes('بنكك') || q.includes('فوري') || q.includes('مالي')) {
            return `
                <p>🪙 <strong>الرسوم الدراسية والسجل المالي والدفع الإلكتروني:</strong></p>
                <ul>
                    <li><strong>الدفع الإلكتروني الميسر:</strong> يمكن للطلاب سداد الرسوم الدراسية ورسوم الشهادات إلكترونياً عبر تطبيقي <strong>بنكك</strong> أو <strong>فوري</strong> وإرفاق إشعار السداد للسجل المالي بالكلية.</li>
                    <li><strong>القبول العام والخاص:</strong> رسوم القبول العام حكومية مدعومة، وتتوفر أقساط ميسرة للقبول الخاص والموازي.</li>
                    <li><strong>المنح والرعاية:</strong> إعفاءات للمتفوقين أكاديمياً، وأسر الشهداء، وتنسيق مستمر مع الصندوق القومي لرعاية الطلاب.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="tel:+249183712345" class="rafiq-action-link">استفسر من الشؤون المالية</a>
                </div>
            `;
        }

        // 14. Campus Locations & Branches
        if (q.includes('موقع') || q.includes('عنوان') || q.includes('فروع') || q.includes('فرع') || q.includes('اين') || q.includes('أين') || q.includes('مكان') || q.includes('ولاية')) {
            return `
                <p>📍 <strong>المقر الرئيسي وفروع الجامعة بالولايات:</strong></p>
                <ul>
                    <li>🏛️ <strong>رئاسة الجامعة:</strong> ولاية الخرطوم - أم درمان - شارع الإذاعة.</li>
                    <li>⚙️ <strong>ولاية الخرطوم:</strong> الجريف شرق التقانية، الصديق أحمد البشير، وأم ضوابان.</li>
                    <li>⚓ <strong>ولاية البحر الأحمر:</strong> كلية بورتسودان التقانية.</li>
                    <li>🌿 <strong>ولاية الجزيرة:</strong> ود مدني، المحيريبا، الفعج، فارس، النوبة، والستيب.</li>
                    <li>☀️ <strong>ولاية كسلا ودارفور وكردفان والشمالية ونهر النيل والنيل الأبيض وسنار والنيل الأزرق:</strong> 33 كلية تغطي كافة أرجاء السودان.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">استعراض الخريطة التفاعلية للكليات ➔</a>
                </div>
            `;
        }

        // 15. Contact & Support
        if (q.includes('تواصل') || q.includes('اتصال') || q.includes('هاتف') || q.includes('تلفون') || q.includes('بريد') || q.includes('ايميل') || q.includes('دعم')) {
            return `
                <p>🎧 <strong>قنوات الدعم والتواصل المباشر مع الجامعة:</strong></p>
                <ul>
                    <li>📞 <strong>الخط المباشر:</strong> <a href="tel:+249183712345" dir="ltr">+249 183 712345</a></li>
                    <li>📧 <strong>البريد الإلكتروني:</strong> <a href="mailto:info@stu.edu.sd">info@stu.edu.sd</a></li>
                    <li>🕒 <strong>ساعات العمل:</strong> الأحد إلى الخميس من 8:00 صباحاً حتى 3:30 عصراً.</li>
                    <li>📍 <strong>المقر الرئيسي:</strong> الخرطوم - أم درمان - شارع الإذاعة.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="https://wa.me/249183712345?text=%D8%A7%D9%84%D8%B3%D9%84%D8%A7%D9%85%20%D8%B9%D9%84%D9%8A%D9%83%D9%85%D8%8C%20%D8%AF%D8%B9%D9%85%20%D8%AC%D8%A7%D9%85%D8%B9%D8%A9%20%D8%A7%D9%84%D8%B3%D9%88%D8%AF%D8%A7%D9%86%20%D8%A7%D9%84%D8%AA%D9%82%D8%A7%D9%86%D9%8A%D8%A9" target="_blank" rel="noopener noreferrer" class="rafiq-action-link" style="background: #E8F5E9; border-color: #A5D6A7; color: #1B5E20 !important;">💬 محادثة واتساب فورية</a>
                    <a href="tel:+249183712345" class="rafiq-action-link">اتصال هاتفي الآن 📞</a>
                </div>
            `;
        }

        // 16. About Sudan Technological University (عن الجامعة التقانية)
        if (q.includes('جامعة') || q.includes('جامعه') || q.includes('تقانية') || q.includes('تقنية') || q.includes('رؤية') || q.includes('رسالة') || q.includes('أهداف') || q.includes('اهداف') || q.includes('تعريف')) {
            return `
                <p>🏛️ <strong>جامعة السودان التقانية (Sudan Technological University):</strong></p>
                <ul>
                    <li><strong>نبذة:</strong> مؤسسة تعليم عالٍ حكومية معتمدة تتبع لوزارة التعليم العالي والبحث العلمي، متخصصة في التعليم التقاني والتطبيقي والمهني.</li>
                    <li><strong>الانتشار:</strong> تضم <strong>33 كلية تقانية متخصصة</strong> منتشرة في مختلف ولايات السودان، ومقرها الرئيسي بأم درمان – شارع الإذاعة.</li>
                    <li><strong>الرؤية والرسالة:</strong> إعداد كوادر تقانية وهندسية مؤهلة تجمع بين التأصيل النظري والتدريب العملي الميداني لقيادة سوق العمل والتنمية.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#about" class="rafiq-action-link">عن الجامعة والرسالة ➔</a>
                    <a href="${base}/#colleges" class="rafiq-action-link">دليل الكليات (33 كلية) ➔</a>
                    <a href="${base}/stu-pass" class="rafiq-action-link">بوابة STU Pass ➔</a>
                </div>
            `;
        }

        // 17. Thanks & Appreciation
        if (q.includes('شكر') || q.includes('تسلم') || q.includes('ممتاز') || q.includes('يعطيك') || q.includes('جزاك')) {
            return `
                <p>على الرحب والسعة دائماً يا هندسة! 😊</p>
                <p>أنا هنا دائماً لمرافقتك في رحلتك التقانية والأكاديمية. هل لديك أي استفسار آخر ترغب في معرفته؟</p>
            `;
        }

        // 17. No static rule matched
        return null;
    }

    function buildFallbackResponse(rawQuery, base) {
        if (isEn) {
            return `
                <p>Thanks for your question about: <em>"${escapeHtml(rawQuery)}"</em>.</p>
                <p>You can search the university portal directly or explore the key directories below:</p>
                <div class="rafiq-action-links">
                    <a href="${base}/search?q=${encodeURIComponent(rawQuery)}" class="rafiq-action-link">🔍 Search "${escapeHtml(rawQuery)}"</a>
                    <a href="${base}/#colleges" class="rafiq-action-link">🎓 Colleges Directory</a>
                    <a href="${base}/deanships" class="rafiq-action-link">🏛️ Deanships</a>
                    <a href="https://wa.me/249183712345" target="_blank" rel="noopener noreferrer" class="rafiq-action-link">💬 WhatsApp Admissions</a>
                </div>
            `;
        }
        return `
            <p>أهلاً بك! لقد استلمت استفسارك حول: <em>"${escapeHtml(rawQuery)}"</em>.</p>
            <p>يمكنك البحث مباشرة في قاعدة بيانات الموقع، أو استعراض الأقسام الرئيسية التالية:</p>
            <div class="rafiq-action-links">
                <a href="${base}/search?q=${encodeURIComponent(rawQuery)}" class="rafiq-action-link">🔍 البحث عن "${escapeHtml(rawQuery)}" في الموقع</a>
                <a href="${base}/#colleges" class="rafiq-action-link">🎓 دليل الكليات</a>
                <a href="${base}/deanships" class="rafiq-action-link">🏛️ العمادات</a>
                <a href="https://wa.me/249183712345" target="_blank" rel="noopener noreferrer" class="rafiq-action-link">💬 واتساب القبول</a>
            </div>
        `;
    }
}

// Auto Initialize
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupRafiqAssistant);
} else {
    setupRafiqAssistant();
}
