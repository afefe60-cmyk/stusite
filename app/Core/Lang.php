<?php

declare(strict_types=1);

/**
 * Bilingual locale manager supporting Arabic (ar, RTL) and English (en, LTR).
 */
final class Lang
{
    public static function current(): string
    {
        $lang = Session::get('lang', 'ar');
        return $lang === 'en' ? 'en' : 'ar';
    }

    public static function isEnglish(): bool
    {
        return self::current() === 'en';
    }

    public static function dir(): string
    {
        return self::isEnglish() ? 'ltr' : 'rtl';
    }

    public static function set(string $locale): void
    {
        Session::put('lang', $locale === 'en' ? 'en' : 'ar');
    }

    public static function t(string $ar, string $en): string
    {
        return self::isEnglish() ? $en : $ar;
    }

    public static function navLabel(string $label): string
    {
        if (!self::isEnglish()) {
            return $label;
        }

        $map = [
            'الرئيسية' => 'Home',
            'الكليات' => 'Colleges',
            'العمادات' => 'Deanships',
            'الإدارات' => 'Administrations',
            'الأخبار' => 'News',
            'الأحداث' => 'Events',
            'المقالات' => 'Articles',
            'عن الجامعة' => 'About STU',
        ];

        return $map[$label] ?? $label;
    }

    public static function collegeName(string $slug, string $arName): string
    {
        if (!self::isEnglish()) {
            return $arName;
        }

        $map = [
            'engineering' => 'Nyala Technical College',
            'computer-science' => 'Kassala Technical College',
            'business-technology' => 'Wad Medani Technical College',
            'aljerf' => 'Al-Jereif East Technical College',
            'almuheiriba' => 'Al-Muheiriba Technical College',
            'kosti' => 'Kosti Technical College',
            'algetaina' => 'Al-Getaina Technical College',
            'port-sudan' => 'Port Sudan Technical College',
            'rabak' => 'Rabak Technical College',
            'alfeij' => 'Al-Feij Technical College',
            'gedaref' => 'Gedaref Technical College',
            'um-rawaba' => 'Um Rawaba Technical College',
            'shendi' => 'Shendi Technical College',
            'al-damazin' => 'Al-Damazin Technical College',
            'dilling' => 'Dilling Technical College',
            'delgo' => 'Delgo Technical College',
            'al-siddiq-ahmed-al-bashir' => 'Al-Siddiq Ahmed Al-Bashir Technical College',
            'kadugli' => 'Kadugli Technical College',
            'faris' => 'Faris Technical College',
            'al-nuba' => 'Al-Nuba Technical College',
            'el-geneina' => 'El Geneina Technical College',
            'el-fasher' => 'El Fasher Technical College',
            'al-golid' => 'Al-Golid Technical College',
            'al-uddayyah' => 'Al-Uddayyah Technical College',
            'berber' => 'Berber Technical College',
            'singa' => 'Singa Technical College',
            'al-siteib' => 'Al-Siteib Technical College',
            'karnoi' => 'Karnoi Technical College',
            'um-dawaban' => 'Um Dawaban Technical College',
            'ambaro' => 'Ambaro Technical College',
            'tayba-al-khawad' => 'Tayba Al-Khawad Technical College',
            'al-lait' => 'Al-Lait Technical College',
            'al-daein' => 'Al-Daein Technical College',
        ];

        return $map[$slug] ?? $arName;
    }

    public static function deanshipName(string $slug, string $arName): string
    {
        if (!self::isEnglish()) {
            return $arName;
        }

        $map = [
            'scientific-affairs' => 'Deanship of Scientific Affairs',
            'student-affairs' => 'Deanship of Student Affairs',
            'libraries' => 'Deanship of Libraries & Digital Resources',
        ];

        return $map[$slug] ?? $arName;
    }

    public static function aboutTab(array $tab): array
    {
        if (!self::isEnglish()) {
            return $tab;
        }

        $key = (string) ($tab['key'] ?? '');
        $map = [
            'vision' => [
                'title' => 'Vision',
                'content' => 'Leadership in technological education, applied research, and effective partnerships serving national and regional development.',
            ],
            'mission' => [
                'title' => 'Mission',
                'content' => 'Delivering distinguished technological higher education, producing applied knowledge, and empowering students with innovation and social responsibility.',
            ],
            'goals' => [
                'title' => 'Goals',
                'content' => 'Advancing academic programs, supporting applied research, expanding industry partnerships, and elevating digital and administrative service quality.',
            ],
        ];

        if (isset($map[$key])) {
            $tab['title'] = $map[$key]['title'];
            $tab['content'] = $map[$key]['content'];
        }

        return $tab;
    }

    public static function term(string $text): string
    {
        if (!self::isEnglish() || $text === '') {
            return $text;
        }

        static $terms = [
            // Sudanese States
            'ولاية الخرطوم' => 'Khartoum State',
            'ولاية البحر الأحمر' => 'Red Sea State',
            'ولاية الجزيرة' => 'Al-Jazirah State',
            'ولاية كسلا' => 'Kassala State',
            'ولاية النيل الأبيض' => 'White Nile State',
            'ولاية القضارف' => 'Gedaref State',
            'ولاية شمال كردفان' => 'North Kordofan State',
            'ولاية جنوب كردفان' => 'South Kordofan State',
            'ولاية غرب كردفان' => 'West Kordofan State',
            'ولاية نهر النيل' => 'River Nile State',
            'ولاية النيل الأزرق' => 'Blue Nile State',
            'الولاية الشمالية' => 'Northern State',
            'ولاية سنار' => 'Sennar State',
            'ولاية جنوب دارفور' => 'South Darfur State',
            'ولاية شمال دارفور' => 'North Darfur State',
            'ولاية غرب دارفور' => 'West Darfur State',
            'ولاية شرق دارفور' => 'East Darfur State',

            // Cities
            'الخرطوم' => 'Khartoum',
            'الخرطوم (شرق النيل)' => 'Khartoum (East Nile)',
            'أم درمان' => 'Omdurman',
            'بورتسودان' => 'Port Sudan',
            'ود مدني' => 'Wad Medani',
            'كسلا' => 'Kassala',
            'نيالا' => 'Nyala',
            'كوستي' => 'Kosti',
            'القطينة' => 'Al-Getaina',
            'ربك' => 'Rabak',
            'المحيريبا' => 'Al-Muheiriba',
            'الفعج' => 'Al-Feij',
            'القضارف' => 'Gedaref',
            'أم روابة' => 'Um Rawaba',
            'شندي' => 'Shendi',
            'الدمازين' => 'Al-Damazin',
            'الدلنج' => 'Dilling',
            'دلقو' => 'Delgo',
            'كادوقلي' => 'Kadugli',
            'فارس' => 'Faris',
            'النوبة' => 'Al-Nuba',
            'الجنينة' => 'El Geneina',
            'الفاشر' => 'El Fasher',
            'القولد' => 'Al-Golid',
            'الأضية' => 'Al-Uddayyah',
            'بربر' => 'Berber',
            'سنجة' => 'Singa',
            'الستيب' => 'Al-Siteib',
            'كرنوي' => 'Karnoi',
            'أم ضوابان' => 'Um Dawaban',
            'أمبرو' => 'Ambaro',
            'طيبة الخواض' => 'Tayba Al-Khawad',
            'اللعيت جار النبي' => 'Al-Lait Jar Al-Nabi',
            'الضعين' => 'Al-Daein',

            // Administrations & Roles
            'إدارة الشؤون العلمية والتعليمية' => 'Academic & Educational Affairs Directorate',
            'إدارة الشؤون المالية والحسابات' => 'Finance & Accounts Directorate',
            'إدارة الموارد البشرية والتدريب' => 'Human Resources & Training Directorate',
            'إدارة تقانة المعلومات والتحول الرقمي' => 'IT & Digital Transformation Directorate',
            'إدارة العلاقات العامة والإعلام والتوثيق' => 'Public Relations, Media & Documentation',
            'إدارة المشروعات والتنمية الهندسية' => 'Projects & Engineering Development Directorate',
            'إدارة شؤون الطلاب والتسجيل' => 'Student Affairs & Registration Unit',
            'إدارة المعامل والورش التطبيقية' => 'Labs & Applied Workshops Unit',
            'وحدة التدريب الميداني والشراكات' => 'Field Training & Partnerships Unit',
            'إدارة الشؤون الإدارية والمالية' => 'Administrative & Financial Affairs Unit',
            'مدير الجامعة' => 'University Vice-Chancellor (President)',
            'نائب مدير الجامعة' => 'Deputy Vice-Chancellor',
            'وكيل الجامعة' => 'University Principal (Provost)',
            'مدير الإدارة' => 'Director',
            'مدير الشؤون العلمية' => 'Director of Academic Affairs',
            'المدير المالي العام' => 'Chief Financial Director',
            'مديرة الموارد البشرية' => 'HR Director',
            'مدير تقانة المعلومات' => 'IT Director',
            'مدير العلاقات العامة والإعلام' => 'PR & Media Director',
            'مدير المشروعات والتنمية' => 'Projects Director',
            'مسجل الكلية' => 'College Registrar',
            'مشرف المعامل والورش' => 'Labs & Workshops Supervisor',
            'منسقة التدريب والشراكات' => 'Training Coordinator',
            'المراقب المالي والإداري' => 'Admin & Financial Controller',
            'مسؤول الوحدة' => 'Unit Head',

            // Degrees, Durations & Faculty Ranks
            'بكالوريوس الشرف' => 'B.Sc. (Honours)',
            'بكالوريوس' => 'Bachelor Degree',
            'دبلوم تقني' => 'Technical Diploma',
            'ماجستير' => 'Master Degree',
            'بكالوريوس تكنولوجيا الهندسة (B.Tech)' => 'B.Tech Engineering Technology',
            'بكالوريوس تكنولوجيا الهندسة' => 'B.Tech Engineering Technology',
            'بكالوريوس الشرف في تكنولوجيا المعلومات' => 'B.Sc. (Hons) Information Technology',
            'بكالوريوس تقنية المعلومات' => 'B.Sc. Information Technology',
            'بكالوريوس تكنولوجيا الهندسة البحرية' => 'B.Tech Marine Engineering',
            'بكالوريوس تكنولوجيا إدارة الموانئ' => 'B.Tech Port Management',
            'بكالوريوس الشرف في الهندسة الإلكترونية' => 'B.Sc. (Hons) Electronic Engineering',
            'بكالوريوس تكنولوجيا الهندسة الكهربائية' => 'B.Tech Electrical Engineering',
            'بكالوريوس تكنولوجيا المساحة' => 'B.Tech Surveying Technology',
            'بكالوريوس تكنولوجيا الهندسة المدنية' => 'B.Tech Civil Engineering',
            'بكالوريوس تكنولوجيا الطاقة النظيفة' => 'B.Tech Clean Energy',
            'بكالوريوس تكنولوجيا هندسة النسيج' => 'B.Tech Textile Engineering',
            'بكالوريوس تكنولوجيا الكيمياء الصناعية' => 'B.Tech Industrial Chemistry',
            'بكالوريوس تكنولوجيا الأعمال' => 'B.Tech Business Technology',
            'بكالوريوس تكنولوجيا الهندسة الميكانيكية' => 'B.Tech Mechanical Engineering',
            'بكالوريوس تكنولوجيا الطاقة' => 'B.Tech Energy Technology',
            '4 سنوات' => '4 Years',
            '5 سنوات' => '5 Years',
            '3 سنوات' => '3 Years',
            '4 سنوات (8 فصول دراسية)' => '4 Years (8 Semesters)',
            'أستاذ كرسي (Professor)' => 'Professor',
            'أستاذ مشارك (Associate Prof.)' => 'Associate Professor',
            'أستاذ مساعد (Assistant Prof.)' => 'Assistant Professor',
            'محاضر وباحث (Lecturer)' => 'Lecturer & Researcher',
            'محاضر (Lecturer)' => 'Lecturer',
            'عضو هيئة تدريس' => 'Faculty Member',
            'دكتوراه' => 'Ph.D.',
            'مقر الكلية' => 'College Campus',
        ];

        return $terms[$text] ?? $text;
    }

    public static function personName(string $name): string
    {
        if (!self::isEnglish() || trim($name) === '') {
            return $name;
        }

        static $names = [
            'بروفيسور الصادق إبراهيم حسن' => 'Prof. Al-Sadiq Ibrahim Hassan',
            'د. هشام مصطفى البشير' => 'Dr. Hisham Mustafa Al-Bashir',
            'د. إحسان عبد الكريم العوض' => 'Dr. Ihsan Abdel-Karim Al-Awad',
            'د. ياسر محجوب أحمد' => 'Dr. Yasser Mahgoub Ahmed',
            'أ. طارق عبد المنعم يوسف' => 'Mr. Tariq Abdel-Moneim Youssef',
            'أ. منى تاج السر الفكي' => 'Ms. Mona Taj Al-Sir Al-Faki',
            'م. أحمد الرشيد الأمين' => 'Eng. Ahmed Al-Rasheed Al-Amin',
            'أ. هشام السماني عمر' => 'Mr. Hisham Al-Samani Omar',
            'م. عبد العظيم عثمان خضر' => 'Eng. Abdel-Azim Osman Khidir',
            'أ. معتصم كمال الدين' => 'Mr. Mutasim Kamal Al-Din',
            'م. إبراهيم فضل الله محجوب' => 'Eng. Ibrahim Fadlallah Mahgoub',
            'د. لمياء الطاهر عبد الرحيم' => 'Dr. Lamia Al-Tahir Abdel-Rahim',
            'أ. صديق عمر البشير' => 'Mr. Siddiq Omar Al-Bashir',
            'بروفيسور معتصم خضر فضل' => 'Prof. Mutasim Khidir Fadl',
            'بروفيسور بكري محمد الحسن' => 'Prof. Bakri Mohammed Al-Hassan',
            'د. سيف الدين إبراهيم عمر' => 'Dr. Saif Al-Din Ibrahim Omar',
            'د. وفاء عبد الرحيم الشريف' => 'Dr. Wafaa Abdel-Rahim Al-Sharif',
            'د. حاتم بابكر النعيم' => 'Dr. Hatim Babiker Al-Naim',
            'م. طارق الصديق الزبير' => 'Eng. Tariq Al-Siddiq Al-Zubair',
            'د. عادل الفكي الشيخ' => 'Dr. Adel Al-Faki Al-Sheikh',
            'د. رندا كمال الدين محجوب' => 'Dr. Randa Kamal Al-Din Mahgoub',
            'د. مصعب عبد القادر حسن' => 'Dr. Musab Abdel-Gadir Hassan',
            'م. يسري النور عثمان' => 'Eng. Yusri Al-Nour Osman',
            'د. الرشيد عوض الكريم محمد' => 'Dr. Al-Rasheed Awad Al-Karim',
            'د. سهام الطيب البدوي' => 'Dr. Siham Al-Tayeb Al-Badawi',
            'د. عمر بشير الجزولي' => 'Dr. Omar Bashir Al-Jazouli',
        ];

        if (isset($names[$name])) {
            return $names[$name];
        }

        // Fallback prefix replacement + clean transliteration for other Arabic names
        $converted = $name;
        $prefixes = [
            'بروفيسور ' => 'Prof. ',
            'أ.د. ' => 'Prof. Dr. ',
            'د. ' => 'Dr. ',
            'م. ' => 'Eng. ',
            'أ. ' => 'Mr./Ms. ',
        ];
        foreach ($prefixes as $arPre => $enPre) {
            if (str_starts_with($converted, $arPre)) {
                $converted = $enPre . substr($converted, strlen($arPre));
                break;
            }
        }

        $trans = [
            'أ' => 'A', 'إ' => 'I', 'آ' => 'A', 'ا' => 'a', 'ب' => 'b', 'ت' => 't', 'ث' => 'th',
            'ج' => 'j', 'ح' => 'h', 'خ' => 'kh', 'د' => 'd', 'ذ' => 'dh', 'ر' => 'r', 'ز' => 'z',
            'س' => 's', 'ش' => 'sh', 'ص' => 's', 'ض' => 'd', 'ط' => 't', 'ظ' => 'z', 'ع' => 'a',
            'غ' => 'gh', 'ف' => 'f', 'ق' => 'q', 'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n',
            'ه' => 'h', 'ة' => 'a', 'و' => 'o', 'ي' => 'i', 'ى' => 'a', 'ئ' => 'e', 'ؤ' => 'o',
            'ء' => '',
        ];
        $converted = strtr($converted, $trans);
        return ucwords($converted);
    }

    public static function deanshipDesc(string $slug, string $arDesc): string
    {
        if (!self::isEnglish()) {
            return $arDesc;
        }

        $map = [
            'scientific-affairs' => 'The highest academic authority overseeing curricula, degree programs, faculty promotions, admissions, registration, and the university academic calendar.',
            'student-affairs' => 'The supportive campus home for students, overseeing housing and dining, healthcare, sports and cultural activities, and student counseling.',
            'libraries' => 'The university’s knowledge and digital repository, supervising central college libraries, research databases, and the electronic thesis archive.',
        ];

        return $map[$slug] ?? $arDesc;
    }

    public static function deanshipDuties(string $slug, string $arDuties): string
    {
        if (!self::isEnglish()) {
            return $arDuties;
        }

        $map = [
            'scientific-affairs' => 'Develop and update curricula across all colleges • Supervise central exams, results approval, and degree certification • Manage faculty appointments and academic promotions • Organize the academic calendar and scientific conferences',
            'student-affairs' => 'Supervise student dormitories and housing in coordination with the National Fund • Support cultural, social, and athletic student activities • Provide financial aid and solidarity support for students in need • Deliver psychological, academic, and career counseling',
            'libraries' => 'Supply college libraries with updated textbooks, references, and scientific journals • Manage the digital library and global research databases • Index and archive university theses and graduation projects electronically • Train researchers and students on academic search and citation skills',
        ];

        return $map[$slug] ?? $arDuties;
    }

    public static function adminDesc(string $arDesc): string
    {
        if (!self::isEnglish()) {
            return $arDesc;
        }

        static $map = [
            'تنسيق المناهج الأكاديمية، متابعة الجداول والامتحانات المركزية، وشؤون ترقيات وتعيين هيئة التدريس.' => 'Coordinating academic curricula, central exam schedules, and faculty appointments and promotions.',
            'إدارة الموازنة العامة للجامعة، الرسوم الدراسية، الحسابات، وصرف استحقاقات المعامل والمشاريع البحثية.' => 'Managing the university budget, tuition fees, accounting, and funding for labs and research projects.',
            'إدارة شؤون الأساتذة والموظفين، تخطيط القوى العاملة، وبرامج التطوير الوظيفي والتدريب المستمر.' => 'Managing faculty and staff affairs, workforce planning, and continuous professional development.',
            'إدارة المنصات الأكاديمية الرقمية، شبكات مجمعات الجامعة، مراكز البيانات، والبوابات والخدمات الإلكترونية.' => 'Managing digital academic platforms, campus networks, data centers, and e-services portals.',
            'التغطية الإعلامية والصحفية، توثيق مسيرة الجامعة، استقبال الوفود الرسمية، وتعزيز الصورة المؤسسية.' => 'Media coverage, university documentation, official delegations reception, and institutional branding.',
            'التخطيط العمراني لمجمعات الجامعة في الولايات، صيانة المعامل والورش، وتطوير البنية التحتية التكنولوجية.' => 'Campus urban planning across states, lab and workshop maintenance, and tech infrastructure upgrades.',
            'استقبال الطلاب الجدد، تسجيل المقررات، استخراج السجلات الأكاديمية وجداول المحاضرات والامتحانات الفصلية.' => 'Onboarding new students, course registration, academic transcripts, and lecture/exam schedules.',
            'تشغيل وصيانة المختبرات التخصصية، تأمين مستلزمات التجارب العملية، وضمان أعلى معايير السلامة المهنية.' => 'Operating and maintaining specialized labs, supplying practical materials, and ensuring occupational safety.',
            'بناء جسور التواصل مع المصانع والشركات الرائدة وتنسيق فترات التدريب الميداني الإلزامي لطلاب التخرج.' => 'Building industry partnerships with leading factories and companies and coordinating mandatory internships.',
            'الإشراف على الخدمات الإدارية والمالية والمخازن وتوفير احتياجات البيئة التعليمية داخل مجمع الكلية.' => 'Supervising administrative and financial services, inventory, and campus facility operations.',
        ];

        return $map[$arDesc] ?? $arDesc;
    }

    public static function contentItem(array $item): array
    {
        if (!self::isEnglish()) {
            return $item;
        }

        $id = (string) ($item['id'] ?? '');
        static $map = [
            'article001' => [
                'title' => 'Fostering Entrepreneurial Thinking Within Technical Programs',
                'excerpt' => 'How multidisciplinary student teams can transform graduation projects into scalable, market-ready ventures.',
            ],
            'event001' => [
                'title' => 'AI & Smart Systems Week at STU',
                'excerpt' => 'Interactive sessions, live demonstrations, and hands-on workshops on intelligent systems and machine learning applications.',
            ],
            'news001' => [
                'title' => 'Launch of the Sustainable Engineering Design Workshop',
                'excerpt' => 'An applied workshop linking engineering design courses directly with modern infrastructure and sustainability challenges.',
            ],
        ];

        if (isset($map[$id])) {
            $item['title'] = $map[$id]['title'];
            $item['excerpt'] = $map[$id]['excerpt'];
        }

        return $item;
    }
}

if (!function_exists('__t')) {
    function __t(string $ar, string $en): string
    {
        return Lang::t($ar, $en);
    }
}
