<?php

declare(strict_types=1);

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $user = $this->requireCollegeStaff();
        $data = $this->storage->all();
        $college = $this->storage->findCollege($user['college_slug']);
        $items = array_values(array_filter(
            $data['content'],
            fn (array $item): bool => $item['college_slug'] === $user['college_slug']
        ));
        $departments = $this->storage->getDepartments($user['college_slug']);
        $inquiries = $this->storage->getInquiries($user['college_slug']);
        $stuPass = $this->storage->stuPass();

        $this->render('admin/dashboard', [
            'user' => $user,
            'college' => $college,
            'departments' => $departments,
            'inquiries' => $inquiries,
            'items' => array_reverse($items),
            'stuPassStudents' => $stuPass->listStudents($user['college_slug'], '', 100),
            'stuPassStats' => $stuPass->getStats($user['college_slug']),
            'stuPassLogs' => $stuPass->getRecentLogs($user['college_slug'], 15),
            'message' => Session::flash('message'),
        ]);
    }

    public function updateCollege(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $current = $this->storage->findCollege($user['college_slug']);

        $logoImage = $this->resolveCollegeImage('logo_image_upload', 'logo_image', $current['logo_image'] ?? '');
        $coverImage = $this->resolveCollegeImage('cover_image_upload', 'cover_image', $current['cover_image'] ?? '');
        $galleryImage = $this->resolveCollegeImage('gallery_image_upload', 'gallery_image', $current['gallery_image'] ?? '');

        $this->storage->updateCollege($user['college_slug'], [
            'headline' => $this->input('headline'),
            'about' => $this->input('about'),
            'logo_image' => $logoImage,
            'state' => $this->input('state', $current['state'] ?? 'ولاية الخرطوم'),
            'city' => $this->input('city', $current['city'] ?? 'الخرطوم'),
            'address' => $this->input('address', $current['address'] ?? 'مقر الكلية'),
            'email' => $this->input('email', $current['email'] ?? 'info@stu.edu.sd'),
            'phone' => $this->input('phone', $current['phone'] ?? '+249 183 000000'),
            'cover_image' => $coverImage,
            'gallery_image' => $galleryImage,
        ]);

        Session::flash('message', 'تم تحديث بيانات وهوية الكلية بنجاح.');
        $this->redirect('/admin');
    }

    public function createContent(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();

        $title = $this->input('title');
        $excerpt = $this->input('excerpt');
        if ($title === '' || $excerpt === '') {
            Session::flash('message', 'يرجى إدخال عنوان المحتوى والموجز.');
            $this->redirect('/admin#publish');
        }

        $image = $this->resolveCollegeImage('image_upload', 'image', '');

        $this->storage->addContent([
            'type' => $this->input('type', 'news'),
            'title' => $title,
            'excerpt' => $excerpt,
            'body' => $this->input('body'),
            'image' => $image,
            'college_slug' => $user['college_slug'],
        ]);

        Session::flash('message', 'تم نشر المحتوى الجديد.');
        $this->redirect('/admin#content-list');
    }

    public function updateContent(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $id = $this->input('id');
        $existing = $id !== '' ? $this->storage->findContent($id) : null;

        if ($existing === null || ($existing['college_slug'] ?? '') !== $user['college_slug']) {
            Session::flash('message', 'تعذر العثور على المنشور المطلوب.');
            $this->redirect('/admin#content-list');
        }

        $image = $this->resolveCollegeImage('image_upload', 'image', (string) ($existing['image'] ?? ''));

        $this->storage->updateContent($id, $user['college_slug'], [
            'type' => $this->input('type', (string) ($existing['type'] ?? 'news')),
            'title' => $this->input('title', (string) ($existing['title'] ?? '')),
            'excerpt' => $this->input('excerpt', (string) ($existing['excerpt'] ?? '')),
            'body' => $this->input('body'),
            'image' => $image,
        ]);

        Session::flash('message', 'تم تحديث المنشور بنجاح.');
        $this->redirect('/admin#content-list');
    }

    public function deleteContent(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $this->storage->deleteContent($this->input('id'), $user['college_slug']);
        Session::flash('message', 'تم حذف المحتوى.');
        $this->redirect('/admin#content-list');
    }

    public function createDepartment(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();

        $name = $this->input('name');
        if ($name === '') {
            Session::flash('message', 'يرجى إدخال اسم القسم.');
            $this->redirect('/admin#departments');
        }

        $this->storage->addDepartment([
            'college_slug' => $user['college_slug'],
            'name' => $name,
            'degree' => $this->input('degree', 'بكالوريوس'),
            'duration' => $this->input('duration', '4 سنوات'),
            'description' => $this->input('description'),
        ]);

        Session::flash('message', 'تمت إضافة القسم الأكاديمي بنجاح.');
        $this->redirect('/admin#departments');
    }

    public function updateDepartment(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $id = (int) $this->input('id');
        $name = $this->input('name');

        if ($id <= 0 || $name === '') {
            Session::flash('message', 'بيانات القسم غير مكتملة.');
            $this->redirect('/admin#departments');
        }

        $this->storage->updateDepartment($id, $user['college_slug'], [
            'name' => $name,
            'degree' => $this->input('degree', 'بكالوريوس'),
            'duration' => $this->input('duration', '4 سنوات'),
            'description' => $this->input('description'),
        ]);

        Session::flash('message', 'تم تحديث بيانات القسم الأكاديمي بنجاح.');
        $this->redirect('/admin#departments');
    }

    public function deleteDepartment(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $this->storage->deleteDepartment((int) $this->input('id'), $user['college_slug']);
        Session::flash('message', 'تم حذف القسم الأكاديمي.');
        $this->redirect('/admin#departments');
    }

    public function updateInquiry(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $id = (int) $this->input('id');

        if ($id > 0) {
            $this->storage->updateInquiryStatus(
                $id,
                $user['college_slug'],
                $this->input('status', 'new'),
                $this->input('admin_note')
            );
            Session::flash('message', 'تم تحديث حالة الاستفسار بنجاح.');
        }

        $this->redirect('/admin#inquiries');
    }

    public function deleteInquiry(): void
    {
        $this->validateCsrf();
        $user = $this->requireCollegeStaff();
        $id = (int) $this->input('id');

        if ($id > 0) {
            $this->storage->deleteInquiry($id, $user['college_slug']);
            Session::flash('message', 'تم حذف الاستفسار.');
        }

        $this->redirect('/admin#inquiries');
    }

    private function requireCollegeStaff(): array
    {
        $user = Auth::requireLogin();
        $role = (string) ($user['role'] ?? '');
        if ($role === 'stu_pass_scanner' || ($role !== 'site_admin' && empty($user['college_slug']))) {
            $this->renderError(403, __t('غير مصرح بالوصول', 'Access Denied'), __t('هذه اللوحة مخصصة لمحرري الكليات ومديري الموقع فقط.', 'This dashboard is restricted to college editors and site administrators.'));
            exit;
        }

        return $user;
    }

    private function resolveCollegeImage(string $uploadField, string $urlField, string $currentValue): string
    {
        $uploaded = $this->handleImageUpload($uploadField);
        if ($uploaded !== null) {
            return $uploaded;
        }

        $submittedUrl = $this->input($urlField);
        if ($submittedUrl === '') {
            return $currentValue;
        }

        return $this->isSafeImageReference($submittedUrl) ? $submittedUrl : $currentValue;
    }

    private function isSafeImageReference(string $value): bool
    {
        if (str_starts_with($value, '/') && !str_starts_with($value, '//')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true);
    }

    private function handleImageUpload(string $field): ?string
    {
        if (!isset($_FILES[$field]) || (int) $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Limit file size to 5MB
        if ((int) $_FILES[$field]['size'] > 5 * 1024 * 1024) {
            return null;
        }

        $tmpName = (string) $_FILES[$field]['tmp_name'];
        $originalName = (string) $_FILES[$field]['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $allowedExtensions, true)) {
            return null;
        }

        // Validate MIME type and actual raster image headers
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = null;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            }
        } elseif (function_exists('mime_content_type')) {
            $mime = mime_content_type($tmpName);
        }

        if ($mime !== null && !in_array($mime, $allowedMimes, true)) {
            return null;
        }

        if (@getimagesize($tmpName) === false) {
            return null;
        }

        $targetDir = $this->config['upload_path'];

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = 'college_' . bin2hex(random_bytes(12)) . '.' . $extension;
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmpName, $targetPath)) {
            return null;
        }

        return rtrim($this->config['base_url'], '/') . '/public/uploads/colleges/' . $fileName;
    }
}
