<?php

declare(strict_types=1);

final class Storage
{
    private ?array $cache = null;

    public function __construct(
        private Database $database,
        private ?string $legacyPath = null
    ) {
        $this->database->initializeSchema();
        $this->seedFromLegacyIfNeeded();
        $this->seedDepartmentsIfNeeded();
        $this->enrichSpecializedDepartmentsIfNeeded();
        $this->enrichCollegesLocationIfNeeded();
        $this->seedDeanshipsIfNeeded();
        $this->seedAdministrationsIfNeeded();
        $this->seedFacultyMembersIfNeeded();
        $this->ensureRequiredUsers();
    }

    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $defaults = $this->defaults();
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
                'SELECT id, type, college_slug, title, excerpt, created_at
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
            'INSERT INTO content (id, type, college_slug, title, excerpt, created_at)
             VALUES (:id, :type, :college_slug, :title, :excerpt, :created_at)'
        );

        $statement->execute([
            'id' => bin2hex(random_bytes(6)),
            'type' => (string) ($payload['type'] ?? ''),
            'college_slug' => (string) ($payload['college_slug'] ?? ''),
            'title' => (string) ($payload['title'] ?? ''),
            'excerpt' => (string) ($payload['excerpt'] ?? ''),
            'created_at' => date('Y-m-d'),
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

    public function getDeanships(): array
    {
        return $this->fetchAll('SELECT * FROM deanships ORDER BY id ASC');
    }

    public function getUniversityAdministrations(): array
    {
        return $this->fetchAll('SELECT * FROM administrations WHERE college_slug = "" OR college_slug IS NULL ORDER BY id ASC');
    }

    public function getCollegeAdministrations(string $collegeSlug): array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM administrations WHERE college_slug = :slug ORDER BY id ASC');
        $stmt->execute(['slug' => $collegeSlug]);
        $rows = $stmt->fetchAll();
        return is_array($rows) ? $rows : [];
    }

    public function getCollegeFaculty(string $collegeSlug): array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM faculty_members WHERE college_slug = :slug ORDER BY id ASC');
        $stmt->execute(['slug' => $collegeSlug]);
        $rows = $stmt->fetchAll();
        return is_array($rows) ? $rows : [];
    }

    public function getDeanshipBySlug(string $slug): ?array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM deanships WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function getAdministrationById(int $id): ?array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM administrations WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function getAllAdministrations(): array
    {
        return $this->fetchAll('SELECT * FROM administrations ORDER BY id ASC');
    }

    public function getAllCollegeAdministrations(): array
    {
        return $this->fetchAll('SELECT * FROM administrations WHERE college_slug != "" AND college_slug IS NOT NULL ORDER BY id ASC');
    }

    public function getFacultyById(int $id): ?array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM faculty_members WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function getAllFaculty(): array
    {
        return $this->fetchAll('SELECT * FROM faculty_members ORDER BY id DESC');
    }

    public function addDeanship(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO deanships (slug, name, dean_name, icon, description, duties, contact_email, vision, mission, dean_message, units_json, services_json, office_hours, phone, location)
             VALUES (:slug, :name, :dean_name, :icon, :description, :duties, :contact_email, :vision, :mission, :dean_message, :units_json, :services_json, :office_hours, :phone, :location)'
        );
        $stmt->execute([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'dean_name' => $data['dean_name'] ?? '',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🎓',
            'description' => $data['description'] ?? '',
            'duties' => $data['duties'] ?? '',
            'contact_email' => !empty($data['contact_email']) ? $data['contact_email'] : 'info@stu.edu.sd',
            'vision' => $data['vision'] ?? null,
            'mission' => $data['mission'] ?? null,
            'dean_message' => $data['dean_message'] ?? null,
            'units_json' => $data['units_json'] ?? null,
            'services_json' => $data['services_json'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
        $this->cache = null;
        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateDeanship(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE deanships SET 
                slug = :slug,
                name = :name,
                dean_name = :dean_name,
                icon = :icon,
                description = :description,
                duties = :duties,
                contact_email = :contact_email,
                vision = :vision,
                mission = :mission,
                dean_message = :dean_message,
                office_hours = :office_hours,
                phone = :phone,
                location = :location
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'slug' => $data['slug'],
            'name' => $data['name'],
            'dean_name' => $data['dean_name'] ?? '',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🎓',
            'description' => $data['description'] ?? '',
            'duties' => $data['duties'] ?? '',
            'contact_email' => !empty($data['contact_email']) ? $data['contact_email'] : 'info@stu.edu.sd',
            'vision' => $data['vision'] ?? null,
            'mission' => $data['mission'] ?? null,
            'dean_message' => $data['dean_message'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
        $this->cache = null;
    }

    public function deleteDeanship(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM deanships WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $this->cache = null;
    }

    public function addAdministration(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO administrations (college_slug, name, manager_name, role_title, icon, description, contact_info, vision, responsibilities_json, divisions_json, services_json, office_hours, email, phone, location)
             VALUES (:college_slug, :name, :manager_name, :role_title, :icon, :description, :contact_info, :vision, :responsibilities_json, :divisions_json, :services_json, :office_hours, :email, :phone, :location)'
        );
        $stmt->execute([
            'college_slug' => $data['college_slug'] ?? '',
            'name' => $data['name'],
            'manager_name' => $data['manager_name'] ?? '',
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مدير الإدارة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏛️',
            'description' => $data['description'] ?? '',
            'contact_info' => $data['contact_info'] ?? '',
            'vision' => $data['vision'] ?? null,
            'responsibilities_json' => $data['responsibilities_json'] ?? null,
            'divisions_json' => $data['divisions_json'] ?? null,
            'services_json' => $data['services_json'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
        $this->cache = null;
        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateAdministration(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE administrations SET 
                college_slug = :college_slug,
                name = :name,
                manager_name = :manager_name,
                role_title = :role_title,
                icon = :icon,
                description = :description,
                contact_info = :contact_info,
                vision = :vision,
                office_hours = :office_hours,
                email = :email,
                phone = :phone,
                location = :location
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $data['college_slug'] ?? '',
            'name' => $data['name'],
            'manager_name' => $data['manager_name'] ?? '',
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مدير الإدارة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏛️',
            'description' => $data['description'] ?? '',
            'contact_info' => $data['contact_info'] ?? '',
            'vision' => $data['vision'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
        $this->cache = null;
    }

    public function deleteAdministration(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM administrations WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $this->cache = null;
    }

    public function addFacultyMember(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO faculty_members (college_slug, department_name, name, title, degree, specialization, email, avatar_image, bio, education_json, research_interests, courses_json, publications_json, office_hours, office_location, phone, google_scholar, research_gate, linkedin)
             VALUES (:college_slug, :department_name, :name, :title, :degree, :specialization, :email, :avatar_image, :bio, :education_json, :research_interests, :courses_json, :publications_json, :office_hours, :office_location, :phone, :google_scholar, :research_gate, :linkedin)'
        );
        $stmt->execute([
            'college_slug' => $data['college_slug'],
            'department_name' => $data['department_name'] ?? '',
            'name' => $data['name'],
            'title' => !empty($data['title']) ? $data['title'] : 'عضو هيئة تدريس',
            'degree' => $data['degree'] ?? '',
            'specialization' => $data['specialization'] ?? '',
            'email' => $data['email'] ?? '',
            'avatar_image' => $data['avatar_image'] ?? '',
            'bio' => $data['bio'] ?? null,
            'education_json' => $data['education_json'] ?? null,
            'research_interests' => $data['research_interests'] ?? null,
            'courses_json' => $data['courses_json'] ?? null,
            'publications_json' => $data['publications_json'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'office_location' => $data['office_location'] ?? null,
            'phone' => $data['phone'] ?? null,
            'google_scholar' => $data['google_scholar'] ?? null,
            'research_gate' => $data['research_gate'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
        ]);
        $this->cache = null;
        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateFacultyMember(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE faculty_members SET 
                college_slug = :college_slug,
                department_name = :department_name,
                name = :name,
                title = :title,
                degree = :degree,
                specialization = :specialization,
                email = :email,
                avatar_image = :avatar_image,
                bio = :bio,
                research_interests = :research_interests,
                office_hours = :office_hours,
                office_location = :office_location,
                phone = :phone,
                google_scholar = :google_scholar,
                research_gate = :research_gate,
                linkedin = :linkedin
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $data['college_slug'],
            'department_name' => $data['department_name'] ?? '',
            'name' => $data['name'],
            'title' => !empty($data['title']) ? $data['title'] : 'عضو هيئة تدريس',
            'degree' => $data['degree'] ?? '',
            'specialization' => $data['specialization'] ?? '',
            'email' => $data['email'] ?? '',
            'avatar_image' => $data['avatar_image'] ?? '',
            'bio' => $data['bio'] ?? null,
            'research_interests' => $data['research_interests'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'office_location' => $data['office_location'] ?? null,
            'phone' => $data['phone'] ?? null,
            'google_scholar' => $data['google_scholar'] ?? null,
            'research_gate' => $data['research_gate'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
        ]);
        $this->cache = null;
    }

    public function deleteFacultyMember(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM faculty_members WHERE id = :id');
        $stmt->execute(['id' => $id]);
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
            return ['colleges' => [], 'content' => [], 'departments' => []];
        }

        $term = '%' . $query . '%';

        $collegesStmt = $this->database->pdo()->prepare(
            'SELECT slug, name, headline, about FROM colleges WHERE name LIKE :term OR headline LIKE :term OR about LIKE :term'
        );
        $collegesStmt->execute(['term' => $term]);
        $colleges = $collegesStmt->fetchAll();

        $contentStmt = $this->database->pdo()->prepare(
            'SELECT id, type, college_slug, title, excerpt, created_at FROM content WHERE title LIKE :term OR excerpt LIKE :term ORDER BY created_at DESC'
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

        return [
            'colleges' => is_array($colleges) ? $colleges : [],
            'content' => is_array($content) ? $content : [],
            'departments' => is_array($departments) ? $departments : [],
        ];
    }

    public function updateSiteSettings(array $payload): void
    {
        $siteSettings = $this->getSection('site_settings', $this->defaults()['site_settings']);
        $this->saveSection('site_settings', array_merge($siteSettings, $payload));
        $this->cache = null;
    }

    public function updateHero(array $payload): void
    {
        $hero = $this->getSection('hero', $this->defaults()['hero']);
        $hero['stats'] = $hero['stats'] ?? $this->defaults()['hero']['stats'];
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
            'SELECT id, college_slug, name, email, subject, message, created_at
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
            'SELECT i.id, i.college_slug, c.name as college_name, i.name, i.email, i.subject, i.message, i.created_at
             FROM inquiries i
             LEFT JOIN colleges c ON i.college_slug = c.slug
             ORDER BY i.created_at DESC, i.id DESC'
        )->fetchAll();

        return is_array($rows) ? $rows : [];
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

    private function getSection(string $key, array $fallback): array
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
                'name' => 'إدارة الشؤون العلمية والتعليمية',
                'manager_name' => 'د. ياسر محجوب أحمد',
                'role_title' => 'مدير الشؤون العلمية',
                'icon' => '🏛️',
                'description' => 'تنسيق المناهج الأكاديمية، متابعة الجداول والامتحانات المركزية، وشؤون ترقيات وتعيين هيئة التدريس.',
                'contact_info' => 'academic@stu.edu.sd | داخلي: 102',
            ],
            [
                'college_slug' => '',
                'name' => 'إدارة الشؤون المالية والحسابات',
                'manager_name' => 'أ. طارق عبد المنعم يوسف',
                'role_title' => 'المدير المالي العام',
                'icon' => '🪙',
                'description' => 'إدارة الموازنة العامة للجامعة، الرسوم الدراسية، الحسابات، وصرف استحقاقات المعامل والمشاريع البحثية.',
                'contact_info' => 'finance@stu.edu.sd | داخلي: 104',
            ],
            [
                'college_slug' => '',
                'name' => 'إدارة الموارد البشرية والتدريب',
                'manager_name' => 'أ. منى تاج السر الفكي',
                'role_title' => 'مديرة الموارد البشرية',
                'icon' => '👥',
                'description' => 'إدارة شؤون الأساتذة والموظفين، تخطيط القوى العاملة، وبرامج التطوير الوظيفي والتدريب المستمر.',
                'contact_info' => 'hr@stu.edu.sd | داخلي: 106',
            ],
            [
                'college_slug' => '',
                'name' => 'إدارة تقانة المعلومات والتحول الرقمي',
                'manager_name' => 'م. أحمد الرشيد الأمين',
                'role_title' => 'مدير تقانة المعلومات',
                'icon' => '💻',
                'description' => 'إدارة المنصات الأكاديمية الرقمية، شبكات مجمعات الجامعة، مراكز البيانات، والبوابات والخدمات الإلكترونية.',
                'contact_info' => 'it@stu.edu.sd | داخلي: 108',
            ],
            [
                'college_slug' => '',
                'name' => 'إدارة العلاقات العامة والإعلام والتوثيق',
                'manager_name' => 'أ. هشام السماني عمر',
                'role_title' => 'مدير العلاقات العامة والإعلام',
                'icon' => '📢',
                'description' => 'التغطية الإعلامية والصحفية، توثيق مسيرة الجامعة، استقبال الوفود الرسمية، وتعزيز الصورة المؤسسية.',
                'contact_info' => 'media@stu.edu.sd | داخلي: 110',
            ],
            [
                'college_slug' => '',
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
            'INSERT INTO administrations (college_slug, name, manager_name, role_title, icon, description, contact_info)
             VALUES (:college_slug, :name, :manager_name, :role_title, :icon, :description, :contact_info)'
        );
        foreach ($admins as $a) {
            $stmt->execute($a);
        }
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

        $this->cache = null;
    }

    private function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'جامعة السودان التقانية',
                'subtitle' => 'منصة جامعية عصرية تبرز الكليات والأخبار والفعاليات والمحتوى الأكاديمي بروح حديثة وواضحة.',
                'slides' => [
                    [
                        'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                        'title' => 'جامعة السودان التقانية',
                        'caption' => 'تعليم جامعي يربط المعرفة الأكاديمية بالتطبيق العملي وخدمة المجتمع.',
                    ],
                    [
                        'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80',
                        'title' => 'كليات متعددة وتخصصات نوعية',
                        'caption' => 'بيئة تعليمية متكاملة للكليات التقنية والهندسية والإدارية.',
                    ],
                    [
                        'image' => 'https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=1600&q=80',
                        'title' => 'بحث علمي وابتكار',
                        'caption' => 'منصة مؤسسية حديثة تعرض الإنجازات والفعاليات والمبادرات الطلابية.',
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
