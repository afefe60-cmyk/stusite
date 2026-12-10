<?php

declare(strict_types=1);

require_once __DIR__ . '/SeedManager.php';
require_once __DIR__ . '/../Repositories/DirectoryRepository.php';
require_once __DIR__ . '/../Repositories/StuPassRepository.php';

final class Storage
{
    private ?array $cache = null;
    private ?DirectoryRepository $directoryRepo = null;
    private ?StuPassRepository $stuPassRepo = null;

    private const SCHEMA_LOCK_FILE = __DIR__ . '/../../storage/.schema_v10.lock';

    public function __construct(
        private Database $database,
        private ?string $legacyPath = null,
        bool $autoMigrate = true
    ) {
        if ($autoMigrate && !is_file(self::SCHEMA_LOCK_FILE)) {
            $this->migrate();
        }
    }

    private function directory(): DirectoryRepository
    {
        if ($this->directoryRepo === null) {
            $this->directoryRepo = new DirectoryRepository($this->database);
        }
        return $this->directoryRepo;
    }

    public function getDashboardCounts(): array
    {
        $row = $this->database->pdo()->query(
            'SELECT
                (SELECT COUNT(*) FROM colleges) AS colleges,
                (SELECT COUNT(*) FROM deanships) AS deanships,
                (SELECT COUNT(*) FROM administrations WHERE college_slug = "" OR college_slug IS NULL) AS administrations,
                (SELECT COUNT(*) FROM faculty_members) AS faculty,
                (SELECT COUNT(*) FROM content) AS content,
                (SELECT COUNT(*) FROM users) AS users,
                (SELECT COUNT(*) FROM students) AS students'
        )->fetch();

        return is_array($row) ? array_map('intval', $row) : [
            'colleges' => 0,
            'deanships' => 0,
            'administrations' => 0,
            'faculty' => 0,
            'content' => 0,
            'users' => 0,
            'students' => 0,
        ];
    }

    public function getCollegesList(): array
    {
        return $this->fetchAll(
            'SELECT slug, name, headline, about, dean, subdomain, cover_image, gallery_image, logo_image, state, city, address, email, phone
             FROM colleges
             ORDER BY id ASC'
        );
    }

    public function getUsersList(): array
    {
        return $this->fetchAll(
            'SELECT id, name, username, college_slug, role, created_at
             FROM users
             ORDER BY id ASC'
        );
    }

    public function stuPass(): StuPassRepository
    {
        if ($this->stuPassRepo === null) {
            $this->stuPassRepo = new StuPassRepository($this->database);
        }
        return $this->stuPassRepo;
    }

    /**
     * Run database schema creation, idempotent migrations, and initial seeding.
     */
    public function migrate(): void
    {
        $this->database->initializeSchema();
        (new SeedManager($this->database, $this->legacyPath))->run();
        $this->cache = null;

        $lockDir = dirname(self::SCHEMA_LOCK_FILE);
        if (!is_dir($lockDir)) {
            @mkdir($lockDir, 0755, true);
        }
        @file_put_contents(self::SCHEMA_LOCK_FILE, date('c'));
    }

    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $defaults = SeedManager::defaultSections();
        $hero = $this->getSection('hero', $defaults['hero']);

        if (!isset($hero['stats']) || !is_array($hero['stats'])) {
            $hero['stats'] = $defaults['hero']['stats'];
        }

        $data = [
            'hero' => $hero,
            'site_settings' => $this->getSection('site_settings', $defaults['site_settings']),
            'about_tabs' => $this->getSection('about_tabs', $defaults['about_tabs']),
            'colleges' => $this->fetchAll(
                'SELECT slug, name, headline, about, dean, subdomain, cover_image, gallery_image, logo_image, state, city, address, email, phone
                 FROM colleges
                 ORDER BY id ASC'
            ),
            'users' => $this->fetchAll(
                'SELECT id, name, username, password, college_slug, role, created_at
                 FROM users
                 ORDER BY id ASC'
            ),
            'content' => $this->fetchAll(
                'SELECT id, type, college_slug, title, excerpt, body, image, created_at
                 FROM content
                 ORDER BY created_at ASC, id ASC'
            ),
            'departments' => $this->fetchAll(
                'SELECT id, college_slug, name, degree, duration, description, courses_json, created_at
                 FROM departments
                 ORDER BY id ASC'
            ),
            'deanships' => $this->fetchAll(
                'SELECT * FROM deanships ORDER BY id ASC'
            ),
            'administrations' => $this->fetchAll(
                'SELECT * FROM administrations ORDER BY id ASC'
            ),
            'faculty_members' => $this->fetchAll(
                'SELECT * FROM faculty_members ORDER BY id ASC'
            ),
        ];

        $this->cache = $data;

        return $this->cache;
    }

    public function findCollege(string $slug): ?array
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT slug, name, headline, about, dean, subdomain, cover_image, gallery_image, logo_image, state, city, address, email, phone
             FROM colleges
             WHERE slug = :slug
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        $college = $statement->fetch();

        return is_array($college) ? $college : null;
    }

    public function findUserByUsername(string $username): ?array
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT id, name, username, password, college_slug, role
             FROM users
             WHERE username = :username
             LIMIT 1'
        );
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function updateCollege(string $slug, array $payload): void
    {
        $current = $this->findCollege($slug);

        if ($current === null) {
            return;
        }

        $statement = $this->database->pdo()->prepare(
            'UPDATE colleges
             SET name = :name,
                 dean = :dean,
                 subdomain = :subdomain,
                 headline = :headline,
                 about = :about,
                 cover_image = :cover_image,
                 gallery_image = :gallery_image,
                 logo_image = :logo_image,
                 state = :state,
                 city = :city,
                 address = :address,
                 email = :email,
                 phone = :phone
             WHERE slug = :slug'
        );

        $statement->execute([
            'slug' => $slug,
            'name' => (string) ($payload['name'] ?? $current['name']),
            'dean' => (string) ($payload['dean'] ?? $current['dean']),
            'subdomain' => (string) ($payload['subdomain'] ?? $current['subdomain']),
            'headline' => (string) ($payload['headline'] ?? $current['headline']),
            'about' => (string) ($payload['about'] ?? $current['about']),
            'cover_image' => (string) ($payload['cover_image'] ?? $current['cover_image']),
            'gallery_image' => (string) ($payload['gallery_image'] ?? $current['gallery_image']),
            'logo_image' => (string) ($payload['logo_image'] ?? ($current['logo_image'] ?? '')),
            'state' => (string) ($payload['state'] ?? ($current['state'] ?? 'ولاية الخرطوم')),
            'city' => (string) ($payload['city'] ?? ($current['city'] ?? 'الخرطوم')),
            'address' => (string) ($payload['address'] ?? ($current['address'] ?? 'مقر الكلية')),
            'email' => (string) ($payload['email'] ?? ($current['email'] ?? 'info@stu.edu.sd')),
            'phone' => (string) ($payload['phone'] ?? ($current['phone'] ?? '+249 183 000000')),
        ]);

        $this->cache = null;
    }

    public function deleteCollege(string $slug): void
    {
        $pdo = $this->database->pdo();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('DELETE FROM content WHERE college_slug = :slug');
            $stmt->execute(['slug' => $slug]);

            $stmt = $pdo->prepare('DELETE FROM departments WHERE college_slug = :slug');
            $stmt->execute(['slug' => $slug]);

            $stmt = $pdo->prepare('DELETE FROM inquiries WHERE college_slug = :slug');
            $stmt->execute(['slug' => $slug]);

            $stmt = $pdo->prepare('DELETE FROM users WHERE college_slug = :slug AND role = "college_editor"');
            $stmt->execute(['slug' => $slug]);

            $stmt = $pdo->prepare('DELETE FROM colleges WHERE slug = :slug');
            $stmt->execute(['slug' => $slug]);

            $pdo->commit();
            $this->cache = null;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function addContent(array $payload): void
    {
        $statement = $this->database->pdo()->prepare(
            'INSERT INTO content (id, type, college_slug, title, excerpt, body, image, created_at)
             VALUES (:id, :type, :college_slug, :title, :excerpt, :body, :image, :created_at)'
        );

        $statement->execute([
            'id' => bin2hex(random_bytes(6)),
            'type' => (string) ($payload['type'] ?? ''),
            'college_slug' => (string) ($payload['college_slug'] ?? ''),
            'title' => (string) ($payload['title'] ?? ''),
            'excerpt' => (string) ($payload['excerpt'] ?? ''),
            'body' => (string) ($payload['body'] ?? ''),
            'image' => (string) ($payload['image'] ?? ''),
            'created_at' => date('Y-m-d'),
        ]);

        $this->cache = null;
    }

    public function findContent(string $id): ?array
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT id, type, college_slug, title, excerpt, body, image, created_at
             FROM content
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $item = $statement->fetch();

        return is_array($item) ? $item : null;
    }

    public function getRelatedContent(string $excludeId, string $type, int $limit = 3): array
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT id, type, college_slug, title, excerpt, body, image, created_at
             FROM content
             WHERE id != :exclude_id AND type = :type
             ORDER BY created_at DESC, id DESC
             LIMIT ' . max(1, $limit)
        );
        $statement->execute([
            'exclude_id' => $excludeId,
            'type' => $type,
        ]);
        $rows = $statement->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function updateContent(string $id, string $collegeSlug, array $payload): void
    {
        $statement = $this->database->pdo()->prepare(
            'UPDATE content
             SET type = :type,
                 title = :title,
                 excerpt = :excerpt,
                 body = :body,
                 image = :image
             WHERE id = :id AND college_slug = :college_slug'
        );
        $statement->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
            'type' => (string) ($payload['type'] ?? 'news'),
            'title' => (string) ($payload['title'] ?? ''),
            'excerpt' => (string) ($payload['excerpt'] ?? ''),
            'body' => (string) ($payload['body'] ?? ''),
            'image' => (string) ($payload['image'] ?? ''),
        ]);

        $this->cache = null;
    }

    public function deleteContent(string $id, string $collegeSlug): void
    {
        $statement = $this->database->pdo()->prepare(
            'DELETE FROM content
             WHERE id = :id AND college_slug = :college_slug'
        );
        $statement->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
        ]);

        $this->cache = null;
    }

    public function getDepartments(string $collegeSlug): array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT id, college_slug, name, degree, duration, description, courses_json, created_at
             FROM departments
             WHERE college_slug = :slug
             ORDER BY id ASC'
        );
        $stmt->execute(['slug' => $collegeSlug]);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function addDepartment(array $payload): void
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO departments (college_slug, name, degree, duration, description, courses_json)
             VALUES (:college_slug, :name, :degree, :duration, :description, :courses_json)'
        );
        $stmt->execute([
            'college_slug' => (string) ($payload['college_slug'] ?? ''),
            'name' => (string) ($payload['name'] ?? ''),
            'degree' => (string) ($payload['degree'] ?? 'بكالوريوس'),
            'duration' => (string) ($payload['duration'] ?? '4 سنوات'),
            'description' => (string) ($payload['description'] ?? ''),
            'courses_json' => !empty($payload['courses_json']) ? (is_array($payload['courses_json']) ? json_encode($payload['courses_json'], JSON_UNESCAPED_UNICODE) : (string) $payload['courses_json']) : null,
        ]);

        $this->cache = null;
    }

    public function getDeanships(): array { return $this->directory()->getDeanships(); }
    public function getUniversityAdministrations(): array { return $this->directory()->getUniversityAdministrations(); }
    public function getCollegeAdministrations(string $collegeSlug): array { return $this->directory()->getCollegeAdministrations($collegeSlug); }
    public function getDeanshipAdministrations(string $deanshipSlug): array { return $this->directory()->getDeanshipAdministrations($deanshipSlug); }
    public function getCollegeFaculty(string $collegeSlug): array { return $this->directory()->getCollegeFaculty($collegeSlug); }
    public function getDeanshipBySlug(string $slug): ?array { return $this->directory()->getDeanshipBySlug($slug); }
    public function getAdministrationById(int $id): ?array { return $this->directory()->getAdministrationById($id); }
    public function getAllAdministrations(): array { return $this->directory()->getAllAdministrations(); }
    public function getAllCollegeAdministrations(): array { return $this->directory()->getAllCollegeAdministrations(); }
    public function getFacultyById(int $id): ?array { return $this->directory()->getFacultyById($id); }
    public function getAllFaculty(): array { return $this->directory()->getAllFaculty(); }

    public function addDeanship(array $data): int { $id = $this->directory()->addDeanship($data); $this->cache = null; return $id; }
    public function updateDeanship(int $id, array $data): void { $this->directory()->updateDeanship($id, $data); $this->cache = null; }
    public function deleteDeanship(int $id): void { $this->directory()->deleteDeanship($id); $this->cache = null; }

    public function addAdministration(array $data): int { $id = $this->directory()->addAdministration($data); $this->cache = null; return $id; }
    public function updateAdministration(int $id, array $data): void { $this->directory()->updateAdministration($id, $data); $this->cache = null; }
    public function deleteAdministration(int $id): void { $this->directory()->deleteAdministration($id); $this->cache = null; }
    public function updateCollegeAdministration(int $id, string $collegeSlug, array $data): void { $this->directory()->updateCollegeAdministration($id, $collegeSlug, $data); $this->cache = null; }
    public function deleteCollegeAdministration(int $id, string $collegeSlug): void { $this->directory()->deleteCollegeAdministration($id, $collegeSlug); $this->cache = null; }
    public function updateDeanshipAdministration(int $id, string $deanshipSlug, array $data): void { $this->directory()->updateDeanshipAdministration($id, $deanshipSlug, $data); $this->cache = null; }
    public function deleteDeanshipAdministration(int $id, string $deanshipSlug): void { $this->directory()->deleteDeanshipAdministration($id, $deanshipSlug); $this->cache = null; }
    public function getLeadership(): array { return $this->directory()->getLeadership(); }
    public function saveLeadershipOffice(string $officeKey, array $data): void { $this->directory()->saveLeadershipOffice($officeKey, $data); $this->cache = null; }

    public function addFacultyMember(array $data): int { $id = $this->directory()->addFacultyMember($data); $this->cache = null; return $id; }
    public function updateFacultyMember(int $id, array $data): void { $this->directory()->updateFacultyMember($id, $data); $this->cache = null; }
    public function deleteFacultyMember(int $id): void { $this->directory()->deleteFacultyMember($id); $this->cache = null; }

    public function updateDepartment(int $id, string $collegeSlug, array $payload): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE departments
             SET name = :name,
                 degree = :degree,
                 duration = :duration,
                 description = :description
             WHERE id = :id AND college_slug = :college_slug'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
            'name' => (string) ($payload['name'] ?? ''),
            'degree' => (string) ($payload['degree'] ?? 'بكالوريوس'),
            'duration' => (string) ($payload['duration'] ?? '4 سنوات'),
            'description' => (string) ($payload['description'] ?? ''),
        ]);

        $this->cache = null;
    }

    public function deleteDepartment(int $id, string $collegeSlug): void
    {
        $stmt = $this->database->pdo()->prepare(
            'DELETE FROM departments WHERE id = :id AND college_slug = :college_slug'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
        ]);

        $this->cache = null;
    }

    public function findUserById(int $userId): ?array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT id, name, username, college_slug, role, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();

        return is_array($user) ? $user : null;
    }

    public function countUsersByRole(string $role): int
    {
        $stmt = $this->database->pdo()->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
        $stmt->execute(['role' => $role]);

        return (int) $stmt->fetchColumn();
    }

    public function addUser(array $payload): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO users (name, username, password, college_slug, role)
             VALUES (:name, :username, :password, :college_slug, :role)'
        );
        $stmt->execute([
            'name' => trim((string) ($payload['name'] ?? '')),
            'username' => trim((string) ($payload['username'] ?? '')),
            'password' => (string) ($payload['password'] ?? ''),
            'college_slug' => trim((string) ($payload['college_slug'] ?? '')),
            'role' => trim((string) ($payload['role'] ?? 'college_editor')),
        ]);
        $this->cache = null;

        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateUserAccess(int $userId, string $role, string $collegeSlug): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE users SET role = :role, college_slug = :college_slug WHERE id = :id'
        );
        $stmt->execute([
            'id' => $userId,
            'role' => $role,
            'college_slug' => $collegeSlug,
        ]);

        $this->cache = null;
    }

    public function deleteUser(int $userId): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);

        $this->cache = null;
    }

    public function updateUserPassword(int $userId, string $newPasswordHash): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE users SET password = :password WHERE id = :id'
        );
        $stmt->execute([
            'id' => $userId,
            'password' => $newPasswordHash,
        ]);

        $this->cache = null;
    }

    public function search(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return [
                'colleges' => [],
                'content' => [],
                'departments' => [],
                'faculty' => [],
                'deanships' => [],
                'administrations' => [],
            ];
        }

        $term = '%' . $query . '%';

        $collegesStmt = $this->database->pdo()->prepare(
            'SELECT slug, name, headline, about, state, city
             FROM colleges
             WHERE name LIKE :term OR headline LIKE :term OR about LIKE :term OR state LIKE :term OR city LIKE :term'
        );
        $collegesStmt->execute(['term' => $term]);
        $colleges = $collegesStmt->fetchAll();

        $contentStmt = $this->database->pdo()->prepare(
            'SELECT id, type, college_slug, title, excerpt, created_at
             FROM content
             WHERE title LIKE :term OR excerpt LIKE :term OR body LIKE :term
             ORDER BY created_at DESC'
        );
        $contentStmt->execute(['term' => $term]);
        $content = $contentStmt->fetchAll();

        $deptStmt = $this->database->pdo()->prepare(
            'SELECT d.id, d.college_slug, d.name, d.degree, d.duration, d.description, c.name AS college_name
             FROM departments d
             LEFT JOIN colleges c ON d.college_slug = c.slug
             WHERE d.name LIKE :term OR d.description LIKE :term'
        );
        $deptStmt->execute(['term' => $term]);
        $departments = $deptStmt->fetchAll();

        $facultyStmt = $this->database->pdo()->prepare(
            'SELECT f.id, f.college_slug, f.department_name, f.name, f.title, f.degree, f.specialization, c.name AS college_name
             FROM faculty_members f
             LEFT JOIN colleges c ON f.college_slug = c.slug
             WHERE f.name LIKE :term OR f.specialization LIKE :term OR f.department_name LIKE :term'
        );
        $facultyStmt->execute(['term' => $term]);
        $faculty = $facultyStmt->fetchAll();

        $deanshipsStmt = $this->database->pdo()->prepare(
            'SELECT id, slug, name, dean_name, icon, description
             FROM deanships
             WHERE name LIKE :term OR dean_name LIKE :term OR description LIKE :term'
        );
        $deanshipsStmt->execute(['term' => $term]);
        $deanships = $deanshipsStmt->fetchAll();

        $adminsStmt = $this->database->pdo()->prepare(
            'SELECT a.id, a.college_slug, a.name, a.manager_name, a.role_title, a.icon, a.description, c.name AS college_name
             FROM administrations a
             LEFT JOIN colleges c ON a.college_slug = c.slug
             WHERE a.name LIKE :term OR a.manager_name LIKE :term OR a.description LIKE :term'
        );
        $adminsStmt->execute(['term' => $term]);
        $administrations = $adminsStmt->fetchAll();

        return [
            'colleges' => is_array($colleges) ? $colleges : [],
            'content' => is_array($content) ? $content : [],
            'departments' => is_array($departments) ? $departments : [],
            'faculty' => is_array($faculty) ? $faculty : [],
            'deanships' => is_array($deanships) ? $deanships : [],
            'administrations' => is_array($administrations) ? $administrations : [],
        ];
    }

    public function updateSiteSettings(array $payload): void
    {
        $defaults = SeedManager::defaultSections();
        $siteSettings = $this->getSection('site_settings', $defaults['site_settings']);
        $this->saveSection('site_settings', array_merge($siteSettings, $payload));
        $this->cache = null;
    }

    public function updateHero(array $payload): void
    {
        $defaults = SeedManager::defaultSections();
        $hero = $this->getSection('hero', $defaults['hero']);
        $hero['stats'] = $hero['stats'] ?? $defaults['hero']['stats'];
        $this->saveSection('hero', array_merge($hero, $payload));
        $this->cache = null;
    }

    public function updateAboutTabs(array $tabs): void
    {
        $this->saveSection('about_tabs', array_values($tabs));
        $this->cache = null;
    }

    public function addCollege(array $college, array $user): void
    {
        $pdo = $this->database->pdo();
        $pdo->beginTransaction();

        try {
            $collegeStatement = $pdo->prepare(
                'INSERT INTO colleges (slug, name, headline, about, dean, subdomain, cover_image, gallery_image, logo_image, state, city, address, email, phone)
                 VALUES (:slug, :name, :headline, :about, :dean, :subdomain, :cover_image, :gallery_image, :logo_image, :state, :city, :address, :email, :phone)'
            );
            $collegeStatement->execute([
                'slug' => (string) ($college['slug'] ?? ''),
                'name' => (string) ($college['name'] ?? ''),
                'headline' => (string) ($college['headline'] ?? ''),
                'about' => (string) ($college['about'] ?? ''),
                'dean' => (string) ($college['dean'] ?? ''),
                'subdomain' => (string) ($college['subdomain'] ?? ''),
                'cover_image' => (string) ($college['cover_image'] ?? ''),
                'gallery_image' => (string) ($college['gallery_image'] ?? ''),
                'logo_image' => (string) ($college['logo_image'] ?? ''),
                'state' => (string) ($college['state'] ?? 'ولاية الخرطوم'),
                'city' => (string) ($college['city'] ?? 'الخرطوم'),
                'address' => (string) ($college['address'] ?? 'مقر الكلية'),
                'email' => (string) ($college['email'] ?? 'info@stu.edu.sd'),
                'phone' => (string) ($college['phone'] ?? '+249 183 000000'),
            ]);

            $userStatement = $pdo->prepare(
                'INSERT INTO users (name, username, password, college_slug, role)
                 VALUES (:name, :username, :password, :college_slug, :role)'
            );
            $userStatement->execute([
                'name' => (string) ($user['name'] ?? ''),
                'username' => (string) ($user['username'] ?? ''),
                'password' => (string) ($user['password'] ?? ''),
                'college_slug' => (string) ($user['college_slug'] ?? ''),
                'role' => (string) ($user['role'] ?? 'college_editor'),
            ]);

            $pdo->commit();
            $this->cache = null;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public function addInquiry(array $payload): void
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO inquiries (college_slug, name, email, subject, message)
             VALUES (:college_slug, :name, :email, :subject, :message)'
        );
        $stmt->execute([
            'college_slug' => (string) ($payload['college_slug'] ?? ''),
            'name' => (string) ($payload['name'] ?? ''),
            'email' => (string) ($payload['email'] ?? ''),
            'subject' => (string) ($payload['subject'] ?? ''),
            'message' => (string) ($payload['message'] ?? ''),
        ]);
    }

    public function getInquiries(string $collegeSlug): array
    {
        $stmt = $this->database->pdo()->prepare(
            'SELECT id, college_slug, name, email, subject, message, status, admin_note, created_at
             FROM inquiries
             WHERE college_slug = :slug
             ORDER BY created_at DESC, id DESC'
        );
        $stmt->execute(['slug' => $collegeSlug]);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function getAllInquiries(): array
    {
        $rows = $this->database->pdo()->query(
            'SELECT i.id, i.college_slug, c.name as college_name, i.name, i.email, i.subject, i.message, i.status, i.admin_note, i.created_at
             FROM inquiries i
             LEFT JOIN colleges c ON i.college_slug = c.slug
             ORDER BY i.created_at DESC, i.id DESC'
        )->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function updateInquiryStatus(int $id, string $collegeSlug, string $status, string $adminNote = ''): void
    {
        $allowed = ['new', 'in_progress', 'resolved'];
        $safeStatus = in_array($status, $allowed, true) ? $status : 'new';

        $stmt = $this->database->pdo()->prepare(
            'UPDATE inquiries
             SET status = :status, admin_note = :admin_note
             WHERE id = :id AND college_slug = :college_slug'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
            'status' => $safeStatus,
            'admin_note' => $adminNote,
        ]);
    }

    public function deleteInquiry(int $id, string $collegeSlug): void
    {
        $stmt = $this->database->pdo()->prepare(
            'DELETE FROM inquiries WHERE id = :id AND college_slug = :college_slug'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
        ]);
    }

    public function usernameExists(string $username): bool
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT COUNT(*) FROM users WHERE username = :username'
        );
        $statement->execute(['username' => $username]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function collegeSlugExists(string $slug): bool
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT COUNT(*) FROM colleges WHERE slug = :slug'
        );
        $statement->execute(['slug' => $slug]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function getSection(string $key, array $fallback): array
    {
        $statement = $this->database->pdo()->prepare(
            'SELECT payload FROM site_sections WHERE section_key = :section_key LIMIT 1'
        );
        $statement->execute(['section_key' => $key]);
        $payload = $statement->fetchColumn();

        if (!is_string($payload) || $payload === '') {
            return $fallback;
        }

        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : $fallback;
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

    private function fetchAll(string $sql): array
    {
        $statement = $this->database->pdo()->query($sql);
        $rows = $statement->fetchAll();

        return is_array($rows) ? $rows : [];
    }

}
