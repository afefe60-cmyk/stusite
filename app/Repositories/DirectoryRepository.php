<?php

declare(strict_types=1);

/**
 * Repository for academic deanships, administrative units, and faculty directory records.
 */
final class DirectoryRepository
{
    public function __construct(private Database $database)
    {
    }

    public function getDeanships(): array
    {
        return $this->fetchAll('SELECT * FROM deanships ORDER BY id ASC');
    }

    public function getUniversityAdministrations(): array
    {
        return $this->fetchAll('SELECT * FROM administrations WHERE college_slug = "" OR college_slug IS NULL ORDER BY FIELD(supervisor_office, "president", "deputy_president", "provost"), id ASC');
    }

    public function getLeadership(): array
    {
        return $this->fetchAll('SELECT * FROM university_leadership ORDER BY display_order ASC');
    }

    public function saveLeadershipOffice(string $officeKey, array $data): void
    {
        $allowed = ['president', 'deputy_president', 'provost'];
        if (!in_array($officeKey, $allowed, true)) {
            return;
        }

        $stmt = $this->database->pdo()->prepare(
            'UPDATE university_leadership
             SET office_title = :office_title,
                 office_title_en = :office_title_en,
                 person_name = :person_name,
                 person_name_en = :person_name_en,
                 photo_path = :photo_path,
                 message = :message,
                 email = :email,
                 phone = :phone
             WHERE office_key = :office_key'
        );
        $stmt->execute([
            'office_key' => $officeKey,
            'office_title' => trim((string) ($data['office_title'] ?? '')),
            'office_title_en' => trim((string) ($data['office_title_en'] ?? '')),
            'person_name' => trim((string) ($data['person_name'] ?? '')),
            'person_name_en' => trim((string) ($data['person_name_en'] ?? '')),
            'photo_path' => trim((string) ($data['photo_path'] ?? '')),
            'message' => trim((string) ($data['message'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'phone' => trim((string) ($data['phone'] ?? '')),
        ]);
    }

    public function getCollegeAdministrations(string $collegeSlug): array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM administrations WHERE college_slug = :slug ORDER BY id ASC');
        $stmt->execute(['slug' => $collegeSlug]);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function getDeanshipAdministrations(string $deanshipSlug): array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM administrations WHERE deanship_slug = :slug ORDER BY id ASC');
        $stmt->execute(['slug' => $deanshipSlug]);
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
        return $this->fetchAll('SELECT * FROM administrations ORDER BY college_slug ASC, id ASC');
    }

    public function getAllCollegeAdministrations(): array
    {
        return $this->fetchAll('SELECT * FROM administrations WHERE college_slug != "" ORDER BY college_slug ASC, id ASC');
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
        return $this->fetchAll('SELECT * FROM faculty_members ORDER BY college_slug ASC, id ASC');
    }

    public function addDeanship(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO deanships (slug, name, dean_name, dean_photo, icon, description, duties, contact_email, vision, mission, dean_message, office_hours, phone, location)
             VALUES (:slug, :name, :dean_name, :dean_photo, :icon, :description, :duties, :contact_email, :vision, :mission, :dean_message, :office_hours, :phone, :location)'
        );
        $stmt->execute([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'dean_name' => $data['dean_name'],
            'dean_photo' => $data['dean_photo'] ?? null,
            'icon' => !empty($data['icon']) ? $data['icon'] : '🎓',
            'description' => $data['description'],
            'duties' => $data['duties'] ?? '',
            'contact_email' => !empty($data['contact_email']) ? $data['contact_email'] : 'info@stu.edu.sd',
            'vision' => $data['vision'] ?? null,
            'mission' => $data['mission'] ?? null,
            'dean_message' => $data['dean_message'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);

        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateDeanship(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE deanships
             SET slug = :slug,
                 name = :name,
                 dean_name = :dean_name,
                 dean_photo = :dean_photo,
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
            'dean_name' => $data['dean_name'],
            'dean_photo' => $data['dean_photo'] ?? null,
            'icon' => !empty($data['icon']) ? $data['icon'] : '🎓',
            'description' => $data['description'],
            'duties' => $data['duties'] ?? '',
            'contact_email' => !empty($data['contact_email']) ? $data['contact_email'] : 'info@stu.edu.sd',
            'vision' => $data['vision'] ?? null,
            'mission' => $data['mission'] ?? null,
            'dean_message' => $data['dean_message'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
    }

    public function deleteDeanship(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM deanships WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function addAdministration(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO administrations (college_slug, deanship_slug, supervisor_office, name, manager_name, manager_photo, role_title, icon, description, contact_info, vision, office_hours, email, phone, location)
             VALUES (:college_slug, :deanship_slug, :supervisor_office, :name, :manager_name, :manager_photo, :role_title, :icon, :description, :contact_info, :vision, :office_hours, :email, :phone, :location)'
        );
        $stmt->execute([
            'college_slug' => $data['college_slug'] ?? '',
            'deanship_slug' => $data['deanship_slug'] ?? null,
            'supervisor_office' => $this->normalizeSupervisorOffice((string) ($data['supervisor_office'] ?? 'president')),
            'name' => $data['name'],
            'manager_name' => $data['manager_name'],
            'manager_photo' => $data['manager_photo'] ?? null,
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مدير الإدارة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏛️',
            'description' => $data['description'],
            'contact_info' => $data['contact_info'] ?? '',
            'vision' => $data['vision'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);

        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateAdministration(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE administrations
             SET college_slug = :college_slug,
                 deanship_slug = :deanship_slug,
                 supervisor_office = :supervisor_office,
                 name = :name,
                 manager_name = :manager_name,
                 manager_photo = :manager_photo,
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
            'deanship_slug' => $data['deanship_slug'] ?? null,
            'supervisor_office' => $this->normalizeSupervisorOffice((string) ($data['supervisor_office'] ?? 'president')),
            'name' => $data['name'],
            'manager_name' => $data['manager_name'],
            'manager_photo' => $data['manager_photo'] ?? null,
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مدير الإدارة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏛️',
            'description' => $data['description'],
            'contact_info' => $data['contact_info'] ?? '',
            'vision' => $data['vision'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
    }

    public function updateCollegeAdministration(int $id, string $collegeSlug, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE administrations
             SET name = :name,
                 manager_name = :manager_name,
                 manager_photo = :manager_photo,
                 role_title = :role_title,
                 icon = :icon,
                 description = :description,
                 vision = :vision,
                 office_hours = :office_hours,
                 email = :email,
                 phone = :phone,
                 location = :location
             WHERE id = :id AND college_slug = :college_slug'
        );
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
            'name' => $data['name'],
            'manager_name' => $data['manager_name'],
            'manager_photo' => $data['manager_photo'] ?? null,
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مسؤول الوحدة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏢',
            'description' => $data['description'],
            'vision' => $data['vision'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
    }

    public function updateDeanshipAdministration(int $id, string $deanshipSlug, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE administrations
             SET name = :name,
                 manager_name = :manager_name,
                 manager_photo = :manager_photo,
                 role_title = :role_title,
                 icon = :icon,
                 description = :description,
                 vision = :vision,
                 office_hours = :office_hours,
                 email = :email,
                 phone = :phone,
                 location = :location
             WHERE id = :id AND deanship_slug = :deanship_slug'
        );
        $stmt->execute([
            'id' => $id,
            'deanship_slug' => $deanshipSlug,
            'name' => $data['name'],
            'manager_name' => $data['manager_name'],
            'manager_photo' => $data['manager_photo'] ?? null,
            'role_title' => !empty($data['role_title']) ? $data['role_title'] : 'مسؤول الوحدة',
            'icon' => !empty($data['icon']) ? $data['icon'] : '🏢',
            'description' => $data['description'],
            'vision' => $data['vision'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'location' => $data['location'] ?? null,
        ]);
    }

    public function deleteCollegeAdministration(int $id, string $collegeSlug): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM administrations WHERE id = :id AND college_slug = :college_slug');
        $stmt->execute([
            'id' => $id,
            'college_slug' => $collegeSlug,
        ]);
    }

    public function deleteDeanshipAdministration(int $id, string $deanshipSlug): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM administrations WHERE id = :id AND deanship_slug = :deanship_slug');
        $stmt->execute([
            'id' => $id,
            'deanship_slug' => $deanshipSlug,
        ]);
    }

    private function normalizeSupervisorOffice(string $office): string
    {
        return in_array($office, ['president', 'deputy_president', 'provost'], true) ? $office : 'president';
    }

    public function deleteAdministration(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM administrations WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function addFacultyMember(array $data): int
    {
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO faculty_members (college_slug, department_name, name, title, degree, specialization, email, avatar_image, bio, research_interests, office_hours, office_location, phone, google_scholar, research_gate, linkedin)
             VALUES (:college_slug, :department_name, :name, :title, :degree, :specialization, :email, :avatar_image, :bio, :research_interests, :office_hours, :office_location, :phone, :google_scholar, :research_gate, :linkedin)'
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
            'research_interests' => $data['research_interests'] ?? null,
            'office_hours' => $data['office_hours'] ?? null,
            'office_location' => $data['office_location'] ?? null,
            'phone' => $data['phone'] ?? null,
            'google_scholar' => $data['google_scholar'] ?? null,
            'research_gate' => $data['research_gate'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
        ]);

        return (int) $this->database->pdo()->lastInsertId();
    }

    public function updateFacultyMember(int $id, array $data): void
    {
        $stmt = $this->database->pdo()->prepare(
            'UPDATE faculty_members
             SET college_slug = :college_slug,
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
    }

    public function deleteFacultyMember(int $id): void
    {
        $stmt = $this->database->pdo()->prepare('DELETE FROM faculty_members WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    private function fetchAll(string $sql): array
    {
        $statement = $this->database->pdo()->query($sql);
        $rows = $statement->fetchAll();

        return is_array($rows) ? $rows : [];
    }
}
