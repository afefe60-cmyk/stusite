<?php

declare(strict_types=1);

final class SiteAdminController extends Controller
{
    public function dashboard(): void
    {
        $user = Auth::requireRole('site_admin');
        $data = $this->storage->all();

        $stuPass = $this->storage->stuPass();

        $this->render('admin/site-dashboard', [
            'user' => $user,
            'hero' => $data['hero'],
            'aboutTabs' => $data['about_tabs'],
            'siteSettings' => $data['site_settings'],
            'colleges' => $data['colleges'],
            'deanships' => $this->storage->getDeanships(),
            'administrations' => $this->storage->getAllAdministrations(),
            'facultyMembers' => $this->storage->getAllFaculty(),
            'content' => $data['content'],
            'users' => $data['users'],
            'stuPassStudents' => $stuPass->listStudents(null, '', 100),
            'stuPassStats' => $stuPass->getStats(null),
            'stuPassLogs' => $stuPass->getRecentLogs(null, 15),
            'message' => Session::flash('message'),
            'error' => Session::flash('error'),
        ]);
    }

    public function updateSettings(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slides = [];
        for ($index = 1; $index <= 3; $index++) {
            $slides[] = [
                'image' => $this->input("slide_{$index}_image"),
                'title' => $this->input("slide_{$index}_title"),
                'caption' => $this->input("slide_{$index}_caption"),
            ];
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
        $this->redirect('/site-admin');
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
            $this->redirect('/site-admin');
        }

        if ($this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'معرف الكلية مستخدم مسبقاً.');
            $this->redirect('/site-admin');
        }

        if ($this->storage->usernameExists($username)) {
            Session::flash('error', 'اسم المستخدم مستخدم مسبقاً.');
            $this->redirect('/site-admin');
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
        $this->redirect('/site-admin');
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
            $this->redirect('/site-admin#users-manager');
        }

        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            Session::flash('error', 'اسم الدخول يجب أن يتكون من 3 إلى 50 حرفاً (أحرف إنجليزية وأرقام أو . _ - فقط).');
            $this->redirect('/site-admin#users-manager');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.');
            $this->redirect('/site-admin#users-manager');
        }

        if ($this->storage->usernameExists($username)) {
            Session::flash('error', 'اسم الدخول مستخدم مسبقاً لمستخدم آخر.');
            $this->redirect('/site-admin#users-manager');
        }

        $assignment = $this->normalizeUserAssignment($role, $collegeSlug);
        if ($assignment === null) {
            $this->redirect('/site-admin#users-manager');
        }

        $this->storage->addUser([
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $assignment['role'],
            'college_slug' => $assignment['college_slug'],
        ]);

        Session::flash('message', 'تم إضافة المستخدم ومنح الصلاحية بنجاح.');
        $this->redirect('/site-admin#users-manager');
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
            $this->redirect('/site-admin#users-manager');
        }

        $assignment = $this->normalizeUserAssignment($role, $collegeSlug);
        if ($assignment === null) {
            $this->redirect('/site-admin#users-manager');
        }

        if ((int) ($currentUser['id'] ?? 0) === $userId && $assignment['role'] !== 'site_admin') {
            Session::flash('error', 'لا يمكنك سحب صلاحية مدير الموقع العام من حسابك الحالي.');
            $this->redirect('/site-admin#users-manager');
        }

        if (($target['role'] ?? '') === 'site_admin' && $assignment['role'] !== 'site_admin' && $this->storage->countUsersByRole('site_admin') <= 1) {
            Session::flash('error', 'لا يمكن تخفيض صلاحية آخر مدير موقع عام في النظام.');
            $this->redirect('/site-admin#users-manager');
        }

        $this->storage->updateUserAccess($userId, $assignment['role'], $assignment['college_slug']);
        Session::flash('message', 'تم تحديث صلاحيات المستخدم بنجاح.');
        $this->redirect('/site-admin#users-manager');
    }

    public function deleteUser(): void
    {
        $this->validateCsrf();
        $currentUser = Auth::requireRole('site_admin');

        $userId = (int) $this->input('user_id');
        $target = $userId > 0 ? $this->storage->findUserById($userId) : null;

        if ($target === null) {
            Session::flash('error', 'المستخدم غير موجود.');
            $this->redirect('/site-admin#users-manager');
        }

        if ((int) ($currentUser['id'] ?? 0) === $userId) {
            Session::flash('error', 'لا يمكنك حذف الحساب الذي تستخدمه حالياً.');
            $this->redirect('/site-admin#users-manager');
        }

        if (($target['role'] ?? '') === 'site_admin' && $this->storage->countUsersByRole('site_admin') <= 1) {
            Session::flash('error', 'لا يمكن حذف آخر مدير موقع عام في النظام.');
            $this->redirect('/site-admin#users-manager');
        }

        $this->storage->deleteUser($userId);
        Session::flash('message', 'تم حذف حساب المستخدم بنجاح.');
        $this->redirect('/site-admin#users-manager');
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
            $this->redirect('/site-admin#users-manager');
        }

        $this->storage->updateUserPassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
        Session::flash('message', 'تم تحديث كلمة المرور للمستخدم بنجاح.');
        $this->redirect('/site-admin#users-manager');
    }

    public function updateCollege(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slug = $this->input('college_slug');
        if ($slug === '' || !$this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'الكلية المحددة غير موجودة.');
            $this->redirect('/site-admin#colleges-manager');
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
        $this->redirect('/site-admin#colleges-manager');
    }

    public function deleteCollege(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $slug = $this->input('college_slug');
        if ($slug === '' || !$this->storage->collegeSlugExists($slug)) {
            Session::flash('error', 'الكلية المحددة غير موجودة.');
            $this->redirect('/site-admin#colleges-manager');
        }

        $this->storage->deleteCollege($slug);

        Session::flash('message', 'تم حذف الكلية وجميع بياناتها وأقسامها بنجاح.');
        $this->redirect('/site-admin#colleges-manager');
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
            $this->redirect('/site-admin#deanships-manager');
        }

        $this->storage->addDeanship([
            'slug' => $slug,
            'name' => $name,
            'dean_name' => $this->input('dean_name'),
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
        $this->redirect('/site-admin#deanships-manager');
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
            $this->redirect('/site-admin#deanships-manager');
        }

        $this->storage->updateDeanship($id, [
            'slug' => $slug,
            'name' => $name,
            'dean_name' => $this->input('dean_name'),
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
        $this->redirect('/site-admin#deanships-manager');
    }

    public function deleteDeanship(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف العمادة غير صحيح.');
            $this->redirect('/site-admin#deanships-manager');
        }

        $this->storage->deleteDeanship($id);
        Session::flash('message', 'تم حذف العمادة بنجاح.');
        $this->redirect('/site-admin#deanships-manager');
    }

    // =========================================================================
    // ADMINISTRATIONS CRUD (إدارة الإدارات والوحدات)
    // =========================================================================
    public function createAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $name = trim($this->input('name'));
        $collegeSlug = trim($this->input('college_slug'));

        if ($name === '') {
            Session::flash('error', 'يرجى إدخال اسم الإدارة أو الوحدة.');
            $this->redirect('/site-admin#administrations-manager');
        }

        $this->storage->addAdministration([
            'college_slug' => $collegeSlug,
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
            'role_title' => $this->input('role_title', 'مدير الإدارة'),
            'icon' => $this->input('icon', '🏛️'),
            'description' => $this->input('description'),
            'contact_info' => $this->input('contact_info'),
            'vision' => $this->input('vision'),
            'office_hours' => $this->input('office_hours', 'الأحد - الخميس: 8:00 ص - 3:00 م'),
            'email' => $this->input('email', 'admin@stu.edu.sd'),
            'phone' => $this->input('phone', '+249 183 712345'),
            'location' => $this->input('location', 'المقر المركزي / الكلية'),
        ]);

        Session::flash('message', 'تمت إضافة الإدارة بنجاح.');
        $this->redirect('/site-admin#administrations-manager');
    }

    public function updateAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        $name = trim($this->input('name'));
        $collegeSlug = trim($this->input('college_slug'));

        if ($id <= 0 || $name === '') {
            Session::flash('error', 'بيانات الإدارة غير صحيحة.');
            $this->redirect('/site-admin#administrations-manager');
        }

        $this->storage->updateAdministration($id, [
            'college_slug' => $collegeSlug,
            'name' => $name,
            'manager_name' => $this->input('manager_name'),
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

        Session::flash('message', 'تم تحديث بيانات الإدارة بنجاح.');
        $this->redirect('/site-admin#administrations-manager');
    }

    public function deleteAdministration(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف الإدارة غير صحيح.');
            $this->redirect('/site-admin#administrations-manager');
        }

        $this->storage->deleteAdministration($id);
        Session::flash('message', 'تم حذف الإدارة بنجاح.');
        $this->redirect('/site-admin#administrations-manager');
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
            $this->redirect('/site-admin#faculty-manager');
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
        $this->redirect('/site-admin#faculty-manager');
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
            $this->redirect('/site-admin#faculty-manager');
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
        $this->redirect('/site-admin#faculty-manager');
    }

    public function deleteFacultyMember(): void
    {
        $this->validateCsrf();
        Auth::requireRole('site_admin');

        $id = (int) $this->input('id');
        if ($id <= 0) {
            Session::flash('error', 'معرف عضو هيئة التدريس غير صحيح.');
            $this->redirect('/site-admin#faculty-manager');
        }

        $this->storage->deleteFacultyMember($id);
        Session::flash('message', 'تم حذف عضو هيئة التدريس بنجاح.');
        $this->redirect('/site-admin#faculty-manager');
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
