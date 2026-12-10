<?php

declare(strict_types=1);

final class SiteAdminController extends Controller
{
    public function dashboard(): void
    {
        $user = Auth::requireRole('site_admin');
        $allowedTabs = ['overview', 'settings', 'colleges', 'deanships', 'administrations', 'faculty', 'users', 'stu-pass'];
        $activeTab = trim((string) ($_GET['tab'] ?? 'overview'));
        if (!in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'overview';
        }

        $counts = $this->storage->getDashboardCounts();
        $defaults = SeedManager::defaultSections();

        $hero = [];
        $aboutTabs = [];
        $siteSettings = [];
        $colleges = [];
        $deanships = [];
        $administrations = [];
        $facultyMembers = [];
        $users = [];
        $leadership = [];
        $stuPassStudents = [];
        $stuPassStats = [];
        $stuPassLogs = [];

        if ($activeTab === 'overview') {
            $hero = $this->storage->getSection('hero', $defaults['hero']);
            $aboutTabs = $this->storage->getSection('about_tabs', $defaults['about_tabs']);
            $stuPassStats = $this->storage->stuPass()->getStats(null);
        } elseif ($activeTab === 'settings') {
            $hero = $this->storage->getSection('hero', $defaults['hero']);
            $aboutTabs = $this->storage->getSection('about_tabs', $defaults['about_tabs']);
            $siteSettings = $this->storage->getSection('site_settings', $defaults['site_settings']);
        } elseif ($activeTab === 'colleges') {
            $colleges = $this->storage->getCollegesList();
        } elseif ($activeTab === 'deanships') {
            $deanships = $this->storage->getDeanships();
            $allAdministrations = $this->storage->getAllAdministrations();
        } elseif ($activeTab === 'administrations') {
            $administrations = $this->storage->getUniversityAdministrations();
            $leadership = $this->storage->getLeadership();
        } elseif ($activeTab === 'faculty') {
            $colleges = $this->storage->getCollegesList();
            $facultyMembers = $this->storage->getAllFaculty();
        } elseif ($activeTab === 'users') {
            $colleges = $this->storage->getCollegesList();
            $users = $this->storage->getUsersList();
        } elseif ($activeTab === 'stu-pass') {
            $colleges = $this->storage->getCollegesList();
            $stuPass = $this->storage->stuPass();
            $stuPassStudents = $stuPass->listStudents(null, '', 100);
            $stuPassStats = $stuPass->getStats(null);
            $stuPassLogs = $stuPass->getRecentLogs(null, 15);
        }

        $this->render('admin/site-dashboard', [
            'user' => $user,
            'activeTab' => $activeTab,
            'counts' => $counts,
            'hero' => $hero,
            'aboutTabs' => $aboutTabs,
            'siteSettings' => $siteSettings,
            'colleges' => $colleges,
            'deanships' => $deanships,
            'allAdministrations' => $allAdministrations ?? [],
            'administrations' => $administrations,
            'leadership' => $leadership,
            'facultyMembers' => $facultyMembers,
            'content' => [],
            'users' => $users,
            'stuPassStudents' => $stuPassStudents,
            'stuPassStats' => $stuPassStats,
            'stuPassLogs' => $stuPassLogs,
            'siteData' => [],
            'message' => Session::flash('message'),
            'error' => Session::flash('error'),
        ]);
    }

    public function updateSettings(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slides = [];
        $postedSlides = $_POST['slides'] ?? null;

        if (is_array($postedSlides)) {
            $uploads = $_FILES['slide_uploads'] ?? null;
            foreach ($postedSlides as $rawKey => $slideInput) {
                if (!is_array($slideInput)) {
                    continue;
                }
                $title = trim((string) ($slideInput['title'] ?? ''));
                $caption = trim((string) ($slideInput['caption'] ?? ''));
                $badge = trim((string) ($slideInput['badge'] ?? ''));
                $rawImage = trim((string) ($slideInput['image'] ?? ''));
                $finalImage = $this->isSafeImageUrl($rawImage) ? $rawImage : '';

                if (
                    is_array($uploads)
                    && isset($uploads['error'][$rawKey])
                    && (int) $uploads['error'][$rawKey] === UPLOAD_ERR_OK
                ) {
                    $fileEntry = [
                        'error' => $uploads['error'][$rawKey],
                        'size' => $uploads['size'][$rawKey] ?? 0,
                        'tmp_name' => $uploads['tmp_name'][$rawKey] ?? '',
                        'name' => $uploads['name'][$rawKey] ?? '',
                    ];
                    $uploadedUrl = $this->storeUploadedImageFromFile($fileEntry, 'hero', 'slide_');
                    if ($uploadedUrl !== null) {
                        $finalImage = $uploadedUrl;
                    }
                }

                if ($title === '' && $caption === '' && $finalImage === '') {
                    continue;
                }

                $slides[] = [
                    'image' => $finalImage !== '' ? $finalImage : '/public/assets/images/hero/slide1.jpg',
                    'title' => $title,
                    'caption' => $caption,
                    'badge' => $badge,
                ];
            }
        } else {
            // Legacy fallback (slide_1_*, slide_2_*, slide_3_*)
            for ($index = 1; $index <= 10; $index++) {
                $image = $this->input("slide_{$index}_image");
                $title = $this->input("slide_{$index}_title");
                $caption = $this->input("slide_{$index}_caption");
                if ($image === '' && $title === '' && $caption === '') {
                    continue;
                }
                $slides[] = [
                    'image' => $this->isSafeImageUrl($image) ? $image : '/public/assets/images/hero/slide1.jpg',
                    'title' => $title,
                    'caption' => $caption,
                    'badge' => $this->input("slide_{$index}_badge"),
                ];
            }
        }

        if (empty($slides)) {
            $currentHero = $this->storage->getSection('hero', SeedManager::defaultSections()['hero']);
            $slides = is_array($currentHero['slides'] ?? null) ? $currentHero['slides'] : [];
        }

        $navLinks = [];
        for ($index = 1; $index <= 8; $index++) {
            $label = $this->input("nav_{$index}_label");
            $url = $this->input("nav_{$index}_url");

            if ($label !== '' && $url !== '') {
                $navLinks[] = [
                    'label' => $label,
                    'url' => $url,
                ];
            }
        }

        $this->storage->updateSiteSettings([
            'university_name_ar' => $this->input('university_name_ar'),
            'university_name_en' => $this->input('university_name_en'),
            'topbar_links' => $navLinks,
            'footer_about' => $this->input('footer_about'),
            'footer_next_step' => $this->input('footer_next_step'),
        ]);

        $this->storage->updateHero([
            'title' => $this->input('hero_title'),
            'subtitle' => $this->input('hero_subtitle'),
            'slides' => $slides,
        ]);

        $this->storage->updateAboutTabs([
            [
                'key' => 'vision',
                'title' => 'الرؤية',
                'content' => $this->input('vision_content'),
            ],
            [
                'key' => 'mission',
                'title' => 'الرسالة',
                'content' => $this->input('mission_content'),
            ],
            [
                'key' => 'goals',
                'title' => 'الأهداف',
                'content' => $this->input('goals_content'),
            ],
        ]);

        Session::flash('message', 'تم تحديث إعدادات الواجهة الرئيسية بنجاح.');
        $this->redirect('/site-admin?tab=settings');
    }

    public function createCollege(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = $this->input('college_name');
        $slug = $this->slugify($this->input('college_slug'));
        $username = $this->input('college_username');
        $password = $this->input('college_password');

        if ($name === '' || $slug === '' || $username === '' || $password === '') {
            Session::flash('error', 'يرجى تعبئة اسم الكلية والمعرف وبيانات المستخدم.');
            $this->redirect('/site-admin?tab=colleges');
        }

        if ($this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'معرف الكلية مستخدم مسبقاً.');
            $this->redirect('/site-admin?tab=colleges');
        }

        if ($this->storage->usernameExists($username)) {
            Session::flash('error', 'اسم المستخدم مستخدم مسبقاً.');
            $this->redirect('/site-admin?tab=colleges');
        }

        $this->storage->addCollege(
            [
                'slug' => $slug,
                'name' => $name,
                'headline' => $this->input('college_headline'),
                'about' => $this->input('college_about'),
                'dean' => $this->input('college_dean'),
                'subdomain' => $this->input('college_subdomain'),
                'logo_image' => $this->input('college_logo_image', ''),
                'state' => $this->input('college_state', 'ولاية الخرطوم'),
                'city' => $this->input('college_city', 'الخرطوم'),
                'address' => $this->input('college_address', 'مقر الكلية'),
                'email' => $this->input('college_email', 'info@stu.edu.sd'),
                'phone' => $this->input('college_phone', '+249 183 000000'),
                'cover_image' => $this->input('college_cover_image'),
                'gallery_image' => $this->input('college_gallery_image'),
            ],
            [
                'name' => $this->input('editor_name'),
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'college_slug' => $slug,
                'role' => 'college_editor',
            ]
        );

        Session::flash('message', 'تم إنشاء الكلية والمستخدم المرتبط بها بنجاح.');
        $this->redirect('/site-admin?tab=colleges');
    }

    public function createUser(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $username = trim($this->input('username'));
        $password = $this->input('password');
        $role = trim($this->input('role', 'college_editor'));
        $collegeSlug = trim($this->input('college_slug'));

        if ($name === '' || $username === '' || trim($password) === '') {
            Session::flash('error', 'يرجى تعبئة الاسم الكامل واسم الدخول وكلمة المرور.');
            $this->redirect('/site-admin?tab=users');
        }

        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            Session::flash('error', 'اسم الدخول يجب أن يتكون من 3 إلى 50 حرفاً (أحرف إنجليزية وأرقام أو . _ - فقط).');
            $this->redirect('/site-admin?tab=users');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.');
            $this->redirect('/site-admin?tab=users');
        }

        if ($this->storage->usernameExists($username)) {
            Session::flash('error', 'اسم الدخول مستخدم مسبقاً لمستخدم آخر.');
            $this->redirect('/site-admin?tab=users');
        }

        $assignment = $this->normalizeUserAssignment($role, $collegeSlug);
        if ($assignment === null) {
            $this->redirect('/site-admin?tab=users');
        }

        $this->storage->addUser([
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $assignment['role'],
            'college_slug' => $assignment['college_slug'],
        ]);

        Session::flash('message', 'تم إضافة المستخدم ومنح الصلاحية بنجاح.');
        $this->redirect('/site-admin?tab=users');
    }

    public function updateUserAccess(): void
    {
        $this->validateCsrf();
        $currentUser = Auth::requireRole('site_admin');

        $userId = (int) $this->input('user_id');
        $role = trim($this->input('role', 'college_editor'));
        $collegeSlug = trim($this->input('college_slug'));
        $target = $userId > 0 ? $this->storage->findUserById($userId) : null;

        if ($target === null) {
            Session::flash('error', 'المستخدم غير موجود.');
            $this->redirect('/site-admin?tab=users');
        }

        $assignment = $this->normalizeUserAssignment($role, $collegeSlug);
        if ($assignment === null) {
            $this->redirect('/site-admin?tab=users');
        }

        if ((int) ($currentUser['id'] ?? 0) === $userId && $assignment['role'] !== 'site_admin') {
            Session::flash('error', 'لا يمكنك سحب صلاحية مدير الموقع العام من حسابك الحالي.');
            $this->redirect('/site-admin?tab=users');
        }

        if (($target['role'] ?? '') === 'site_admin' && $assignment['role'] !== 'site_admin' && $this->storage->countUsersByRole('site_admin') <= 1) {
            Session::flash('error', 'لا يمكن تخفيض صلاحية آخر مدير موقع عام في النظام.');
            $this->redirect('/site-admin?tab=users');
        }

        $this->storage->updateUserAccess($userId, $assignment['role'], $assignment['college_slug']);
        Session::flash('message', 'تم تحديث صلاحيات المستخدم بنجاح.');
        $this->redirect('/site-admin?tab=users');
    }

    public function deleteUser(): void
    {
        $this->validateCsrf();
        $currentUser = Auth::requireRole('site_admin');

        $userId = (int) $this->input('user_id');
        $target = $userId > 0 ? $this->storage->findUserById($userId) : null;

        if ($target === null) {
            Session::flash('error', 'المستخدم غير موجود.');
            $this->redirect('/site-admin?tab=users');
        }

        if ((int) ($currentUser['id'] ?? 0) === $userId) {
            Session::flash('error', 'لا يمكنك حذف الحساب الذي تستخدمه حالياً.');
            $this->redirect('/site-admin?tab=users');
        }

        if (($target['role'] ?? '') === 'site_admin' && $this->storage->countUsersByRole('site_admin') <= 1) {
            Session::flash('error', 'لا يمكن حذف آخر مدير موقع عام في النظام.');
            $this->redirect('/site-admin?tab=users');
        }

        $this->storage->deleteUser($userId);
        Session::flash('message', 'تم حذف حساب المستخدم بنجاح.');
        $this->redirect('/site-admin?tab=users');
    }

    /**
     * @return array{role: string, college_slug: string}|null
     */
    private function normalizeUserAssignment(string $role, string $collegeSlug): ?array
    {
        $allowedRoles = ['site_admin', 'college_editor', 'stu_pass_scanner'];
        if (!in_array($role, $allowedRoles, true)) {
            Session::flash('error', 'نوع الصلاحية المحدد غير صحيح.');
            return null;
        }

        if ($role === 'site_admin') {
            return ['role' => 'site_admin', 'college_slug' => ''];
        }

        if ($role === 'college_editor') {
            if ($collegeSlug === '' || !$this->storage->collegeSlugExists($collegeSlug)) {
                Session::flash('error', 'يرجى تحديد كلية تابعة لحساب محرر الكلية.');
                return null;
            }
            return ['role' => 'college_editor', 'college_slug' => $collegeSlug];
        }

        if ($collegeSlug !== '' && !$this->storage->collegeSlugExists($collegeSlug)) {
            Session::flash('error', 'الكلية المحددة غير موجودة.');
            return null;
        }

        return ['role' => 'stu_pass_scanner', 'college_slug' => $collegeSlug];
    }

    public function resetUserPassword(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $userId = (int) $this->input('user_id');
        $newPassword = $this->input('new_password');

        if ($userId <= 0 || trim($newPassword) === '') {
            Session::flash('error', 'يرجى تقديم كلمة المرور الجديدة.');
            $this->redirect('/site-admin?tab=users');
        }

        $this->storage->updateUserPassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
        Session::flash('message', 'تم تحديث كلمة المرور للمستخدم بنجاح.');
        $this->redirect('/site-admin?tab=users');
    }

    public function updateCollege(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slug = $this->input('college_slug');
        if ($slug === '' || !$this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'الكلية المحددة غير موجودة.');
            $this->redirect('/site-admin?tab=colleges');
        }

        $this->storage->updateCollege($slug, [
            'name' => $this->input('name'),
            'dean' => $this->input('dean'),
            'subdomain' => $this->input('subdomain'),
            'headline' => $this->input('headline'),
            'about' => $this->input('about'),
            'state' => $this->input('state', 'ولاية الخرطوم'),
            'city' => $this->input('city', 'الخرطوم'),
            'address' => $this->input('address', 'مقر الكلية'),
            'email' => $this->input('email', 'info@stu.edu.sd'),
            'phone' => $this->input('phone', '+249 183 000000'),
            'logo_image' => $this->input('logo_image'),
            'cover_image' => $this->input('cover_image'),
            'gallery_image' => $this->input('gallery_image'),
        ]);

        Session::flash('message', 'تم تحديث بيانات الكلية بنجاح.');
        $this->redirect('/site-admin?tab=colleges');
    }

    public function deleteCollege(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slug = $this->input('college_slug');
        if ($slug === '' || !$this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'الكلية المحددة غير موجودة.');
            $this->redirect('/site-admin?tab=colleges');
        }

        $this->storage->deleteCollege($slug);

        Session::flash('message', 'تم حذف الكلية وجميع بياناتها وأقسامها بنجاح.');
        $this->redirect('/site-admin?tab=colleges');
    }

    // =========================================================================
    // DEANSHIPS CRUD (إدارة العمادات)
    // =========================================================================
    public function createDeanship(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $slug = $this->slugify($this->input('slug'));
        if ($slug === '') {
            $slug = 'deanship-' . substr(md5($name . time()), 0, 8);
        }

        if ($name === '') {
            Session::flash('error', 'يرجى إدخال اسم العمادة.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->addDeanship([
            'slug' => $slug,
            'name' => $name,
            'dean_name' => $this->input('dean_name'),
            'dean_photo' => $this->resolvePhotoInput('dean_photo_upload', 'dean_photo', '', 'deanships', 'dean_'),
            'icon' => $this->input('icon', '🎓'),
            'description' => $this->input('description'),
            'duties' => $this->input('duties'),
            'contact_email' => $this->input('contact_email', 'info@stu.edu.sd'),
            'phone' => $this->input('phone', '+249 183 712345'),
            'location' => $this->input('location', 'المقر المركزي - الخرطوم'),
            'vision' => $this->input('vision'),
            'mission' => $this->input('mission'),
            'dean_message' => $this->input('dean_message'),
            'office_hours' => $this->input('office_hours', 'الأحد - الخميس: 8:00 ص - 3:00 م'),
        ]);

        Session::flash('message', 'تمت إضافة العمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    public function updateDeanship(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $name = trim($this->input('name'));
        $slug = $this->slugify($this->input('slug'));

        if ($id <= 0 || $name === '') {
            Session::flash('error', 'بيانات العمادة غير صحيحة.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->updateDeanship($id, [
            'slug' => $slug,
            'name' => $name,
            'dean_name' => $this->input('dean_name'),
            'dean_photo' => $this->resolvePhotoInput('dean_photo_upload', 'dean_photo', 'current_dean_photo', 'deanships', 'dean_'),
            'icon' => $this->input('icon', '🎓'),
            'description' => $this->input('description'),
            'duties' => $this->input('duties'),
            'contact_email' => $this->input('contact_email', 'info@stu.edu.sd'),
            'phone' => $this->input('phone'),
            'location' => $this->input('location'),
            'vision' => $this->input('vision'),
            'mission' => $this->input('mission'),
            'dean_message' => $this->input('dean_message'),
            'office_hours' => $this->input('office_hours'),
        ]);

        Session::flash('message', 'تم تحديث بيانات العمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    public function deleteDeanship(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف العمادة غير صحيح.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->deleteDeanship($id);
        Session::flash('message', 'تم حذف العمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    public function updateLeadership(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $officeKey = trim($this->input('office_key'));
        $allowed = ['president', 'deputy_president', 'provost'];
        if (!in_array($officeKey, $allowed, true)) {
            Session::flash('error', 'المنصب القيادي المحدد غير صحيح.');
            $this->redirect('/site-admin?tab=administrations');
        }

        $officeTitle = trim($this->input('office_title'));
        $personName = trim($this->input('person_name'));
        if ($officeTitle === '' || $personName === '') {
            Session::flash('error', 'يرجى إدخال المسمى القيادي والاسم الكامل.');
            $this->redirect('/site-admin?tab=administrations');
        }

        $finalPhoto = $this->resolvePhotoInput('photo_upload', 'photo_path', 'current_photo', 'leadership', 'leader_');

        $this->storage->saveLeadershipOffice($officeKey, [
            'office_title' => $officeTitle,
            'office_title_en' => $this->input('office_title_en'),
            'person_name' => $personName,
            'person_name_en' => $this->input('person_name_en'),
            'photo_path' => $finalPhoto,
            'message' => $this->input('message'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
        ]);

        Session::flash('message', 'تم تحديث بطاقة القيادة العليا بنجاح.');
        $this->redirect('/site-admin?tab=administrations');
    }

    private function resolvePhotoInput(string $uploadField, string $urlField, string $currentField, string $subdir, string $prefix): string
    {
        if (isset($_FILES[$uploadField])) {
            $uploaded = $this->storeUploadedImageFromFile($_FILES[$uploadField], $subdir, $prefix);
            if ($uploaded !== null) {
                return $uploaded;
            }
        }

        $current = $currentField !== '' ? trim($this->input($currentField)) : '';
        $submitted = trim($this->input($urlField));
        if ($submitted === '') {
            return '';
        }

        return $this->isSafeImageUrl($submitted) ? $submitted : $current;
    }

    private function isSafeImageUrl(string $value): bool
    {
        $value = trim($value);
        if ($value === '') {
            return false;
        }
        if (str_starts_with($value, '/') && !str_starts_with($value, '//')) {
            return true;
        }
        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true);
    }

    private function handleLeadershipPhotoUpload(string $field): ?string
    {
        if (!isset($_FILES[$field])) {
            return null;
        }
        return $this->storeUploadedImageFromFile($_FILES[$field], 'leadership', 'leader_');
    }

    private function storeUploadedImageFromFile(array $fileEntry, string $subdir, string $prefix): ?string
    {
        if ((int) ($fileEntry['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if ((int) ($fileEntry['size'] ?? 0) > 5 * 1024 * 1024) {
            return null;
        }

        $tmpName = (string) ($fileEntry['tmp_name'] ?? '');
        $ext = strtolower(pathinfo((string) ($fileEntry['name'] ?? ''), PATHINFO_EXTENSION));
        if ($tmpName === '' || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || @getimagesize($tmpName) === false) {
            return null;
        }

        $dir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subdir;
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $fileName = $prefix . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($tmpName, $dir . DIRECTORY_SEPARATOR . $fileName)) {
            return null;
        }

        return rtrim((string) ($this->config['base_url'] ?? ''), '/') . '/public/uploads/' . $subdir . '/' . $fileName;
    }

    // =========================================================================
    // ADMINISTRATIONS CRUD (إدارة الإدارات المركزية للجامعة)
    // =========================================================================
    public function createAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $supervisorOffice = trim($this->input('supervisor_office', 'president'));

        if ($name === '') {
            Session::flash('error', 'يرجى إدخال اسم الإدارة.');
            $this->redirect('/site-admin?tab=administrations');
        }

        $this->storage->addAdministration([
            'college_slug' => '',
            'deanship_slug' => $this->input('deanship_slug'),
            'supervisor_office' => $supervisorOffice,
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
            'manager_photo' => $this->resolvePhotoInput('manager_photo_upload', 'manager_photo', 'current_manager_photo', 'administrations', 'dir_'),
            'role_title' => $this->input('role_title', 'مدير الإدارة'),
            'icon' => $this->input('icon', '🏛️'),
            'description' => $this->input('description'),
            'contact_info' => $this->input('contact_info'),
            'vision' => $this->input('vision'),
            'office_hours' => $this->input('office_hours', 'الأحد - الخميس: 8:00 ص - 3:00 م'),
            'email' => $this->input('email', 'admin@stu.edu.sd'),
            'phone' => $this->input('phone', '+249 183 712345'),
            'location' => $this->input('location', 'مبنى رئاسة الجامعة المركزي - أم درمان'),
        ]);

        Session::flash('message', 'تمت إضافة الإدارة المركزية بنجاح.');
        $this->redirect('/site-admin?tab=administrations');
    }

    public function updateAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $name = trim($this->input('name'));
        $supervisorOffice = trim($this->input('supervisor_office', 'president'));

        if ($id <= 0 || $name === '') {
            Session::flash('error', 'بيانات الإدارة غير صحيحة.');
            $this->redirect('/site-admin?tab=administrations');
        }

        $this->storage->updateAdministration($id, [
            'college_slug' => '',
            'deanship_slug' => $this->input('deanship_slug'),
            'supervisor_office' => $supervisorOffice,
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
            'manager_photo' => $this->resolvePhotoInput('manager_photo_upload', 'manager_photo', 'current_manager_photo', 'administrations', 'dir_'),
            'role_title' => $this->input('role_title', 'مدير الإدارة'),
            'icon' => $this->input('icon', '🏛️'),
            'description' => $this->input('description'),
            'contact_info' => $this->input('contact_info'),
            'vision' => $this->input('vision'),
            'office_hours' => $this->input('office_hours'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'location' => $this->input('location'),
        ]);

        Session::flash('message', 'تم تحديث بيانات الإدارة المركزية بنجاح.');
        $this->redirect('/site-admin?tab=administrations');
    }

    public function deleteAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف الإدارة غير صحيح.');
            $this->redirect('/site-admin?tab=administrations');
        }

        $this->storage->deleteAdministration($id);
        Session::flash('message', 'تم حذف الإدارة بنجاح.');
        $this->redirect('/site-admin?tab=administrations');
    }

    // =========================================================================
    // DEANSHIP ADMINISTRATIONS CRUD (إدارة الإدارات التابعة للعمادات)
    // =========================================================================
    public function createDeanshipAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $deanshipSlug = trim($this->input('deanship_slug'));

        if ($name === '' || $deanshipSlug === '') {
            Session::flash('error', 'يرجى إدخال اسم الإدارة واختيار العمادة التابعة.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->addAdministration([
            'college_slug' => '',
            'deanship_slug' => $deanshipSlug,
            'supervisor_office' => 'president',
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
            'manager_photo' => $this->resolvePhotoInput('manager_photo_upload', 'manager_photo', 'current_manager_photo', 'deanship-administrations', 'dean_'),
            'role_title' => $this->input('role_title', 'مدير الإدارة'),
            'icon' => $this->input('icon', '🏛️'),
            'description' => $this->input('description'),
            'contact_info' => '',
            'vision' => $this->input('vision'),
            'office_hours' => $this->input('office_hours'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'location' => $this->input('location'),
        ]);

        Session::flash('message', 'تمت إضافة الإدارة التابعة للعمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    public function updateDeanshipAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $deanshipSlug = trim($this->input('deanship_slug'));
        $name = trim($this->input('name'));

        if ($id <= 0 || $name === '' || $deanshipSlug === '') {
            Session::flash('error', 'بيانات الإدارة غير صحيحة.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->updateDeanshipAdministration($id, $deanshipSlug, [
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
            'manager_photo' => $this->resolvePhotoInput('manager_photo_upload', 'manager_photo', 'current_manager_photo', 'deanship-administrations', 'dean_'),
            'role_title' => $this->input('role_title', 'مدير الإدارة'),
            'icon' => $this->input('icon', '🏛️'),
            'description' => $this->input('description'),
            'vision' => $this->input('vision'),
            'office_hours' => $this->input('office_hours'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'location' => $this->input('location'),
        ]);

        Session::flash('message', 'تم تحديث بيانات الإدارة التابعة للعمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    public function deleteDeanshipAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $deanshipSlug = trim($this->input('deanship_slug'));
        if ($id <= 0 || $deanshipSlug === '') {
            Session::flash('error', 'معرف الإدارة أو العمادة غير صحيح.');
            $this->redirect('/site-admin?tab=deanships');
        }

        $this->storage->deleteDeanshipAdministration($id, $deanshipSlug);
        Session::flash('message', 'تم حذف الإدارة التابعة للعمادة بنجاح.');
        $this->redirect('/site-admin?tab=deanships');
    }

    // =========================================================================
    // FACULTY MEMBERS CRUD (إدارة هيئة التدريس)
    // =========================================================================
    public function createFacultyMember(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $collegeSlug = trim($this->input('college_slug'));

        if ($name === '' || $collegeSlug === '') {
            Session::flash('error', 'يرجى إدخال اسم عضو هيئة التدريس واختيار الكلية.');
            $this->redirect('/site-admin?tab=faculty');
        }

        $this->storage->addFacultyMember([
            'college_slug' => $collegeSlug,
            'department_name' => $this->input('department_name'),
            'name' => $name,
            'title' => $this->input('title', 'أستاذ مساعد'),
            'degree' => $this->input('degree', 'دكتوراه'),
            'specialization' => $this->input('specialization'),
            'email' => $this->input('email'),
            'avatar_image' => $this->input('avatar_image'),
            'bio' => $this->input('bio'),
            'research_interests' => $this->input('research_interests'),
            'office_hours' => $this->input('office_hours', 'الأحد والثلاثاء: 10 ص - 1 ظهراً'),
            'office_location' => $this->input('office_location', 'مكتب هيئة التدريس'),
            'phone' => $this->input('phone'),
            'google_scholar' => $this->input('google_scholar'),
            'research_gate' => $this->input('research_gate'),
            'linkedin' => $this->input('linkedin'),
        ]);

        Session::flash('message', 'تمت إضافة عضو هيئة التدريس بنجاح.');
        $this->redirect('/site-admin?tab=faculty');
    }

    public function updateFacultyMember(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $name = trim($this->input('name'));
        $collegeSlug = trim($this->input('college_slug'));

        if ($id <= 0 || $name === '' || $collegeSlug === '') {
            Session::flash('error', 'بيانات عضو هيئة التدريس غير صحيحة.');
            $this->redirect('/site-admin?tab=faculty');
        }

        $this->storage->updateFacultyMember($id, [
            'college_slug' => $collegeSlug,
            'department_name' => $this->input('department_name'),
            'name' => $name,
            'title' => $this->input('title', 'عضو هيئة تدريس'),
            'degree' => $this->input('degree'),
            'specialization' => $this->input('specialization'),
            'email' => $this->input('email'),
            'avatar_image' => $this->input('avatar_image'),
            'bio' => $this->input('bio'),
            'research_interests' => $this->input('research_interests'),
            'office_hours' => $this->input('office_hours'),
            'office_location' => $this->input('office_location'),
            'phone' => $this->input('phone'),
            'google_scholar' => $this->input('google_scholar'),
            'research_gate' => $this->input('research_gate'),
            'linkedin' => $this->input('linkedin'),
        ]);

        Session::flash('message', 'تم تحديث بيانات عضو هيئة التدريس بنجاح.');
        $this->redirect('/site-admin?tab=faculty');
    }

    public function deleteFacultyMember(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف عضو هيئة التدريس غير صحيح.');
            $this->redirect('/site-admin?tab=faculty');
        }

        $this->storage->deleteFacultyMember($id);
        Session::flash('message', 'تم حذف عضو هيئة التدريس بنجاح.');
        $this->redirect('/site-admin?tab=faculty');
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
