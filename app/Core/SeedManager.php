<?php

declare(strict_types=1);

/**
 * Handles initial database seeding and idempotent data enrichment.
 */
final class SeedManager
{
    public function __construct(
        private Database $database,
        private ?string $legacyPath = null
    ) {
    }

    public function run(): void
    {
        $this->seedFromLegacyIfNeeded();
        $this->seedDepartmentsIfNeeded();
        $this->enrichSpecializedDepartmentsIfNeeded();
        $this->enrichCollegesLocationIfNeeded();
        $this->ensureCollegeLogosFromAssets();
        $this->seedDeanshipsIfNeeded();
        $this->seedAdministrationsIfNeeded();
        $this->seedLeadershipIfNeeded();
        $this->ensurePresidentProfileAndMessage();
        $this->ensureCleanHeroSlides();
        $this->ensureTopbarNavigationLinks();
        $this->seedFacultyMembersIfNeeded();
        $this->ensureRequiredUsers();
        $this->seedStuPassIfNeeded();
    }

    private function saveSection(string $key, array $payload): void
    {
        $statement = $this->database->pdo()->prepare(
            'INSERT INTO site_sections (section_key, payload)
             VALUES (:section_key, :payload)
             ON DUPLICATE KEY UPDATE payload = VALUES(payload)'
        );
        $statement->execute([
            'section_key' => $key,
            'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function usernameExists(string $username): bool
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT COUNT(*) FROM users WHERE username = :username'
        );
        $statement->execute(['username' => $username]);

        return (int) $statement->fetchColumn() > 0;
    }

    public static function defaultSections(): array
    {
        return (new self(new Database([])))->defaults();
    }
    private function seedFromLegacyIfNeeded(): void
    {
        if (!$this->databaseIsEmpty()) {
            return;
        }

        $seed = $this->loadSeedData();
        $pdo = $this->database->pdo();
        $pdo->beginTransaction();

        try {
            $this->saveSection('hero', $seed['hero'] ?? $this->defaults()['hero']);
            $this->saveSection('site_settings', $seed['site_settings'] ?? $this->defaults()['site_settings']);
            $this->saveSection('about_tabs', $seed['about_tabs'] ?? $this->defaults()['about_tabs']);

            $collegeStatement = $pdo->prepare(
                'INSERT INTO colleges (slug, name, headline, about, dean, subdomain, cover_image, gallery_image)
                 VALUES (:slug, :name, :headline, :about, :dean, :subdomain, :cover_image, :gallery_image)'
            );
            foreach (($seed['colleges'] ?? []) as $college) {
                $collegeStatement->execute([
                    'slug' => (string) ($college['slug'] ?? ''),
                    'name' => (string) ($college['name'] ?? ''),
                    'headline' => (string) ($college['headline'] ?? ''),
                    'about' => (string) ($college['about'] ?? ''),
                    'dean' => (string) ($college['dean'] ?? ''),
                    'subdomain' => (string) ($college['subdomain'] ?? ''),
                    'cover_image' => (string) ($college['cover_image'] ?? ''),
                    'gallery_image' => (string) ($college['gallery_image'] ?? ''),
                ]);
            }

            $userStatement = $pdo->prepare(
                'INSERT INTO users (name, username, password, college_slug, role)
                 VALUES (:name, :username, :password, :college_slug, :role)'
            );
            foreach (($seed['users'] ?? []) as $user) {
                $userStatement->execute([
                    'name' => (string) ($user['name'] ?? ''),
                    'username' => (string) ($user['username'] ?? ''),
                    'password' => (string) ($user['password'] ?? ''),
                    'college_slug' => (string) ($user['college_slug'] ?? ''),
                    'role' => (string) ($user['role'] ?? 'college_editor'),
                ]);
            }

            $contentStatement = $pdo->prepare(
                'INSERT INTO content (id, type, college_slug, title, excerpt, created_at)
                 VALUES (:id, :type, :college_slug, :title, :excerpt, :created_at)'
            );
            foreach (($seed['content'] ?? []) as $item) {
                $contentStatement->execute([
                    'id' => (string) ($item['id'] ?? bin2hex(random_bytes(6))),
                    'type' => (string) ($item['type'] ?? ''),
                    'college_slug' => (string) ($item['college_slug'] ?? ''),
                    'title' => (string) ($item['title'] ?? ''),
                    'excerpt' => (string) ($item['excerpt'] ?? ''),
                    'created_at' => (string) ($item['created_at'] ?? date('Y-m-d')),
                ]);
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    private function seedDepartmentsIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $defaultDepartments = [
            [
                'college_slug' => 'computer-science',
                'name' => 'علوم الحاسوب',
                'degree' => 'بكالوريوس الشرف',
                'duration' => '4 سنوات',
                'description' => 'يهتم بدراسة الخوارزميات، هياكل البيانات، وهندسة النظم الذكية والذكاء الاصطناعي.',
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'هندسة البرمجيات',
                'degree' => 'بكالوريوس الشرف',
                'duration' => '4 سنوات',
                'description' => 'التركيز على دورة حياة تطوير الأنظمة البرمجية الواسعة واختبار البرمجيات وإدارة المشاريع.',
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'تقنية المعلومات والشبكات',
                'degree' => 'بكالوريوس',
                'duration' => '4 سنوات',
                'description' => 'إدارة البنية التحتية للشبكات وأمن المعلومات والحوسبة السحابية.',
            ],
            [
                'college_slug' => 'engineering',
                'name' => 'الهندسة الكهربائية والإلكترونية',
                'degree' => 'بكالوريوس الشرف',
                'duration' => '5 سنوات',
                'description' => 'أنظمة القدرة والطاقة المتجددة وهندسة الاتصالات والأنظمة المدمجة.',
            ],
            [
                'college_slug' => 'engineering',
                'name' => 'الهندسة الميكانيكية وتكنولوجيا التصنيع',
                'degree' => 'بكالوريوس الشرف',
                'duration' => '5 سنوات',
                'description' => 'التصميم الميكانيكي، الديناميكا الحرارية، والروبوتات الصناعية.',
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'نظم المعلومات الإدارية (MIS)',
                'degree' => 'بكالوريوس',
                'duration' => '4 سنوات',
                'description' => 'دمج تقنية المعلومات الحديثة مع استراتيجيات الأعمال واتخاذ القرارات الذكية.',
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'المحاسبة والتمويل الرقمي',
                'degree' => 'بكالوريوس',
                'duration' => '4 سنوات',
                'description' => 'التطبيقات المالية الحديثة، التكنولوجيا المالية (FinTech)، وتدقيق الحسابات.',
            ],
        ];

        $stmt = $pdo->prepare(
            'INSERT INTO departments (college_slug, name, degree, duration, description)
             VALUES (:college_slug, :name, :degree, :duration, :description)'
        );

        foreach ($defaultDepartments as $dept) {
            $stmt->execute($dept);
        }
    }

    private function enrichSpecializedDepartmentsIfNeeded(): void
    {
        $pdo = $this->database->pdo();

        try {
            $deptCols = $pdo->query('SHOW COLUMNS FROM departments')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('courses_json', $deptCols, true)) {
                $pdo->exec('ALTER TABLE departments ADD COLUMN courses_json TEXT NULL AFTER description');
            }
        } catch (\Throwable) {}

        $count = (int) $pdo->query("SELECT COUNT(*) FROM departments WHERE college_slug = 'aljerf'")->fetchColumn();
        if ($count > 0) {
            return;
        }

        $specializedDepartments = [
            // 1. كلية الجريف شرق التقانية
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم هندسة الاتصالات والشبكات',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات (8 فصول دراسية)',
                'description' => 'إعداد مهندسين تقانيين في مجالات هندسة الاتصالات اللاسلكية، شبكات الألياف الضوئية، معالجة الإشارات الرقمية، وأنظمة الاتصالات الصناعية والفضائية.',
                'courses' => [
                    ['code' => 'ELE-311', 'name' => 'معمل هندسة الاتصالات اللاسلكية'],
                    ['code' => 'ENG-302', 'name' => 'معالجة الإشارات الرقمية (DSP)'],
                    ['code' => 'NET-322', 'name' => 'أمن الشبكات والبروتوكولات الصناعية'],
                    ['code' => 'ELE-221', 'name' => 'الكهرومغناطيسية والموجات الدقيقة'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم القوى والآلات الكهربائية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات',
                'description' => 'تخريج كوادر متخصصة في محطات توليد ونقل الطاقة الكهربائية، التمديدات الصناعية الكبرى، محطات التحويل والشبكات الذكية.',
                'courses' => [
                    ['code' => 'ELE-313', 'name' => 'ورشة التمديدات والتحكم الآلي (PLC)'],
                    ['code' => 'ELE-325', 'name' => 'الطاقة المتجددة والخلايا الكهروضوئية'],
                    ['code' => 'ELE-222', 'name' => 'معمل الإلكترونيات الصناعية المتقدمة'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم التحكم والآلات الدقيقة',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات',
                'description' => 'هندسة نظم التحكم الآلي الصناعي، المتحكمات المنطقية المبرمجة، الروبوتات الصناعية، وأجهزة القياس والمعايرة الدقيقة في المصانع.',
                'courses' => [
                    ['code' => 'COM-223', 'name' => 'شبكات الحاسوب الصناعية (SCADA)'],
                    ['code' => 'INS-312', 'name' => 'معمل أجهزة القياس والتحكم التناسبي'],
                    ['code' => 'ROB-401', 'name' => 'تطبيقات الأتمتة والروبوتات الصناعية'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم تكنولوجيا السيارات والمحركات',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات',
                'description' => 'هندسة وتكنولوجيا محركات الديزل والبنزين، تشخيص أعطال السيارات بالحاسوب، والتحول نحو المركبات الهجينة والكهربائية الحديثة.',
                'courses' => [
                    ['code' => 'AUT-211', 'name' => 'معمل الفحص والتشخيص الحاسوبي للمركبات (OBD)'],
                    ['code' => 'AUT-315', 'name' => 'ورشة أنظمة الحقن الإلكتروني والمحركات الهجينة'],
                    ['code' => 'AUT-402', 'name' => 'هندسة نقل القدرة وديناميكا السيارات'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم التبريد والتكييف الصناعي',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات',
                'description' => 'تصميم وتشغيل وصيانة منظومات التبريد المركزي والتجاري، غرف التجميد والتبريد للمنتجات الغذائية والدوائية، ومحطات التكييف الكبرى.',
                'courses' => [
                    ['code' => 'REF-210', 'name' => 'معمل الثرموديناميكا ودورات التبريد'],
                    ['code' => 'HVAC-320', 'name' => 'ورشة أنظمة التكييف المركزي والمبردات المائية (Chillers)'],
                    ['code' => 'REF-405', 'name' => 'التحكم الآلي وترشيد الطاقة في مجمعات التبريد'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم التصنيع الميكانيكي والإنتاج (CNC)',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة (B.Tech)',
                'duration' => '4 سنوات',
                'description' => 'التشغيل الميكانيكي المتقدم، برمجة ماكينات التحكم الرقمي بالحاسوب (CNC)، والتصميم والنمذجة بمساعدة الحاسوب (CAD/CAM).',
                'courses' => [
                    ['code' => 'MEC-215', 'name' => 'ورشة الخراطة والتشغيل الدقيق للمعادن'],
                    ['code' => 'CNC-330', 'name' => 'معمل برمجة وتشغيل ماكينات CNC وCAD/CAM'],
                    ['code' => 'MFG-410', 'name' => 'هندسة المواد وضبط الجودة الصناعية'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم هندسة البرمجيات وتطوير الويب',
                'degree' => 'بكالوريوس الشرف في تكنولوجيا المعلومات',
                'duration' => '4 سنوات',
                'description' => 'تصميم وهندسة البرمجيات المؤسسية، تطوير الأنظمة والتطبيقات السحابية، أمن التطبيقات، وإدارة مشاريع التحول الرقمي.',
                'courses' => [
                    ['code' => 'SWE-212', 'name' => 'معمل هندسة وتطوير النظم البرمجية الكاملة'],
                    ['code' => 'DB-314', 'name' => 'قواعد البيانات الموزعة والحوسبة السحابية'],
                    ['code' => 'SEC-415', 'name' => 'أمن البرمجيات واختبار الاختراق'],
                ]
            ],
            [
                'college_slug' => 'aljerf',
                'name' => 'قسم الشبكات وأمن المعلومات',
                'degree' => 'بكالوريوس الشرف في تكنولوجيا المعلومات',
                'duration' => '4 سنوات',
                'description' => 'بناء وإدارة البنى التحتية للشبكات المتقدمة، الأمن السيبراني، حماية الخوادم، والتحقيق الجنائي الرقمي.',
                'courses' => [
                    ['code' => 'NET-301', 'name' => 'معمل توجيه وتبديل الشبكات المتقدمة (Cisco/CCNA)'],
                    ['code' => 'CYB-340', 'name' => 'معمل الأمن السيبراني وجدران الحماية'],
                    ['code' => 'SRV-412', 'name' => 'إدارة الخوادم الافتراضية والأنظمة السحابية'],
                ]
            ],

            // 2. كلية بورتسودان التقانية
            [
                'college_slug' => 'port-sudan',
                'name' => 'قسم صيانة المحركات والآلات البحرية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة البحرية',
                'duration' => '4 سنوات',
                'description' => 'تشغيل وصيانة محركات الديزل البحرية العملاقة، التوربينات والمراجل البخارية، ومحطات القوى المساعدة على متن السفن والناقلات.',
                'courses' => [
                    ['code' => 'MAR-201', 'name' => 'معمل محركات الديزل البحرية وأنظمة الوقود'],
                    ['code' => 'MAR-310', 'name' => 'ورشة الآلات المساعدة والمضخات البحرية'],
                    ['code' => 'MAR-420', 'name' => 'محاكاة غرف المحركات البحرية والمحاور'],
                ]
            ],
            [
                'college_slug' => 'port-sudan',
                'name' => 'قسم تقنية الموانئ واللوجستيات البحرية',
                'degree' => 'بكالوريوس تكنولوجيا إدارة الموانئ',
                'duration' => '4 سنوات',
                'description' => 'إدارة أرصفة الموانئ، مناولة وتخزين الحاويات، سلاسل الإمداد اللوجستية البحرية، وإجراءات السلامة والأمن البحري الدولي (ISPS Code).',
                'courses' => [
                    ['code' => 'PRT-215', 'name' => 'تشغيل محطات الحاويات ومعدات التفريغ'],
                    ['code' => 'LOG-320', 'name' => 'سلاسل التوريد واللوجستيات البحرية الدولية'],
                    ['code' => 'SAF-401', 'name' => 'السلامة البحرية والامتثال لمعايير IMO وISPS'],
                ]
            ],
            [
                'college_slug' => 'port-sudan',
                'name' => 'قسم الاتصالات والملاحة البحرية والصناعية',
                'degree' => 'بكالوريوس الشرف في الهندسة الإلكترونية',
                'duration' => '4 سنوات',
                'description' => 'أنظمة الرادار، السونار، وأجهزة التوجيه الملاحي الفضائي (GPS/ECDIS)، وشبكات الاستغاثة والسلامة البحرية (GMDSS).',
                'courses' => [
                    ['code' => 'NAV-302', 'name' => 'معمل أجهزة الرادار والملاحة الإلكترونية (ECDIS)'],
                    ['code' => 'COM-318', 'name' => 'أنظمة الاتصالات البحرية والاستغاثة العالمية (GMDSS)'],
                    ['code' => 'SAT-412', 'name' => 'الاتصالات الفضائية البحرية وتتبع السفن (AIS)'],
                ]
            ],
            [
                'college_slug' => 'port-sudan',
                'name' => 'قسم القوى الكهربائية ومعدات الموانئ الساحلية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة الكهربائية',
                'duration' => '4 سنوات',
                'description' => 'صيانة الأوناش العملاقة (Gantry Cranes)، شبكات الضغط العالي بمحطات الموانئ، والأنظمة الكهربائية الساحلية المقاومة للملوحة.',
                'courses' => [
                    ['code' => 'PRT-311', 'name' => 'كهرباء الأوناش والروافع الجسرية بالموانئ'],
                    ['code' => 'ELE-340', 'name' => 'الحماية الكاثودية ومنع التآكل الكهروكيميائي'],
                ]
            ],
            [
                'college_slug' => 'port-sudan',
                'name' => 'قسم نظم المعلومات البحرية والجمركية',
                'degree' => 'بكالوريوس تقنية المعلومات',
                'duration' => '4 سنوات',
                'description' => 'الأنظمة الرقمية للتخليص الجمركي، التتبع الآلي للشحنات، وأمن البيانات وشبكات الاتصال في الموانئ والمنافذ البحرية.',
                'courses' => [
                    ['code' => 'CUS-210', 'name' => 'النظم الإلكترونية لإدارة الموانئ والجمارك'],
                    ['code' => 'NET-325', 'name' => 'شبكات البيانات الساحلية وتأمين المنافذ الرقمية'],
                ]
            ],

            // 3. كلية كسلا التقانية
            [
                'college_slug' => 'computer-science',
                'name' => 'قسم المساحة ونظم المعلومات الجغرافية (GIS)',
                'degree' => 'بكالوريوس تكنولوجيا المساحة',
                'duration' => '4 سنوات',
                'description' => 'الرفع المساحي الطبوغرافي والهندسي باستخدام المحطة الشاملة (Total Station)، تقنيات GPS، والاستشعار عن بعد في تخطيط المدن والمشاريع.',
                'courses' => [
                    ['code' => 'SUR-201', 'name' => 'معمل المساحة الطبوغرافية والمحطة الشاملة (Total Station)'],
                    ['code' => 'GIS-310', 'name' => 'معمل نظم المعلومات الجغرافية والتحليل المكاني (ArcGIS)'],
                    ['code' => 'GPS-415', 'name' => 'المساحة بالأقمار الاصطناعية والاستشعار عن بعد'],
                ]
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'قسم تكنولوجيا البناء والتشييد',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة المدنية',
                'duration' => '4 سنوات',
                'description' => 'إدارة وتكنولوجيا مواقع التشييد، ضبط الجودة والفحص المخبري للخرسانة ومواد البناء، وهندسة الطرق والمنشآت المائية.',
                'courses' => [
                    ['code' => 'CIV-220', 'name' => 'معمل فحص واختبار المواد والخرسانة'],
                    ['code' => 'CON-330', 'name' => 'إدارة وحساب الكميات لمشاريع التشييد'],
                    ['code' => 'RDS-410', 'name' => 'هندسة التربة وتكنولوجيا رصف الطرق'],
                ]
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'قسم الطاقة الشمسية والمتجددة',
                'degree' => 'بكالوريوس تكنولوجيا الطاقة النظيفة',
                'duration' => '4 سنوات',
                'description' => 'تصميم وتركيب وصيانة محطات الطاقة الشمسية الكهروضوئية، أنظمة الضخ الزراعي الشمسي، وبطاريات تخزين الطاقة لمشاريع التنمية.',
                'courses' => [
                    ['code' => 'SOL-215', 'name' => 'معمل الألواح الكهروضوئية ومنظمات الشحن'],
                    ['code' => 'PMP-320', 'name' => 'ورشة أنظمة الضخ الشمسي والري المحوري'],
                    ['code' => 'SOL-425', 'name' => 'تصميم المحطات الشمسية المتصلة بالشبكة (Grid-Tie)'],
                ]
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'قسم القوى والتركيبات الكهربائية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة',
                'duration' => '4 سنوات',
                'description' => 'تمديدات القوى الكهربائية المنزلية والصناعية، حماية شبكات التوزيع، وصيانة المحولات والمولدات الكهربائية.',
                'courses' => [
                    ['code' => 'ELE-230', 'name' => 'ورشة التمديدات الكهربائية الصناعية والقواطع'],
                    ['code' => 'TRN-340', 'name' => 'صيانة المحولات الكهربائية وخطوط النقل'],
                ]
            ],
            [
                'college_slug' => 'computer-science',
                'name' => 'قسم تقنية المعلومات والشبكات',
                'degree' => 'بكالوريوس تقنية المعلومات',
                'duration' => '4 سنوات',
                'description' => 'إدارة قواعد البيانات ونظم المعلومات المؤسسية، الدعم الفني للبنى التحتية، وتأمين الشبكات المحلية والواسعة.',
                'courses' => [
                    ['code' => 'IT-205', 'name' => 'معمل صيانة وتجميع الحاسوب والدعم الفني'],
                    ['code' => 'NET-312', 'name' => 'إدارة شبكات الحاسوب وأمن البيانات'],
                ]
            ],

            // 4. كلية ود مدني التقانية
            [
                'college_slug' => 'business-technology',
                'name' => 'قسم هندسة الغزل والنسيج والصناعات التحويلية',
                'degree' => 'بكالوريوس تكنولوجيا هندسة النسيج',
                'duration' => '4 سنوات',
                'description' => 'تشغيل وصيانة خطوط الغزل الآلي الحديثة، هندسة تراكيب الأقمشة والمنسوجات، وفحص ومراقبة جودة الألياف والقطن السوداني.',
                'courses' => [
                    ['code' => 'TEX-210', 'name' => 'معمل اختبار ومراقبة جودة الألياف والقطن'],
                    ['code' => 'SPN-315', 'name' => 'ورشة ماكينات الغزل والتحضيرات الآلية'],
                    ['code' => 'WVN-420', 'name' => 'تكنولوجيا النسيج الحديث والتراكيب النسجية'],
                ]
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'قسم الصباغة والتجهيز الكيميائي للمنسوجات',
                'degree' => 'بكالوريوس تكنولوجيا الكيمياء الصناعية',
                'duration' => '4 سنوات',
                'description' => 'كيمياء صباغة وطباعة الأقمشة والقطن، التجهيز النهائي واللمعان، والتحكم في المحاليل الكيميائية ومعالجة المياه الصناعية.',
                'courses' => [
                    ['code' => 'DYE-225', 'name' => 'معمل كيمياء الصباغة والطباعة النسجية'],
                    ['code' => 'FIN-335', 'name' => 'تكنولوجيا التجهيز النهائي ومعالجة المنسوجات'],
                    ['code' => 'ENV-410', 'name' => 'معالجة المخلفات السائلة والمياه الصناعية'],
                ]
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'قسم الإنتاج والتصنيع الميكانيكي',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة',
                'duration' => '4 سنوات',
                'description' => 'خطوط الإنتاج الصناعي، تخطيط وجدولة العمليات التصنيعية، الصيانة الوقائية للآلات الصناعية، وضبط الجودة الشاملة.',
                'courses' => [
                    ['code' => 'MFG-212', 'name' => 'ورشة تشكيل وتشغيل المعادن والإنتاج'],
                    ['code' => 'MNT-330', 'name' => 'الصيانة الميكانيكية الوقائية لخطوط المصانع'],
                ]
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'قسم الأنظمة الهيدروليكية والنيوماتيكية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة',
                'duration' => '4 سنوات',
                'description' => 'تصميم وصيانة الدوائر الهيدروليكية والنيوماتيكية، المحابس التناسبية، ونظم نقل القدرة بالسوائل للماكينات الثقيلة والزراعية.',
                'courses' => [
                    ['code' => 'HYD-218', 'name' => 'معمل الدوائر الهيدروليكية وصمامات التحكم'],
                    ['code' => 'PNE-325', 'name' => 'ورشة الهواء المضغوط والأنظمة النيوماتيكية'],
                ]
            ],
            [
                'college_slug' => 'business-technology',
                'name' => 'قسم المحاسبة والتمويل الرقمي (FinTech)',
                'degree' => 'بكالوريوس تكنولوجيا الأعمال',
                'duration' => '4 سنوات',
                'description' => 'المحاسبة الإلكترونية، التكنولوجيا المالية (FinTech)، التحليل المالي الرقمي، وتطبيقات التدقيق المالي الآلي.',
                'courses' => [
                    ['code' => 'ACC-202', 'name' => 'معمل البرمجيات والأنظمة المحاسبية المتكاملة (ERP)'],
                    ['code' => 'FIN-315', 'name' => 'التكنولوجيا المالية والدفع الإلكتروني (FinTech)'],
                ]
            ],

            // 5. كلية نيالا التقانية
            [
                'college_slug' => 'engineering',
                'name' => 'قسم تكنولوجيا الهندسة المدنية وإدارة المياه',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة المدنية',
                'duration' => '4 سنوات',
                'description' => 'هندسة مصادر المياه، حفر وتجهيز الآبار الارتوازية، تصميم السدود الترابية وحصاد مياه الأمطار، وتكنولوجيا مواد البناء المحلية.',
                'courses' => [
                    ['code' => 'WTR-210', 'name' => 'معمل هيدروليكا المياه وحصاد الأمطار'],
                    ['code' => 'WEL-325', 'name' => 'ورشة حفر وصيانة الآبار ومحطات الضخ'],
                    ['code' => 'MAT-415', 'name' => 'تكنولوجيا مواد البناء المحلية واختبارات التربة'],
                ]
            ],
            [
                'college_slug' => 'engineering',
                'name' => 'قسم تكنولوجيا الآلات والميكنة الزراعية',
                'degree' => 'بكالوريوس تكنولوجيا الهندسة الميكانيكية',
                'duration' => '4 سنوات',
                'description' => 'تشغيل وصيانة الجرارات والآلات الزراعية الحديثة، معدات الحصاد والتجهيز، ومحطات الضخ للري المحوري والسطحي.',
                'courses' => [
                    ['code' => 'AGR-215', 'name' => 'ورشة صيانة الجرارات والمحركات الزراعية'],
                    ['code' => 'HRV-330', 'name' => 'ميكنة العمليات الزراعية وآلات الحصاد'],
                ]
            ],
            [
                'college_slug' => 'engineering',
                'name' => 'قسم تكنولوجيا الطاقة الشمسية والكهرباء الريفية',
                'degree' => 'بكالوريوس تكنولوجيا الطاقة',
                'duration' => '4 سنوات',
                'description' => 'منظومات الطاقة الشمسية المنفصلة عن الشبكة (Off-Grid)، إنارة وكهربة القرى والمراكز الريفية، وصيانة المولدات الاحتياطية.',
                'courses' => [
                    ['code' => 'OFF-220', 'name' => 'معمل المنظومات الشمسية المستقلة وبنوك البطاريات'],
                    ['code' => 'GEN-340', 'name' => 'ورشة صيانة وتشغيل مولدات الديزل ومحطات التوزيع'],
                ]
            ],
            [
                'college_slug' => 'engineering',
                'name' => 'قسم تقنية المعلومات والاتصالات الريفية',
                'degree' => 'بكالوريوس تقنية المعلومات',
                'duration' => '4 سنوات',
                'description' => 'شبكات الاتصال اللاسلكي بعيد المدى، نظم الدعم الفني، وربط المؤسسات الصحية والتعليمية بالخدمات الرقمية.',
                'courses' => [
                    ['code' => 'WIR-312', 'name' => 'معمل الشبكات اللاسلكية طويلة المدى (Wireless LAN)'],
                    ['code' => 'SYS-330', 'name' => 'صيانة النظم الحاسوبية والدعم التقني الميداني'],
                ]
            ],
        ];

        $insert = $pdo->prepare(
            'INSERT INTO departments (college_slug, name, degree, duration, description, courses_json)
             VALUES (:college_slug, :name, :degree, :duration, :description, :courses_json)'
        );

        foreach ($specializedDepartments as $dept) {
            $insert->execute([
                'college_slug' => $dept['college_slug'],
                'name' => $dept['name'],
                'degree' => $dept['degree'],
                'duration' => $dept['duration'],
                'description' => $dept['description'],
                'courses_json' => json_encode($dept['courses'], JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    private function enrichCollegesLocationIfNeeded(): void
    {
        $pdo = $this->database->pdo();

        $collegesEnrichment = [
            'engineering' => [
                'state' => 'ولاية الخرطوم',
                'city' => 'الخرطوم (شرق النيل)',
                'address' => 'الجريف شرق، بالقرب من كوبري الجريف، الخرطوم',
                'email' => 'jereif.tech@stu.edu.sd',
                'phone' => '+249 183 712345',
                'logo_image' => 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80"><circle cx="40" cy="40" r="38" fill="%230f2b48" stroke="%23f59e0b" stroke-width="3"/><path d="M40 16 L48 24 L48 34 L56 34 L56 46 L48 46 L48 56 L40 64 L32 56 L32 46 L24 46 L24 34 L32 34 L32 24 Z" fill="%23f59e0b"/><circle cx="40" cy="40" r="10" fill="%230f2b48"/><circle cx="40" cy="40" r="5" fill="%23ffffff"/><text x="40" y="73" font-size="7" font-family="sans-serif" text-anchor="middle" fill="%23ffffff" font-weight="bold">الجريف التقانية</text></svg>',
            ],
            'computer-science' => [
                'state' => 'ولاية البحر الأحمر',
                'city' => 'بورتسودان',
                'address' => 'حي الثورة، شارع الميناء الرئيسي، بورتسودان',
                'email' => 'cs.portsudan@stu.edu.sd',
                'phone' => '+249 311 823456',
                'logo_image' => 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80"><circle cx="40" cy="40" r="38" fill="%23064e3b" stroke="%2310b981" stroke-width="3"/><rect x="25" y="24" width="30" height="22" rx="3" fill="none" stroke="%23ffffff" stroke-width="2.5"/><path d="M30 46 L30 54 M50 46 L50 54 M24 54 L56 54" stroke="%2310b981" stroke-width="2.5" stroke-linecap="round"/><circle cx="40" cy="35" r="4" fill="%2310b981"/><text x="40" y="73" font-size="7" font-family="sans-serif" text-anchor="middle" fill="%23ffffff" font-weight="bold">تقانة المعلومات</text></svg>',
            ],
            'business-technology' => [
                'state' => 'ولاية الجزيرة',
                'city' => 'ود مدني',
                'address' => 'مجمع الكليات، شارع النيل، حي الأندلس، ود مدني',
                'email' => 'business.madani@stu.edu.sd',
                'phone' => '+249 511 845678',
                'logo_image' => 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80"><circle cx="40" cy="40" r="38" fill="%231e1b4b" stroke="%23818cf8" stroke-width="3"/><path d="M25 50 L35 38 L45 44 L55 26" fill="none" stroke="%23f59e0b" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><polyline points="48,26 55,26 55,33" fill="none" stroke="%23f59e0b" stroke-width="3.5" stroke-linecap="round"/><circle cx="25" cy="50" r="2.5" fill="%23ffffff"/><circle cx="35" cy="38" r="2.5" fill="%23ffffff"/><circle cx="45" cy="44" r="2.5" fill="%23ffffff"/><circle cx="55" cy="26" r="3.5" fill="%23ffffff"/><text x="40" y="73" font-size="7" font-family="sans-serif" text-anchor="middle" fill="%23ffffff" font-weight="bold">العلوم الإدارية</text></svg>',
            ],
        ];

        foreach ($collegesEnrichment as $slug => $data) {
            $stmt = $pdo->prepare('SELECT id, logo_image, email FROM colleges WHERE slug = :slug');
            $stmt->execute(['slug' => $slug]);
            $col = $stmt->fetch();
            if ($col) {
                if (empty($col['logo_image']) || $col['email'] === 'info@stu.edu.sd') {
                    $updateStmt = $pdo->prepare(
                        'UPDATE colleges SET 
                            logo_image = CASE WHEN logo_image = "" OR logo_image IS NULL THEN :logo ELSE logo_image END,
                            state = :state,
                            city = :city,
                            address = :address,
                            email = :email,
                            phone = :phone
                         WHERE slug = :slug'
                    );
                    $updateStmt->execute([
                        'slug' => $slug,
                        'logo' => $data['logo_image'],
                        'state' => $data['state'],
                        'city' => $data['city'],
                        'address' => $data['address'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                    ]);
                }
            }
        }
    }

    private function ensureCollegeLogosFromAssets(): void
    {
        $pdo = $this->database->pdo();
        $logosDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'colleges' . DIRECTORY_SEPARATOR . 'logos';
        if (!is_dir($logosDir)) {
            return;
        }

        $rows = $pdo->query('SELECT id, slug, logo_image FROM colleges')->fetchAll(PDO::FETCH_ASSOC);
        if (!is_array($rows)) {
            return;
        }

        $updateStmt = $pdo->prepare('UPDATE colleges SET logo_image = :logo_image WHERE id = :id');
        foreach ($rows as $row) {
            $slug = trim((string) ($row['slug'] ?? ''));
            $currentLogo = trim((string) ($row['logo_image'] ?? ''));
            if ($slug === '' || $currentLogo !== '') {
                continue;
            }

            foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
                $candidate = $logosDir . DIRECTORY_SEPARATOR . $slug . '.' . $ext;
                if (is_file($candidate)) {
                    $updateStmt->execute([
                        'id' => (int) $row['id'],
                        'logo_image' => '/public/assets/images/colleges/logos/' . $slug . '.' . $ext,
                    ]);
                    break;
                }
            }
        }
    }

    private function seedDeanshipsIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM deanships')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $deanships = [
            [
                'slug' => 'admissions',
                'name' => 'عمادة القبول والتسجيل',
                'dean_name' => 'د. عثمان الفاتح البشير',
                'icon' => '📋',
                'description' => 'صرح الإشراف الأكاديمي المباشر على سياسات القبول والتنسيق الجامعي، وتنظيم إجراءات تسجيل الطلاب وحفظ السجلات والشهادات الأكاديمية.',
                'duties' => 'إدارة بوابات القبول والتنسيق المركزي • إصدار البطاقات الجامعية والسجلات الأكاديمية • تصديق ومعادلة الشهادات والوثائق للخريجين • متابعة التحويل والانتقال بين الكليات والجامعات',
                'contact_email' => 'admissions@stu.edu.sd',
            ],
            [
                'slug' => 'student-affairs',
                'name' => 'عمادة شؤون الطلاب',
                'dean_name' => 'د. عمار عبد الوهاب الطاهر',
                'icon' => '🎓',
                'description' => 'البيت الجامعي الراعي لمجتمع الطلاب، والمشرف على الأنشطة اللاصفية، الرعاية الاجتماعية والصحية، والخدمات السكنية والإعاشة.',
                'duties' => 'الإشراف على الإسكان الجامعي والمدن الجامعية • رعاية الأنشطة الثقافية والرياضية والاجتماعية • التنسيق مع الصندوق القومي لرعاية الطلاب • تقديم الدعم والإرشاد النفسي والأكاديمي للطلاب',
                'contact_email' => 'student.affairs@stu.edu.sd',
            ],
            [
                'slug' => 'scientific-research',
                'name' => 'عمادة البحث العلمي والابتكار',
                'dean_name' => 'بروفيسور الصادق إبراهيم حسن',
                'icon' => '🔬',
                'description' => 'حاضنة الإبداع والاكتشافات التكنولوجية بالجامعة، تهدف لتوجيه الأبحاث الأكاديمية لحل المشكلات الصناعية والتنموية بالسودان.',
                'duties' => 'تمويل ودعم المشاريع البحثية التطبيقية • تسجيل وحماية براءات الاختراع والابتكارات الصناعية • إصدار المجلات العلمية المحكمة للجامعة • بناء الشراكات البحثية مع المراكز الدولية والقطاع الصناعي',
                'contact_email' => 'research@stu.edu.sd',
            ],
            [
                'slug' => 'graduate-studies',
                'name' => 'عمادة الدراسات العليا',
                'dean_name' => 'د. نادية كمال مصطفى',
                'icon' => '📜',
                'description' => 'المظلة الأكاديمية لبرامج الدبلوم العالي والماجستير المهني والتقني، وإعداد الباحثين والخبراء المتخصصين لقيادة التنمية المعرفية.',
                'duties' => 'الإشراف على قبول وإجازة برامج الدراسات العليا • متابعة لجان المناقشة وسيمنارات الرسائل الأكاديمية • تطوير برامج الماجستير التقني الموجه لسوق العمل • تعزيز تبادل الباحثين مع الجامعات الشريكة',
                'contact_email' => 'graduate@stu.edu.sd',
            ],
            [
                'slug' => 'quality-assurance',
                'name' => 'عمادة التطوير وضمان الجودة',
                'dean_name' => 'د. مجدي صديق النور',
                'icon' => '⭐',
                'description' => 'حارس المعايير الأكاديمية والمؤسسية، يضمن مواكبة الخطط الدراسية والمختبرات لأحدث مواصفات الجودة والاعتماد الوطني والدولي.',
                'duties' => 'تطبيق معايير الهيئة الوطنية للتقويم والاعتماد • تقييم الأداء التدريسي والبرامجي دورياً • تنظيم ورش التدريب المهني لأعضاء هيئة التدريس • قياس مخرجات التعلم ورضا المستفيدين من الطلاب وأرباب العمل',
                'contact_email' => 'quality@stu.edu.sd',
            ],
        ];

        $stmt = $pdo->prepare(
            'INSERT INTO deanships (slug, name, dean_name, icon, description, duties, contact_email)
             VALUES (:slug, :name, :dean_name, :icon, :description, :duties, :contact_email)'
        );
        foreach ($deanships as $d) {
            $stmt->execute($d);
        }
    }

    private function seedAdministrationsIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM administrations')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $admins = [
            // University Level Administrations
            [
                'college_slug' => '',
                'supervisor_office' => 'provost',
                'name' => 'إدارة الشؤون المالية والحسابات',
                'manager_name' => 'أ. طارق عبد المنعم يوسف',
                'role_title' => 'المدير المالي العام',
                'icon' => '💰',
                'description' => 'إدارة الموازنة العامة للجامعة، الرسوم الدراسية، الحسابات، وصرف استحقاقات المعامل والمشاريع البحثية.',
                'contact_info' => 'finance@stu.edu.sd | داخلي: 104',
            ],
            [
                'college_slug' => '',
                'supervisor_office' => 'provost',
                'name' => 'إدارة الموارد البشرية والتدريب',
                'manager_name' => 'أ. منى تاج السر الفكي',
                'role_title' => 'مديرة الموارد البشرية',
                'icon' => '👥',
                'description' => 'إدارة شؤون الأساتذة والموظفين، تخطيط القوى العاملة، وبرامج التطوير الوظيفي والتدريب المستمر.',
                'contact_info' => 'hr@stu.edu.sd | داخلي: 106',
            ],
            [
                'college_slug' => '',
                'supervisor_office' => 'deputy_president',
                'name' => 'إدارة تقانة المعلومات والتحول الرقمي',
                'manager_name' => 'م. أحمد الرشيد الأمين',
                'role_title' => 'مدير تقانة المعلومات',
                'icon' => '💻',
                'description' => 'إدارة المنصات الأكاديمية الرقمية، شبكات مجمعات الجامعة، مراكز البيانات، والبوابات والخدمات الإلكترونية.',
                'contact_info' => 'it@stu.edu.sd | داخلي: 108',
            ],
            [
                'college_slug' => '',
                'supervisor_office' => 'president',
                'name' => 'إدارة العلاقات العامة والإعلام والتوثيق',
                'manager_name' => 'أ. هشام السماني عمر',
                'role_title' => 'مدير العلاقات العامة والإعلام',
                'icon' => '📢',
                'description' => 'التغطية الإعلامية والصحفية، توثيق مسيرة الجامعة، استقبال الوفود الرسمية، وتعزيز الصورة المؤسسية.',
                'contact_info' => 'media@stu.edu.sd | داخلي: 110',
            ],
            [
                'college_slug' => '',
                'supervisor_office' => 'provost',
                'name' => 'إدارة المشروعات والتنمية الهندسية',
                'manager_name' => 'م. عبد العظيم عثمان خضر',
                'role_title' => 'مدير المشروعات والتنمية',
                'icon' => '🏗️',
                'description' => 'التخطيط العمراني لمجمعات الجامعة في الولايات، صيانة المعامل والورش، وتطوير البنية التحتية التكنولوجية.',
                'contact_info' => 'projects@stu.edu.sd | داخلي: 112',
            ],
        ];

        // College Level Administrations
        $collegeSlugs = ['engineering', 'computer-science', 'business-technology'];
        foreach ($collegeSlugs as $slug) {
            $admins[] = [
                'college_slug' => $slug,
                'name' => 'إدارة شؤون الطلاب والتسجيل',
                'manager_name' => 'أ. معتصم كمال الدين',
                'role_title' => 'مسجل الكلية',
                'icon' => '📋',
                'description' => 'استقبال الطلاب الجدد، تسجيل المقررات، استخراج السجلات الأكاديمية وجداول المحاضرات والامتحانات الفصلية.',
                'contact_info' => 'registration.' . $slug . '@stu.edu.sd',
            ];
            $admins[] = [
                'college_slug' => $slug,
                'name' => 'إدارة المعامل والورش التطبيقية',
                'manager_name' => 'م. إبراهيم فضل الله محجوب',
                'role_title' => 'مشرف المعامل والورش',
                'icon' => '🔬',
                'description' => 'تشغيل وصيانة المختبرات التخصصية، تأمين مستلزمات التجارب العملية، وضمان أعلى معايير السلامة المهنية.',
                'contact_info' => 'labs.' . $slug . '@stu.edu.sd',
            ];
            $admins[] = [
                'college_slug' => $slug,
                'name' => 'وحدة التدريب الميداني والشراكات',
                'manager_name' => 'د. لمياء الطاهر عبد الرحيم',
                'role_title' => 'منسقة التدريب والشراكات',
                'icon' => '🤝',
                'description' => 'بناء جسور التواصل مع المصانع والشركات الرائدة وتنسيق فترات التدريب الميداني الإلزامي لطلاب التخرج.',
                'contact_info' => 'internship.' . $slug . '@stu.edu.sd',
            ];
            $admins[] = [
                'college_slug' => $slug,
                'name' => 'إدارة الشؤون الإدارية والمالية',
                'manager_name' => 'أ. صديق عمر البشير',
                'role_title' => 'المراقب المالي والإداري',
                'icon' => '💼',
                'description' => 'الإشراف على الخدمات الإدارية والمالية والمخازن وتوفير احتياجات البيئة التعليمية داخل مجمع الكلية.',
                'contact_info' => 'admin.' . $slug . '@stu.edu.sd',
            ];
        }

        $stmt = $pdo->prepare(
            'INSERT INTO administrations (college_slug, supervisor_office, name, manager_name, role_title, icon, description, contact_info)
             VALUES (:college_slug, :supervisor_office, :name, :manager_name, :role_title, :icon, :description, :contact_info)'
        );
        foreach ($admins as $a) {
            $a['supervisor_office'] = $a['supervisor_office'] ?? 'president';
            $stmt->execute($a);
        }
    }

    private const DEFAULT_PRESIDENT_MESSAGE = "مرحباً بكم في جامعة السودان التقانية، ومرحباً بكم زواراً لصفحة الجامعة الإلكترونية. وإنابةً عن كل العاملين في الجامعة وبكل السرور والفخر أقدم لكم المعلومات الأساسية والمفصلة عن الجامعة.\n\nتأسست جامعة السودان التقانية في العام 2016، ولكنها ورثت عدداً من الكليات يعود تأسيسها للعام 2002 والمنتشرة في كل السودان؛ الأمر الذي جعل الجامعة جامعةً قومية حقيقية بحكم أن الكليات موزعة في كل الولايات، وأن التعليم التقني تم توطينه ونشره في قطاع واسع من المجتمع المحلي.\n\nجامعة السودان التقانية تُعتبر نسبياً حديثة ومهتمة بالتعليم التقني والتقاني، وهي الأولى ضمن 32 جامعة حكومية في السودان، وتأمل أن تكون في طليعة مقدمي برامج التعليم المعتمد على التقنية ومخرجاته في التخصصات الهندسية والزراعية والصحية والخدمية. كما أتمنى بزيارتكم لصفحتنا أن نكون قادرين على مشاركتكم بمعلومات الكليات واللوائح والأسس الجامعية؛ حيث ستجدون معلومات عن المناهج والبرامج المقدمة من الجامعة، والتي صُممت لتلبي رغبات الطلاب وحاجات المجتمع والتنمية في بلد نامٍ كالسودان.\n\nالطلاب في جامعة السودان التقانية غالباً سيستمتعون باستخدام معينات حديثة ومشابهة لتلك المتاحة في حقل العمل، وسيدرسون بواسطة أساتذة أكفاء وخبراء في بيئة تساعد على إعدادهم لسوق العمل. أخيراً، أود أن أشجعكم لإمضاء وقت في السياحة في صفحة الجامعة لأخذ صورة جيدة عن الجامعة، وأرجو صادقاً أن تجدوا في صفحتنا كل مفيد، وألا تترددوا في الاتصال بأي من منسوبي الجامعة لمزيد من المعلومات. مع وافر الشكر.";

    private function ensurePresidentProfileAndMessage(): void
    {
        $pdo = $this->database->pdo();
        $stmt = $pdo->prepare('SELECT person_name, message FROM university_leadership WHERE office_key = "president" LIMIT 1');
        $stmt->execute();
        $row = $stmt->fetch();
        if (!is_array($row)) {
            return;
        }

        $currentName = trim((string) ($row['person_name'] ?? ''));
        $currentMsg = trim((string) ($row['message'] ?? ''));
        $legacyNames = ['', 'مدير الجامعة', 'بروفيسور مدير جامعة السودان التقانية'];
        $legacyMsg = 'القيادة التنفيذية والأكاديمية العليا للجامعة ورئاسة مجلسها وتوجيه استراتيجيتها الوطنية في التعليم التقاني.';

        $newName = in_array($currentName, $legacyNames, true) ? 'بروفيسور صلاح قاسم أحمد' : $currentName;
        $newMsg = ($currentMsg === '' || $currentMsg === $legacyMsg) ? self::DEFAULT_PRESIDENT_MESSAGE : $currentMsg;

        $update = $pdo->prepare(
            'UPDATE university_leadership
             SET person_name = :person_name,
                 person_name_en = :person_name_en,
                 message = :message
             WHERE office_key = "president"'
        );
        $update->execute([
            'person_name' => $newName,
            'person_name_en' => 'Prof. Salah Qasim Ahmed',
            'message' => $newMsg,
        ]);
    }

    private function seedLeadershipIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM university_leadership')->fetchColumn();
        if ($count > 0) {
            return;
        }

        // One-time cleanup: Academic Affairs is a Deanship only, not an Administration
        $pdo->exec('DELETE FROM administrations WHERE name LIKE "%الشؤون العلمية%" AND (college_slug = "" OR college_slug IS NULL)');
        $pdo->exec('UPDATE administrations SET icon = "💰" WHERE icon = "🪙"');
        $pdo->exec('UPDATE administrations SET supervisor_office = "provost" WHERE (college_slug = "" OR college_slug IS NULL) AND (name LIKE "%المالية%" OR name LIKE "%الموارد البشرية%" OR name LIKE "%المشروعات%" OR name LIKE "%الهندسية%")');
        $pdo->exec('UPDATE administrations SET supervisor_office = "deputy_president" WHERE (college_slug = "" OR college_slug IS NULL) AND (name LIKE "%تقان%" OR name LIKE "%المعلومات%")');

        $leaders = [
            [
                'office_key' => 'president',
                'office_title' => 'مدير الجامعة',
                'office_title_en' => 'University Vice-Chancellor (President)',
                'person_name' => 'بروفيسور صلاح قاسم أحمد',
                'person_name_en' => 'Prof. Salah Qasim Ahmed',
                'photo_path' => '',
                'message' => self::DEFAULT_PRESIDENT_MESSAGE,
                'email' => 'president@stu.edu.sd',
                'phone' => '+249 183 712345',
                'display_order' => 1,
            ],
            [
                'office_key' => 'deputy_president',
                'office_title' => 'نائب مدير الجامعة',
                'office_title_en' => 'Deputy Vice-Chancellor',
                'person_name' => 'نائب مدير الجامعة',
                'person_name_en' => 'Deputy Vice-Chancellor of STU',
                'photo_path' => '',
                'message' => 'الإشراف على تطوير البرامج التقانية والتحول الرقمي والبحث التطبيقي وشراكات الكليات والقطاعات الإنتاجية.',
                'email' => 'deputy@stu.edu.sd',
                'phone' => '+249 183 712345',
                'display_order' => 2,
            ],
            [
                'office_key' => 'provost',
                'office_title' => 'وكيل الجامعة',
                'office_title_en' => 'University Principal (Provost)',
                'person_name' => 'وكيل جامعة السودان التقانية',
                'person_name_en' => 'University Principal of STU',
                'photo_path' => '',
                'message' => 'الإشراف الإداري والمالي والهندسي على موارد الجامعة، التخطيط المالي، الموارد البشرية، والمنشآت بالولايات.',
                'email' => 'provost@stu.edu.sd',
                'phone' => '+249 183 712345',
                'display_order' => 3,
            ],
        ];

        $stmt = $pdo->prepare(
            'INSERT INTO university_leadership (office_key, office_title, office_title_en, person_name, person_name_en, photo_path, message, email, phone, display_order)
             VALUES (:office_key, :office_title, :office_title_en, :person_name, :person_name_en, :photo_path, :message, :email, :phone, :display_order)'
        );
        foreach ($leaders as $l) {
            $stmt->execute($l);
        }
    }

    private function ensureCleanHeroSlides(): void
    {
        $pdo = $this->database->pdo();
        $stmt = $pdo->prepare('SELECT payload FROM site_sections WHERE section_key = :key LIMIT 1');
        $stmt->execute(['key' => 'hero']);
        $raw = $stmt->fetchColumn();
        if (!is_string($raw) || $raw === '') {
            return;
        }

        $hero = json_decode($raw, true);
        if (!is_array($hero) || !is_array($hero['slides'] ?? null)) {
            return;
        }

        $legacyUnsplashMap = [
            'photo-1523050854058' => '/public/assets/images/hero/slide1.jpg',
            'photo-1562774053' => '/public/assets/images/hero/slide2.jpg',
            'photo-1513258496099' => '/public/assets/images/hero/slide3.jpg',
        ];
        $legacyCopyUpgrades = [
            'جامعة السودان التقانية' => [
                'badge' => 'جامعة السودان التقانية • صرح رائد في التعليم التكنولوجي والتطبيقي',
                'title' => 'نبني كفاءات المستقبل.. ونقود مسيرة الابتكار التقني',
                'caption' => 'منظومة تعليمية متقدمة تجمع بين التحصيل الأكاديمي الرصين والتدريب العملي الميداني، لإعداد خريجين مؤهلين يقودون سوق العمل والتنمية في السودان.',
            ],
            'كليات متعددة وتخصصات نوعية' => [
                'badge' => 'البرامج الأكاديمية والمهنية • جودة التعليم والاعتماد',
                'title' => 'تخصصات تقنية وهندسية تستجيب لاحتياجات التنمية',
                'caption' => 'برامج دراسية معتمدة ترتكز على معايير الجودة العالمية، تمنح الطلاب المهارات التطبيقية التي تضمن جاهزيتهم للمنافسة محلياً ودولياً.',
            ],
            'بحث علمي وابتكار' => [
                'badge' => 'البحث العلمي والشراكات • خدمة المجتمع والصناعة',
                'title' => 'شراكات استراتيجية تدعم البحث والتطبيق',
                'caption' => 'تعاون متواصل مع القطاعات الصناعية والمؤسسات المهنية لربط أبحاث الجامعة بالواقع الإنتاجي ودعم الابتكار المجتمعي.',
            ],
        ];

        $changed = false;
        foreach ($hero['slides'] as $idx => $slide) {
            if (!is_array($slide)) {
                continue;
            }
            $img = trim((string) ($slide['image'] ?? ''));
            foreach ($legacyUnsplashMap as $needle => $localImg) {
                if (str_contains($img, (string) $needle)) {
                    $hero['slides'][$idx]['image'] = $localImg;
                    $changed = true;
                    break;
                }
            }

            $oldTitle = trim((string) ($slide['title'] ?? ''));
            if (isset($legacyCopyUpgrades[$oldTitle])) {
                $upgrade = $legacyCopyUpgrades[$oldTitle];
                $hero['slides'][$idx]['title'] = $upgrade['title'];
                $hero['slides'][$idx]['caption'] = $upgrade['caption'];
                if (trim((string) ($slide['badge'] ?? '')) === '') {
                    $hero['slides'][$idx]['badge'] = $upgrade['badge'];
                }
                $changed = true;
            }
        }

        if ($changed) {
            $this->saveSection('hero', $hero);
        }
    }

    private function ensureTopbarNavigationLinks(): void
    {
        $pdo = $this->database->pdo();
        $stmt = $pdo->prepare('SELECT payload FROM site_sections WHERE section_key = :key LIMIT 1');
        $stmt->execute(['key' => 'site_settings']);
        $raw = $stmt->fetchColumn();

        if (!is_string($raw) || $raw === '') {
            return;
        }

        $settings = json_decode($raw, true);
        if (!is_array($settings)) {
            return;
        }

        $links = is_array($settings['topbar_links'] ?? null) ? $settings['topbar_links'] : [];
        $hasDeanships = false;
        $hasAdministrations = false;
        foreach ($links as $item) {
            $u = rtrim(trim((string) ($item['url'] ?? '')), '/');
            $lbl = trim((string) ($item['label'] ?? ''));
            if ($u === '/deanships' || $lbl === 'العمادات') {
                $hasDeanships = true;
            }
            if ($u === '/administrations' || $lbl === 'الإدارات') {
                $hasAdministrations = true;
            }
        }

        if ($hasDeanships && $hasAdministrations) {
            return;
        }

        $updated = [];
        $inserted = false;
        $insertMissing = static function () use (&$updated, &$inserted, $hasDeanships, $hasAdministrations): void {
            if ($inserted) {
                return;
            }
            if (!$hasDeanships) {
                $updated[] = ['label' => 'العمادات', 'url' => '/deanships'];
            }
            if (!$hasAdministrations) {
                $updated[] = ['label' => 'الإدارات', 'url' => '/administrations'];
            }
            $inserted = true;
        };

        foreach ($links as $item) {
            $updated[] = $item;
            $u = rtrim(trim((string) ($item['url'] ?? '')), '/');
            $lbl = trim((string) ($item['label'] ?? ''));
            if ($u === '/#colleges' || $lbl === 'الكليات') {
                $insertMissing();
            }
        }

        if (!$inserted) {
            $head = array_slice($updated, 0, 1);
            $tail = array_slice($updated, 1);
            $toAdd = [];
            if (!$hasDeanships) {
                $toAdd[] = ['label' => 'العمادات', 'url' => '/deanships'];
            }
            if (!$hasAdministrations) {
                $toAdd[] = ['label' => 'الإدارات', 'url' => '/administrations'];
            }
            $updated = array_merge($head, $toAdd, $tail);
        }

        $settings['topbar_links'] = $updated;
        $this->saveSection('site_settings', $settings);
    }

    private function seedFacultyMembersIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM faculty_members')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $faculty = [
            // Engineering College
            [
                'college_slug' => 'engineering',
                'department_name' => 'الهندسة الكهربائية والإلكترونية',
                'name' => 'بروفيسور بكري محمد الحسن',
                'title' => 'أستاذ كرسي (Professor)',
                'degree' => 'دكتوراه هندسة القوى الكهربائية والطاقة المتجددة (جامعة مانشستر)',
                'specialization' => 'أنظمة الشبكات الكهربائية الذكية وتوليد الطاقة المستدامة',
                'email' => 'bakri.hassan@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'engineering',
                'department_name' => 'الهندسة الميكانيكية وتكنولوجيا التصنيع',
                'name' => 'د. سيف الدين إبراهيم عمر',
                'title' => 'أستاذ مشارك (Associate Prof.)',
                'degree' => 'دكتوراه هندسة الميكاترونكس والروبوتات (جامعة درسدن للتقنية)',
                'specialization' => 'الأنظمة الروبوتية الصناعية والأتمتة الذكية لخطوط الإنتاج',
                'email' => 'saif.omar@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'engineering',
                'department_name' => 'الهندسة الكهربائية والإلكترونية',
                'name' => 'د. وفاء عبد الرحيم الشريف',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه الهندسة الطبية الحيوية والأنظمة الحيوية (جامعة القاهرة)',
                'specialization' => 'تصميم ومعايرة الأجهزة الطبية ومعالجة الإشارات الرقمية',
                'email' => 'wafaa.alsharif@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'engineering',
                'department_name' => 'الهندسة الميكانيكية وتكنولوجيا التصنيع',
                'name' => 'د. حاتم بابكر النعيم',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه الهندسة الكيميائية وتكرير البترول (جامعة الخرطوم)',
                'specialization' => 'تكنولوجيا البوليمرات والعمليات الصناعية النظيفة',
                'email' => 'hatim.alnaeim@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'engineering',
                'department_name' => 'الهندسة الكهربائية والإلكترونية',
                'name' => 'م. طارق الصديق الزبير',
                'title' => 'محاضر وباحث (Lecturer)',
                'degree' => 'ماجستير هندسة الإلكترونيات والأنظمة المدمجة (جامعة السودان)',
                'specialization' => 'إنترنت الأشياء (IoT) والمعالجات الدقيقة المدمجة',
                'email' => 'tariq.alzubeir@stu.edu.sd',
                'avatar_image' => '',
            ],

            // Computer Science College
            [
                'college_slug' => 'computer-science',
                'department_name' => 'علوم الحاسوب',
                'name' => 'د. عادل الفكي الشيخ',
                'title' => 'أستاذ مشارك (Associate Prof.)',
                'degree' => 'دكتوراه علوم الحاسوب والذكاء الاصطناعي (جامعة أوتاوا)',
                'specialization' => 'تعلم الآلة، معالجة اللغات الطبيعية، والخوارزميات المتقدمة',
                'email' => 'adil.alsheikh@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'computer-science',
                'department_name' => 'تقنية المعلومات والشبكات',
                'name' => 'د. رندا كمال الدين محجوب',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه أمن المعلومات والشبكات السحابية (جامعة كوالالمبور)',
                'specialization' => 'الأمن السيبراني، اختبار الاختراق، وبروتوكولات التشفير',
                'email' => 'randa.kamal@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'computer-science',
                'department_name' => 'هندسة البرمجيات',
                'name' => 'د. مصعب عبد القادر حسن',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه نظم المعلومات وتنقيب البيانات (جامعة النيلين)',
                'specialization' => 'تحليل البيانات الضخمة (Big Data) وهندسة معمارية النظم السحابية',
                'email' => 'musab.abdelgadir@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'computer-science',
                'department_name' => 'هندسة البرمجيات',
                'name' => 'م. يسري النور عثمان',
                'title' => 'محاضر (Lecturer)',
                'degree' => 'ماجستير هندسة البرمجيات الموزعة (جامعة الجزيرة)',
                'specialization' => 'تطوير تطبيقات الويب الحديثة وحلول الحوسبة عالية الأداء',
                'email' => 'yosri.alnoor@stu.edu.sd',
                'avatar_image' => '',
            ],

            // Business Technology College
            [
                'college_slug' => 'business-technology',
                'department_name' => 'نظم المعلومات الإدارية (MIS)',
                'name' => 'د. الرشيد عوض الكريم محمد',
                'title' => 'أستاذ مشارك (Associate Prof.)',
                'degree' => 'دكتوراه نظم المعلومات الإدارية والتحول الرقمي',
                'specialization' => 'استراتيجيات التحول الرقمي وإدارة سلاسل القيمة المؤسسية',
                'email' => 'alrasheed.awad@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'business-technology',
                'department_name' => 'المحاسبة والتمويل الرقمي',
                'name' => 'د. سهام الطيب البدوي',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه المحاسبة والتمويل الرقمي والتكنولوجيا المالية',
                'specialization' => 'التكنولوجيا المالية (FinTech)، التحليل المالي، والتدقيق الإلكتروني',
                'email' => 'siham.albadawi@stu.edu.sd',
                'avatar_image' => '',
            ],
            [
                'college_slug' => 'business-technology',
                'department_name' => 'نظم المعلومات الإدارية (MIS)',
                'name' => 'د. عمر بشير الجزولي',
                'title' => 'أستاذ مساعد (Assistant Prof.)',
                'degree' => 'دكتوراه سلاسل الإمداد والتجارة الإلكترونية',
                'specialization' => 'إدارة الخدمات اللوجستية الذكية وتجارة المنصات الرقمية',
                'email' => 'omar.aljazouli@stu.edu.sd',
                'avatar_image' => '',
            ],
        ];

        $stmt = $pdo->prepare(
            'INSERT INTO faculty_members (college_slug, department_name, name, title, degree, specialization, email, avatar_image)
             VALUES (:college_slug, :department_name, :name, :title, :degree, :specialization, :email, :avatar_image)'
        );
        foreach ($faculty as $f) {
            $stmt->execute($f);
        }
    }

    private function databaseIsEmpty(): bool
    {
        $pdo = $this->database->pdo();

        $tables = ['site_sections', 'colleges', 'users', 'content'];
        foreach ($tables as $table) {
            $count = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
            if ($count > 0) {
                return false;
            }
        }

        return true;
    }

    private function loadSeedData(): array
    {
        if ($this->legacyPath !== null && is_file($this->legacyPath)) {
            $contents = file_get_contents($this->legacyPath);
            $decoded = json_decode((string) $contents, true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $this->defaults();
    }

    private function ensureRequiredUsers(): void
    {
        $statement = $this->database->pdo()->prepare(
            'INSERT INTO users (name, username, password, college_slug, role)
             VALUES (:name, :username, :password, :college_slug, :role)'
        );

        foreach ($this->defaults()['users'] as $user) {
            if ($this->usernameExists((string) $user['username'])) {
                continue;
            }

            $statement->execute([
                'name' => (string) ($user['name'] ?? ''),
                'username' => (string) ($user['username'] ?? ''),
                'password' => (string) ($user['password'] ?? ''),
                'college_slug' => (string) ($user['college_slug'] ?? ''),
                'role' => (string) ($user['role'] ?? 'college_editor'),
            ]);
        }

    }

    private function seedStuPassIfNeeded(): void
    {
        $pdo = $this->database->pdo();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $demoPinHash = password_hash('123456', PASSWORD_DEFAULT);
        $issuedAt = date('Y-m-d');
        $expiresAt = date('Y-m-d', strtotime('+1 year'));

        $samples = [
            [
                'student_number' => 'STU-2026-ALJ-0001',
                'full_name' => 'أحمد محمد عبد الله الأمين',
                'full_name_en' => 'Ahmed Mohammed Abdalla Al-Amin',
                'college_slug' => 'aljerf',
                'department_name' => 'هندسة الاتصالات والشبكات',
                'academic_level' => 'المستوى الثالث',
                'semester' => 'الفصل السادس',
                'phone' => '+249 912 345678',
                'email' => 'ahmed.amin@stu.edu.sd',
                'enrollment_status' => 'active',
                'card_code' => 'PASS-ALJ20260001',
            ],
            [
                'student_number' => 'STU-2026-PRT-0002',
                'full_name' => 'مريم عثمان الطاهر خضر',
                'full_name_en' => 'Mariam Osman Al-Tahir Khidir',
                'college_slug' => 'port-sudan',
                'department_name' => 'تقنية الموانئ واللوجستيات',
                'academic_level' => 'المستوى الثاني',
                'semester' => 'الفصل الرابع',
                'phone' => '+249 912 876543',
                'email' => 'mariam.osman@stu.edu.sd',
                'enrollment_status' => 'active',
                'card_code' => 'PASS-PRT20260002',
            ],
            [
                'student_number' => 'STU-2026-KSL-0003',
                'full_name' => 'خالد إبراهيم النور علي',
                'full_name_en' => 'Khalid Ibrahim Al-Nour Ali',
                'college_slug' => 'computer-science',
                'department_name' => 'المساحة ونظم المعلومات الجغرافية',
                'academic_level' => 'المستوى الرابع',
                'semester' => 'الفصل السابع',
                'phone' => '+249 911 223344',
                'email' => 'khalid.ibrahim@stu.edu.sd',
                'enrollment_status' => 'active',
                'card_code' => 'PASS-KSL20260003',
            ],
            [
                'student_number' => 'STU-2026-MDN-0004',
                'full_name' => 'سارة الصديق حسن بابكر',
                'full_name_en' => 'Sara Al-Siddiq Hassan Babiker',
                'college_slug' => 'business-technology',
                'department_name' => 'المحاسبة والتمويل الرقمي',
                'academic_level' => 'المستوى الأول',
                'semester' => 'الفصل الثاني',
                'phone' => '+249 913 556677',
                'email' => 'sara.hassan@stu.edu.sd',
                'enrollment_status' => 'active',
                'card_code' => 'PASS-MDN20260004',
            ],
        ];

        $stuStmt = $pdo->prepare(
            'INSERT INTO students (student_number, full_name, full_name_en, college_slug, department_name, academic_level, semester, phone, email, photo_path, password_hash, enrollment_status, issued_at, expires_at)
             VALUES (:student_number, :full_name, :full_name_en, :college_slug, :department_name, :academic_level, :semester, :phone, :email, "", :password_hash, :enrollment_status, :issued_at, :expires_at)'
        );
        $tokStmt = $pdo->prepare(
            'INSERT INTO stu_pass_tokens (student_id, card_code, status)
             VALUES (:student_id, :card_code, "active")'
        );

        foreach ($samples as $s) {
            $stuStmt->execute([
                'student_number' => $s['student_number'],
                'full_name' => $s['full_name'],
                'full_name_en' => $s['full_name_en'],
                'college_slug' => $s['college_slug'],
                'department_name' => $s['department_name'],
                'academic_level' => $s['academic_level'],
                'semester' => $s['semester'],
                'phone' => $s['phone'],
                'email' => $s['email'],
                'password_hash' => $demoPinHash,
                'enrollment_status' => $s['enrollment_status'],
                'issued_at' => $issuedAt,
                'expires_at' => $expiresAt,
            ]);
            $sid = (int) $pdo->lastInsertId();
            $tokStmt->execute([
                'student_id' => $sid,
                'card_code' => $s['card_code'],
            ]);
        }
    }

    private function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'جامعة السودان التقانية',
                'subtitle' => 'منصة جامعية عصرية تبرز الكليات والأخبار والفعاليات والمحتوى الأكاديمي بروح حديثة وواضحة.',
                'slides' => [
                    [
                        'image' => '/public/assets/images/hero/slide1.jpg',
                        'badge' => 'جامعة السودان التقانية • صرح رائد في التعليم التكنولوجي والتطبيقي',
                        'title' => 'نبني كفاءات المستقبل.. ونقود مسيرة الابتكار التقني',
                        'caption' => 'منظومة تعليمية متقدمة تجمع بين التحصيل الأكاديمي الرصين والتدريب العملي الميداني، لإعداد خريجين مؤهلين يقودون سوق العمل والتنمية في السودان.',
                    ],
                    [
                        'image' => '/public/assets/images/hero/slide2.jpg',
                        'badge' => 'البرامج الأكاديمية والمهنية • جودة التعليم والاعتماد',
                        'title' => 'تخصصات تقنية وهندسية تستجيب لاحتياجات التنمية',
                        'caption' => 'برامج دراسية معتمدة ترتكز على معايير الجودة العالمية، تمنح الطلاب المهارات التطبيقية التي تضمن جاهزيتهم للمنافسة محلياً ودولياً.',
                    ],
                    [
                        'image' => '/public/assets/images/hero/slide3.jpg',
                        'badge' => 'البحث العلمي والشراكات • خدمة المجتمع والصناعة',
                        'title' => 'شراكات استراتيجية تدعم البحث والتطبيق',
                        'caption' => 'تعاون متواصل مع القطاعات الصناعية والمؤسسات المهنية لربط أبحاث الجامعة بالواقع الإنتاجي ودعم الابتكار المجتمعي.',
                    ],
                ],
                'stats' => [
                    ['label' => 'كلية ومعهد', 'value' => '6+'],
                    ['label' => 'برنامج أكاديمي', 'value' => '32'],
                    ['label' => 'معمل وبحث', 'value' => '14'],
                ],
            ],
            'site_settings' => [
                'university_name_ar' => 'جامعة السودان التقانية',
                'university_name_en' => 'Sudan Technological University',
                'topbar_links' => [
                    ['label' => 'الرئيسية', 'url' => '/'],
                    ['label' => 'الكليات', 'url' => '/#colleges'],
                    ['label' => 'العمادات', 'url' => '/deanships'],
                    ['label' => 'الإدارات', 'url' => '/administrations'],
                    ['label' => 'الأخبار', 'url' => '/news'],
                    ['label' => 'الأحداث', 'url' => '/events'],
                    ['label' => 'المقالات', 'url' => '/articles'],
                    ['label' => 'عن الجامعة', 'url' => '/#about-stu'],
                ],
                'footer_about' => 'صرح أكاديمي رائد في التعليم التقني والتكنولوجي، يهدف إلى إعداد كوادر مهنية متخصصة تساهم في التنمية المستدامة وبناء المستقبل عبر مختلف ولايات السودان.',
                'footer_next_step' => 'المقر الرئيسي: الخرطوم - أم درمان - شارع الإذاعة | هاتف: +249 183 712345 | البريد: info@stu.edu.sd',
            ],
            'about_tabs' => [
                [
                    'key' => 'vision',
                    'title' => 'الرؤية',
                    'content' => 'الريادة في التعليم التقاني والبحث التطبيقي وبناء شراكات فاعلة تخدم التنمية الوطنية والإقليمية.',
                ],
                [
                    'key' => 'mission',
                    'title' => 'الرسالة',
                    'content' => 'تقديم تعليم جامعي تقاني متميز، وإنتاج معرفة تطبيقية، وتنمية قدرات الطلاب بما يعزز الابتكار والمسؤولية المجتمعية.',
                ],
                [
                    'key' => 'goals',
                    'title' => 'الأهداف',
                    'content' => 'تطوير البرامج الأكاديمية، دعم البحث العلمي، توسيع الشراكات، ورفع جودة الخدمات الرقمية والإدارية في الجامعة.',
                ],
            ],
            'users' => [
                [
                    'name' => 'Site Admin',
                    'username' => 'admin',
                    'password' => '$2y$10$ZsVPP6ZtjXfcqV7tzp2NX.yzLAYtyyi68zXwsU9dhxabz7mlGqVqK',
                    'college_slug' => '',
                    'role' => 'site_admin',
                ],
                [
                    'name' => 'Engineering Editor',
                    'username' => 'engineering',
                    'password' => '$2y$10$h2e1T2NJYL1S48fAjenwrOqsy/qS37t/7Gq2p1zyCGyd.ZoA2U0B.',
                    'college_slug' => 'engineering',
                    'role' => 'college_editor',
                ],
                [
                    'name' => 'CS Editor',
                    'username' => 'cs',
                    'password' => '$2y$10$4OYFx1kW46drE0bBJpF.R.c8vF6qTbYOgqqAj3VnGWzpXUWNND8q2',
                    'college_slug' => 'computer-science',
                    'role' => 'college_editor',
                ],
                [
                    'name' => 'Business Editor',
                    'username' => 'business',
                    'password' => '$2y$10$uqiq/aqvIXkfjdtT56w36Ou7.JXh/xbl.wlP3GPLPjetpklGX3QKq',
                    'college_slug' => 'business-technology',
                    'role' => 'college_editor',
                ],
            ],
        ];
    }
}
