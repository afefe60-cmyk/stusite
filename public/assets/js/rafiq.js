/**
 * RAFIQ AL-TALIB (رفيق الطالب)
 * The Smart University Student Assistant for Sudan Technological University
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
        const timeStr = new Intl.DateTimeFormat('ar-SD', { hour: 'numeric', minute: 'numeric' }).format(new Date());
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
        const id = 'rafiq-typing-box';
        const existing = document.getElementById(id);
        if (existing) existing.remove();

        const typingDiv = document.createElement('div');
        typingDiv.id = id;
        typingDiv.className = 'rafiq-msg rafiq-msg-bot';
        typingDiv.innerHTML = `
            <div class="rafiq-msg-avatar">
                <img src="${avatarUrl}" alt="رفيق">
            </div>
            <div class="rafiq-msg-content">
                <div class="rafiq-bubble" style="padding: 10px 14px;">
                    <div class="rafiq-typing-indicator">
                        <span class="rafiq-typing-dot"></span>
                        <span class="rafiq-typing-dot"></span>
                        <span class="rafiq-typing-dot"></span>
                    </div>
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

    // Handle Quick Prompt Buttons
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

    // Query Processing with Natural Academic Engine
    function processUserQuery(query) {
        appendMessage('user', query);
        showTypingIndicator();

        // Realistic response delay for natural conversational rhythm
        setTimeout(() => {
            removeTypingIndicator();
            const responseHtml = generateRafiqResponse(query, baseUrl);
            appendMessage('bot', responseHtml);
        }, 450);
    }

    // Rafiq Al-Talib Academic Knowledge Engine
    function generateRafiqResponse(rawQuery, base) {
        const q = rawQuery.toLowerCase().trim();

        // 1. Greetings
        if (/^(مرحبا|اهلا|أهلا|سلام|السلام|صباح|مساء|هاي|هلا|من انت|من أنت)/.test(q)) {
            return `
                <p>مرحباً بك يا صديقي! أنا <strong>رفيق الطالب</strong>، مرشدك التفاعلي في جامعة السودان التقانية 🎓</p>
                <p>يسعدني تزويدك بكافة المعلومات عن البرامج الأكاديمية، مواعيد القبول، الرسوم، ومواقع كلياتنا في ولايات السودان.</p>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">🏛️ استعراض الكليات</a>
                    <a href="${base}/news" class="rafiq-action-link">📰 أحدث الأخبار</a>
                    <a href="tel:+249183712345" class="rafiq-action-link">📞 اتصال فوري</a>
                </div>
            `;
        }

        // 2. Colleges & Academic Programs
        if (q.includes('كلية') || q.includes('كليات') || q.includes('تخصص') || q.includes('برنامج') || q.includes('اقسام') || q.includes('أقسام')) {
            return `
                <p>🏛️ <strong>كليات وبرامج جامعة السودان التقانية:</strong></p>
                <p>تضم الجامعة منظومة متطورة من الكليات التخصصية المنتشرة بالولايات:</p>
                <ul>
                    <li><strong>كلية الهندسة:</strong> تخصصات الهندسة الكهربائية، الميكانيكية، والمدنية (أم درمان).</li>
                    <li><strong>كلية علوم الحاسوب وتقانة المعلومات:</strong> هندسة البرمجيات، شبكات، ونظم المعلومات.</li>
                    <li><strong>كلية العلوم الإدارية والتكنولوجية:</strong> تقانة إدارة الأعمال والمحاسبة المالية.</li>
                    <li><strong>كلية الجرف التقانية:</strong> ولاية الجزيرة (التقانات الزراعية والحيوانية).</li>
                    <li><strong>كلية نيالا التقانية:</strong> ولاية جنوب دارفور (هندسة وعلوم إدارية).</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">عرض الدليل الكامل للكليات ➔</a>
                    <a href="${base}/college/engineering" class="rafiq-action-link">كلية الهندسة</a>
                    <a href="${base}/college/computer-science" class="rafiq-action-link">علوم الحاسوب</a>
                </div>
            `;
        }

        // 3. Engineering Specific
        if (q.includes('هندس') || q.includes('كهربا') || q.includes('ميكانيك') || q.includes('مدني')) {
            return `
                <p>⚙️ <strong>كلية الهندسة - جامعة السودان التقانية:</strong></p>
                <p>تقع الكلية في مجمع أم درمان، وتمنح درجات البكالوريوس التقني والدبلوم في:</p>
                <ul>
                    <li>الهندسة الكهربائية (نظم القوى والتحكم الصناعي).</li>
                    <li>الهندسة الميكانيكية والإنتاج.</li>
                    <li>الهندسة المدنية وتشييد المباني.</li>
                    <li>هندسة الاتصالات والإلكترونيات.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/engineering" class="rafiq-action-link">زيارة بوابة كلية الهندسة ➔</a>
                    <a href="${base}/college/engineering/contact" class="rafiq-action-link">مراسلة عمادة الهندسة</a>
                </div>
            `;
        }

        // 4. Computer Science / IT
        if (q.includes('حاسوب') || q.includes('كمبيوتر') || q.includes('برمج') || q.includes('it') || q.includes('شبكات') || q.includes('تقنية معلومات')) {
            return `
                <p>💻 <strong>كلية علوم الحاسوب وتقانة المعلومات:</strong></p>
                <p>تركز الكلية على تلبية متطلبات التحول الرقمي وسوق العمل التقني عبر برامج:</p>
                <ul>
                    <li>بكالوريوس تقانة المعلومات (IT).</li>
                    <li>دبلوم هندسة البرمجيات وتطوير الويب والتطبيقات.</li>
                    <li>دبلوم أمن المعلومات وشبكات الحاسوب.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/college/computer-science" class="rafiq-action-link">بوابة كلية علوم الحاسوب ➔</a>
                </div>
            `;
        }

        // 5. Admission & Registration
        if (q.includes('قبول') || q.includes('تسجيل') || q.includes('شروط') || q.includes('نسبة') || q.includes('معدل') || q.includes('تقديم') || q.includes('مستند')) {
            return `
                <p>📋 <strong>إرشادات وشروط القبول والتسجيل:</strong></p>
                <ul>
                    <li><strong>المؤهل المطلوب:</strong> الشهادة الثانوية السودانية أو ما يعادلها من الشهادات المعتمدة من وزارة التربية والتعليم.</li>
                    <li><strong>القبول العام:</strong> يتم مركزياً عبر الإدارة العامة للقبول بوزارة التعليم العالي والبحث العلمي.</li>
                    <li><strong>القبول المباشر / الخاص:</strong> متاح مباشرة عبر عمادة القبول والتسجيل بكليات الجامعة في مختلف الولايات.</li>
                    <li><strong>برامج التجسير:</strong> متاح لخريجي الدبلومات التقانية لمواصلة دراسة البكالوريوس التقني.</li>
                    <li><strong>المستندات المطلوبة:</strong> الرقم الوطني، أصل الشهادة الثانوية، و4 صور شخصية حديثة.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="https://wa.me/249183712345?text=%D8%A7%D8%B3%D8%AA%D9%81%D8%B3%D8%A7%D8%B1%20%D8%B9%D9%86%20%D8%A7%D9%84%D9%82%D8%A8%D9%88%D9%84%20%D9%88%D8%A7%D9%84%D8%AA%D8%B3%D8%AC%D9%8A%D9%84" target="_blank" rel="noopener noreferrer" class="rafiq-action-link" style="background: #E8F5E9; border-color: #A5D6A7; color: #1B5E20 !important;">💬 تواصل واتساب مع القبول</a>
                    <a href="tel:+249183712345" class="rafiq-action-link">📞 الاستفسار الهاتفي</a>
                    <a href="${base}/news" class="rafiq-action-link">إعلانات مواعيد التقديم</a>
                </div>
            `;
        }

        // 6. Tuition Fees & Grants
        if (q.includes('رسوم') || q.includes('مصروف') || q.includes('قسط') || q.includes('اقساط') || q.includes('منح') || q.includes('دفع') || q.includes('تكلفة')) {
            return `
                <p>🪙 <strong>الرسوم والمصروفات والمنح الدراسية:</strong></p>
                <ul>
                    <li><strong>رسوم القبول العام:</strong> رسوم حكومية رمزية ومدعومة بالكامل للطلاب السودانيين المقبولين عبر التنسيق العام.</li>
                    <li><strong>رسوم القبول الخاص والموازي:</strong> محددة وفق لوائح وزارة التعليم العالي وتسدد بنظام الأقساط الميسرة طوال الفصول الدراسية.</li>
                    <li><strong>المنح والتخفيضات:</strong> تقدم الجامعة إعفاءات وتسهيلات للمتفوقين أكاديمياً، ولأسر الشهداء، بالإضافة إلى الرعاية الاجتماعية عبر الصندوق القومي لرعاية الطلاب.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="tel:+249183712345" class="rafiq-action-link">استفسر عن رسوم برنامج محدد</a>
                </div>
            `;
        }

        // 7. Campus Locations & Branches
        if (q.includes('موقع') || q.includes('عنوان') || q.includes('فروع') || q.includes('فرع') || q.includes('اين') || q.includes('أين') || q.includes('مكان') || q.includes('ولاية')) {
            return `
                <p>📍 <strong>مواقع وإحداثيات فروع الجامعة:</strong></p>
                <ul>
                    <li>🏛️ <strong>رئاسة الجامعة:</strong> ولاية الخرطوم - أم درمان - شارع الإذاعة (بجوار هيئة البث الإذاعي والتلفزيوني).</li>
                    <li>🏢 <strong>مجمع كليات الخرطوم:</strong> يشمل كليات الهندسة، علوم الحاسوب، والعلوم الإدارية.</li>
                    <li>🌿 <strong>مجمع ولاية الجزيرة:</strong> كلية الجرف التقانية - منطقة الجرف.</li>
                    <li>🌄 <strong>مجمع ولاية جنوب دارفور:</strong> كلية نيالا التقانية - مدينة نيالا.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="${base}/#colleges" class="rafiq-action-link">استعراض مواقع الكليات بالخريطة ➔</a>
                </div>
            `;
        }

        // 8. Contact & Support
        if (q.includes('تواصل') || q.includes('اتصال') || q.includes('هاتف') || q.includes('تلفون') || q.includes('بريد') || q.includes('ايميل') || q.includes('دعم')) {
            return `
                <p>🎧 <strong>قنوات الدعم والتواصل المباشر مع الجامعة:</strong></p>
                <ul>
                    <li>📞 <strong>الخط المباشر:</strong> <a href="tel:+249183712345" dir="ltr">+249 183 712345</a></li>
                    <li>📧 <strong>البريد الإلكتروني:</strong> <a href="mailto:info@stu.edu.sd">info@stu.edu.sd</a></li>
                    <li>🕒 <strong>أوقات الاستقبال:</strong> الأحد إلى الخميس من 8:00 صباحاً حتى 3:30 عصراً.</li>
                    <li>📍 <strong>المقر الرئيسي:</strong> الخرطوم - أم درمان - شارع الإذاعة.</li>
                </ul>
                <div class="rafiq-action-links">
                    <a href="https://wa.me/249183712345?text=%D8%A7%D9%84%D8%B3%D9%84%D8%A7%D9%85%20%D8%B9%D9%84%D9%8A%D9%83%D9%85%D8%8C%20%D8%AF%D8%B9%D9%85%20%D8%AC%D8%A7%D9%85%D8%B9%D8%A9%20%D8%A7%D9%84%D8%B3%D9%88%D8%AF%D8%A7%D9%86%20%D8%A7%D9%84%D8%AA%D9%82%D8%A7%D9%86%D9%8A%D8%A9" target="_blank" rel="noopener noreferrer" class="rafiq-action-link" style="background: #E8F5E9; border-color: #A5D6A7; color: #1B5E20 !important;">💬 محادثة واتساب فورية</a>
                    <a href="tel:+249183712345" class="rafiq-action-link">اتصال هاتفي الآن 📞</a>
                </div>
            `;
        }

        // 9. Thanks & Appreciation
        if (q.includes('شكر') || q.includes('تسلم') || q.includes('ممتاز') || q.includes('يعطيك') || q.includes('جزاك')) {
            return `
                <p>على الرحب والسعة دائماً يا صديقي! 😊</p>
                <p>أنا هنا دائماً لخدمتك ومرافقتك في مسيرتك الجامعية. هل لديك أي استفسار آخر ترغب في معرفته؟</p>
            `;
        }

        // 10. Fallback Assistant Response
        return `
            <p>أهلاً بك! لقد فهمت سؤالك حول: <em>"${escapeHtml(rawQuery)}"</em>.</p>
            <p>للحصول على المعلومة الدقيقة، يمكنك اختيار أحد الموضوعات الأكثر طلباً أدناه، أو التواصل الفوري مع قسم شؤون الطلاب:</p>
            <div class="rafiq-action-links">
                <a href="${base}/#colleges" class="rafiq-action-link">🎓 دليل الكليات</a>
                <a href="${base}/search?q=${encodeURIComponent(rawQuery)}" class="rafiq-action-link">🔍 البحث عن "${escapeHtml(rawQuery)}" في الموقع</a>
                <a href="tel:+249183712345" class="rafiq-action-link">📞 اتصال مباشر بالجامعة</a>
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
