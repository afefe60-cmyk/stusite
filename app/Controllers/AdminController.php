<?php

declare(strict_types=1);

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $user = Auth::requireLogin();
        $data = $this->storage->all();
        $college = $this->storage->findCollege($user['college_slug']);
        $items = array_values(array_filter(
            $data['content'],
            fn (array $item): bool => $item['college_slug'] === $user['college_slug']
        ));
        $departments = $this->storage->getDepartments($user['college_slug']);
        $inquiries = $this->storage->getInquiries($user['college_slug']);

        $this->render('admin/dashboard', [
            'user' => $user,
            'college' => $college,
            'departments' => $departments,
            'inquiries' => $inquiries,
            'items' => array_reverse($items),
            'message' => Session::flash('message'),
        ]);
    }

    public function updateCollege(): void
    {
        $this->validateCsrf();
        $user = Auth::requireLogin();
        $current = $this->storage->findCollege($user['college_slug']);

        $logoImage = $this->handleImageUpload('logo_image_upload', $current['logo_image'] ?? '');
        $coverImage = $this->handleImageUpload('cover_image_upload', $current['cover_image'] ?? '');
        $galleryImage = $this->handleImageUpload('gallery_image_upload', $current['gallery_image'] ?? '');

        $this->storage->updateCollege($user['college_slug'], [
            'headline' => $this->input('headline'),
            'about' => $this->input('about'),
            'logo_image' => $this->input('logo_image', $logoImage) ?: $logoImage,
            'state' => $this->input('state', $current['state'] ?? 'ولاية الخرطوم'),
            'city' => $this->input('city', $current['city'] ?? 'الخرطوم'),
            'address' => $this->input('address', $current['address'] ?? 'مقر الكلية'),
            'email' => $this->input('email', $current['email'] ?? 'info@stu.edu.sd'),
            'phone' => $this->input('phone', $current['phone'] ?? '+249 183 000000'),
            'cover_image' => $this->input('cover_image', $coverImage) ?: $coverImage,
            'gallery_image' => $this->input('gallery_image', $galleryImage) ?: $galleryImage,
        ]);

        Session::flash('message', 'تم تحديث بيانات وهوية الكلية بنجاح.');
        $this->redirect('/admin');
    }

    public function createContent(): void
    {
        $this->validateCsrf();
        $user = Auth::requireLogin();

        $this->storage->addContent([
            'type' => $this->input('type'),
            'title' => $this->input('title'),
            'excerpt' => $this->input('excerpt'),
            'college_slug' => $user['college_slug'],
        ]);

        Session::flash('message', 'تم نشر المحتوى الجديد.');
        $this->redirect('/admin');
    }

    public function deleteContent(): void
    {
        $this->validateCsrf();
        $user = Auth::requireLogin();
        $this->storage->deleteContent($this->input('id'), $user['college_slug']);
        Session::flash('message', 'تم حذف المحتوى.');
        $this->redirect('/admin');
    }

    public function createDepartment(): void
    {
        $this->validateCsrf();
        $user = Auth::requireLogin();

        $name = $this->input('name');
        if ($name === '') {
            Session::flash('message', 'يرجى إدخال اسم القسم.');
            $this->redirect('/admin');
        }

        $this->storage->addDepartment([
            'college_slug' => $user['college_slug'],
            'name' => $name,
            'degree' => $this->input('degree', 'بكالوريوس'),
            'duration' => $this->input('duration', '4 سنوات'),
            'description' => $this->input('description'),
        ]);

        Session::flash('message', 'تمت إضافة القسم الأكاديمي بنجاح.');
        $this->redirect('/admin');
    }

    public function deleteDepartment(): void
    {
        $this->validateCsrf();
        $user = Auth::requireLogin();
        $this->storage->deleteDepartment((int) $this->input('id'), $user['college_slug']);
        Session::flash('message', 'تم حذف القسم الأكاديمي.');
        $this->redirect('/admin');
    }

    private function handleImageUpload(string $field, string $fallback): string
    {
        if (!isset($_FILES[$field]) || (int) $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return $fallback;
        }

        // Limit file size to 5MB
        if ($_FILES[$field]['size'] > 5 * 1024 * 1024) {
            return $fallback;
        }

        $tmpName = (string) $_FILES[$field]['tmp_name'];
        $originalName = (string) $_FILES[$field]['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if (!in_array($extension, $allowedExtensions, true)) {
            return $fallback;
        }

        // Validate MIME type
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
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
            return $fallback;
        }

        $targetDir = $this->config['upload_path'];

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = uniqid('college_', true) . '.' . $extension;
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmpName, $targetPath)) {
            return $fallback;
        }

        return rtrim($this->config['base_url'], '/') . '/public/uploads/colleges/' . $fileName;
    }
}
