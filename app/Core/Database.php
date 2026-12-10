<?php

declare(strict_types=1);

final class Database
{
    private ?PDO $pdo = null;
    private const SCHEMA_VERSION_FILE = __DIR__ . '/../../storage/.schema_version';
    private const CURRENT_SCHEMA_VERSION = 11;

    public function __construct(private array $config)
    {
    }

    public function pdo(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $host = (string) ($this->config['host'] ?? '127.0.0.1');
        $port = (int) ($this->config['port'] ?? 3306);
        $database = (string) ($this->config['database'] ?? 'stusite');
        $username = (string) ($this->config['username'] ?? 'root');
        $password = (string) ($this->config['password'] ?? '');
        $charset = (string) ($this->config['charset'] ?? 'utf8mb4');

        try {
            $serverDsn = sprintf('mysql:host=%s;port=%d;charset=%s', $host, $port, $charset);
            $serverPdo = new PDO($serverDsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $serverPdo->exec(sprintf('CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s_unicode_ci', $database, $charset, $charset));
        } catch (\Throwable) {
            // Shared hosting / production: user cannot CREATE DATABASE. Silently continue.
        }

        $databaseDsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $database, $charset);
        $this->pdo = new PDO($databaseDsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $this->pdo;
    }

    public function initializeSchema(): void
    {
        $currentVersion = $this->getSchemaVersion();
        if ($currentVersion < self::CURRENT_SCHEMA_VERSION) {
            $this->runMigrations($currentVersion);
        }

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS site_sections (
                section_key VARCHAR(100) NOT NULL PRIMARY KEY,
                payload LONGTEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS colleges (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(191) NOT NULL UNIQUE,
                name VARCHAR(255) NOT NULL,
                headline TEXT NOT NULL,
                about LONGTEXT NOT NULL,
                dean VARCHAR(255) NOT NULL,
                subdomain VARCHAR(191) NOT NULL DEFAULT "",
                cover_image TEXT NOT NULL,
                gallery_image TEXT NOT NULL,
                logo_image TEXT NOT NULL,
                state VARCHAR(100) NOT NULL DEFAULT "ولاية الخرطوم",
                city VARCHAR(100) NOT NULL DEFAULT "الخرطوم",
                address VARCHAR(255) NOT NULL DEFAULT "مقر الكلية",
                email VARCHAR(191) NOT NULL DEFAULT "info@stu.edu.sd",
                phone VARCHAR(50) NOT NULL DEFAULT "+249 183 000000",
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        // Ensure new columns exist if table was already created
        try {
            $existingCols = $this->pdo()->query('SHOW COLUMNS FROM colleges')->fetchAll(PDO::FETCH_COLUMN);
            $colsToAdd = [
                'logo_image' => 'TEXT NOT NULL',
                'state' => 'VARCHAR(100) NOT NULL DEFAULT "ولاية الخرطوم"',
                'city' => 'VARCHAR(100) NOT NULL DEFAULT "الخرطوم"',
                'address' => 'VARCHAR(255) NOT NULL DEFAULT "مقر الكلية"',
                'email' => 'VARCHAR(191) NOT NULL DEFAULT "info@stu.edu.sd"',
                'phone' => 'VARCHAR(50) NOT NULL DEFAULT "+249 183 000000"',
            ];
            foreach ($colsToAdd as $cName => $cDef) {
                if (!in_array($cName, $existingCols, true)) {
                    $this->pdo()->exec("ALTER TABLE colleges ADD COLUMN `{$cName}` {$cDef}");
                }
            }
        } catch (Throwable) {
            // Ignore if error
        }

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                username VARCHAR(191) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                college_slug VARCHAR(191) NOT NULL DEFAULT "",
                role VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS content (
                id VARCHAR(24) NOT NULL PRIMARY KEY,
                type VARCHAR(50) NOT NULL,
                college_slug VARCHAR(191) NOT NULL,
                title VARCHAR(255) NOT NULL,
                excerpt TEXT NOT NULL,
                body LONGTEXT NULL,
                image TEXT NULL,
                created_at DATE NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        try {
            $contentCols = $this->pdo()->query('SHOW COLUMNS FROM content')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('body', $contentCols, true)) {
                $this->pdo()->exec('ALTER TABLE content ADD COLUMN body LONGTEXT NULL AFTER excerpt');
            }
            if (!in_array('image', $contentCols, true)) {
                $this->pdo()->exec('ALTER TABLE content ADD COLUMN image TEXT NULL AFTER body');
            }
        } catch (\Throwable) {}

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS departments (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                college_slug VARCHAR(191) NOT NULL,
                name VARCHAR(255) NOT NULL,
                degree VARCHAR(100) NOT NULL DEFAULT "بكالوريوس",
                duration VARCHAR(50) NOT NULL DEFAULT "4 سنوات",
                description TEXT NOT NULL,
                courses_json TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_dept_college (college_slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        // Ensure courses_json column exists
        try {
            $deptCols = $this->pdo()->query('SHOW COLUMNS FROM departments')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('courses_json', $deptCols, true)) {
                $this->pdo()->exec('ALTER TABLE departments ADD COLUMN courses_json TEXT NULL AFTER description');
            }
        } catch (\Throwable) {}

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS inquiries (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                college_slug VARCHAR(191) NOT NULL,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(191) NOT NULL,
                subject VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                status VARCHAR(30) NOT NULL DEFAULT "new",
                admin_note TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_inquiry_college (college_slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        try {
            $inquiryCols = $this->pdo()->query('SHOW COLUMNS FROM inquiries')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('status', $inquiryCols, true)) {
                $this->pdo()->exec('ALTER TABLE inquiries ADD COLUMN status VARCHAR(30) NOT NULL DEFAULT "new" AFTER message');
            }
            if (!in_array('admin_note', $inquiryCols, true)) {
                $this->pdo()->exec('ALTER TABLE inquiries ADD COLUMN admin_note TEXT NULL AFTER status');
            }
        } catch (\Throwable) {}

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS deanships (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(100) NOT NULL UNIQUE,
                name VARCHAR(255) NOT NULL,
                dean_name VARCHAR(255) NOT NULL,
                dean_photo TEXT NULL,
                icon VARCHAR(50) NOT NULL DEFAULT "🎓",
                description TEXT NOT NULL,
                duties TEXT NOT NULL,
                contact_email VARCHAR(191) NOT NULL DEFAULT "info@stu.edu.sd",
                vision TEXT NULL,
                mission TEXT NULL,
                dean_message TEXT NULL,
                units_json TEXT NULL,
                services_json TEXT NULL,
                office_hours VARCHAR(255) NULL,
                phone VARCHAR(100) NULL,
                location VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        // Ensure columns in deanships
        try {
            $existingDeanshipCols = $this->pdo()->query('SHOW COLUMNS FROM deanships')->fetchAll(PDO::FETCH_COLUMN);
            $deanshipColsToAdd = [
                'dean_photo' => 'TEXT NULL AFTER dean_name',
                'vision' => 'TEXT NULL',
                'mission' => 'TEXT NULL',
                'dean_message' => 'TEXT NULL',
                'units_json' => 'TEXT NULL',
                'services_json' => 'TEXT NULL',
                'office_hours' => 'VARCHAR(255) NULL',
                'phone' => 'VARCHAR(100) NULL',
                'location' => 'VARCHAR(255) NULL',
            ];
            foreach ($deanshipColsToAdd as $cName => $cDef) {
                if (!in_array($cName, $existingDeanshipCols, true)) {
                    $this->pdo()->exec("ALTER TABLE deanships ADD COLUMN `{$cName}` {$cDef}");
                }
            }
        } catch (Throwable) {
        }

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS administrations (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                college_slug VARCHAR(191) NOT NULL DEFAULT "",
                supervisor_office VARCHAR(40) NOT NULL DEFAULT "president",
                name VARCHAR(255) NOT NULL,
                manager_name VARCHAR(255) NOT NULL,
                manager_photo TEXT NULL,
                role_title VARCHAR(150) NOT NULL DEFAULT "مدير الإدارة",
                icon VARCHAR(50) NOT NULL DEFAULT "🏛️",
                description TEXT NOT NULL,
                contact_info VARCHAR(255) NOT NULL DEFAULT "",
                vision TEXT NULL,
                responsibilities_json TEXT NULL,
                divisions_json TEXT NULL,
                services_json TEXT NULL,
                office_hours VARCHAR(255) NULL,
                email VARCHAR(191) NULL,
                phone VARCHAR(100) NULL,
                location VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_admin_college (college_slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        // Ensure columns in administrations
        try {
            $existingAdminCols = $this->pdo()->query('SHOW COLUMNS FROM administrations')->fetchAll(PDO::FETCH_COLUMN);
            $adminColsToAdd = [
                'supervisor_office' => 'VARCHAR(40) NOT NULL DEFAULT "president" AFTER college_slug',
                'deanship_slug' => 'VARCHAR(191) NULL AFTER college_slug',
                'manager_photo' => 'TEXT NULL AFTER manager_name',
                'vision' => 'TEXT NULL',
                'responsibilities_json' => 'TEXT NULL',
                'divisions_json' => 'TEXT NULL',
                'services_json' => 'TEXT NULL',
                'office_hours' => 'VARCHAR(255) NULL',
                'email' => 'VARCHAR(191) NULL',
                'phone' => 'VARCHAR(100) NULL',
                'location' => 'VARCHAR(255) NULL',
            ];
            foreach ($adminColsToAdd as $cName => $cDef) {
                if (!in_array($cName, $existingAdminCols, true)) {
                    $this->pdo()->exec("ALTER TABLE administrations ADD COLUMN `{$cName}` {$cDef}");
                }
            }
        } catch (Throwable) {
        }

        // University Executive Leadership Table (المدير، نائب المدير، والوكيل)
        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS university_leadership (
                office_key VARCHAR(40) NOT NULL PRIMARY KEY,
                office_title VARCHAR(150) NOT NULL,
                office_title_en VARCHAR(150) NOT NULL DEFAULT "",
                person_name VARCHAR(255) NOT NULL DEFAULT "",
                person_name_en VARCHAR(255) NOT NULL DEFAULT "",
                photo_path TEXT NULL,
                message TEXT NULL,
                email VARCHAR(191) NOT NULL DEFAULT "",
                phone VARCHAR(50) NOT NULL DEFAULT "",
                display_order INT UNSIGNED NOT NULL DEFAULT 1,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS faculty_members (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                college_slug VARCHAR(191) NOT NULL,
                department_name VARCHAR(255) NOT NULL,
                name VARCHAR(255) NOT NULL,
                title VARCHAR(150) NOT NULL,
                degree VARCHAR(255) NOT NULL,
                specialization VARCHAR(255) NOT NULL,
                email VARCHAR(191) NOT NULL DEFAULT "",
                avatar_image TEXT NOT NULL,
                bio TEXT NULL,
                education_json TEXT NULL,
                research_interests TEXT NULL,
                courses_json TEXT NULL,
                publications_json TEXT NULL,
                office_hours VARCHAR(255) NULL,
                office_location VARCHAR(255) NULL,
                phone VARCHAR(100) NULL,
                google_scholar VARCHAR(255) NULL,
                research_gate VARCHAR(255) NULL,
                linkedin VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_faculty_college (college_slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        // Ensure columns in faculty_members
        try {
            $existingFacultyCols = $this->pdo()->query('SHOW COLUMNS FROM faculty_members')->fetchAll(PDO::FETCH_COLUMN);
            $facultyColsToAdd = [
                'bio' => 'TEXT NULL',
                'education_json' => 'TEXT NULL',
                'research_interests' => 'TEXT NULL',
                'courses_json' => 'TEXT NULL',
                'publications_json' => 'TEXT NULL',
                'office_hours' => 'VARCHAR(255) NULL',
                'office_location' => 'VARCHAR(255) NULL',
                'phone' => 'VARCHAR(100) NULL',
                'google_scholar' => 'VARCHAR(255) NULL',
                'research_gate' => 'VARCHAR(255) NULL',
                'linkedin' => 'VARCHAR(255) NULL',
            ];
            foreach ($facultyColsToAdd as $cName => $cDef) {
                if (!in_array($cName, $existingFacultyCols, true)) {
                    $this->pdo()->exec("ALTER TABLE faculty_members ADD COLUMN `{$cName}` {$cDef}");
                }
            }
        } catch (Throwable) {
        }

        // STU Pass Digital Student ID Tables
        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS students (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                student_number VARCHAR(64) NOT NULL UNIQUE,
                full_name VARCHAR(255) NOT NULL,
                full_name_en VARCHAR(255) NOT NULL DEFAULT "",
                college_slug VARCHAR(191) NOT NULL,
                department_name VARCHAR(255) NOT NULL DEFAULT "",
                academic_level VARCHAR(100) NOT NULL DEFAULT "المستوى الأول",
                semester VARCHAR(100) NOT NULL DEFAULT "الفصل الأول",
                phone VARCHAR(50) NOT NULL DEFAULT "",
                email VARCHAR(191) NOT NULL DEFAULT "",
                photo_path TEXT NULL,
                password_hash VARCHAR(255) NOT NULL,
                enrollment_status VARCHAR(30) NOT NULL DEFAULT "active",
                issued_at DATE NULL,
                expires_at DATE NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_student_college (college_slug),
                INDEX idx_student_status (enrollment_status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS stu_pass_tokens (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                student_id INT UNSIGNED NOT NULL,
                card_code VARCHAR(64) NOT NULL UNIQUE,
                status VARCHAR(30) NOT NULL DEFAULT "active",
                issued_by INT UNSIGNED NULL,
                revoked_reason VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_pass_student (student_id),
                INDEX idx_pass_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS stu_pass_logs (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                student_id INT UNSIGNED NOT NULL,
                card_code VARCHAR(64) NOT NULL DEFAULT "",
                checkpoint_type VARCHAR(50) NOT NULL DEFAULT "campus_gate",
                checkpoint_name VARCHAR(150) NOT NULL DEFAULT "",
                result VARCHAR(30) NOT NULL DEFAULT "valid",
                verified_by_user_id INT UNSIGNED NULL,
                ip_address VARCHAR(64) NOT NULL DEFAULT "",
                verified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_log_student (student_id),
                INDEX idx_log_time (verified_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private function getSchemaVersion(): int
    {
        if (!is_file(self::SCHEMA_VERSION_FILE)) {
            return 0;
        }
        $version = (int) trim(file_get_contents(self::SCHEMA_VERSION_FILE));
        return $version;
    }

    private function setSchemaVersion(int $version): void
    {
        file_put_contents(self::SCHEMA_VERSION_FILE, (string) $version);
    }

    private function runMigrations(int $fromVersion): void
    {
        for ($v = $fromVersion + 1; $v <= self::CURRENT_SCHEMA_VERSION; $v++) {
            $this->runMigration($v);
        }
        $this->setSchemaVersion(self::CURRENT_SCHEMA_VERSION);
    }

    private function runMigration(int $version): void
    {
        $pdo = $this->pdo();
        try {
            switch ($version) {
                case 11:
                    // Add deanship_slug column to administrations table
                    $existingCols = $pdo->query('SHOW COLUMNS FROM administrations')->fetchAll(PDO::FETCH_COLUMN);
                    if (!in_array('deanship_slug', $existingCols, true)) {
                        $pdo->exec("ALTER TABLE administrations ADD COLUMN deanship_slug VARCHAR(191) NULL AFTER college_slug");
                    }
                    break;
            }
        } catch (Throwable $e) {
            // Log error but continue
            error_log("Migration v{$version} failed: " . $e->getMessage());
        }
    }
}
