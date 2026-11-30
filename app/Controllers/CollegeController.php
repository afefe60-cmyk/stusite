<?php

declare(strict_types=1);

final class CollegeController extends Controller
{
    public function show(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $college = $this->storage->findCollege($slug);

        if ($college === null) {
            http_response_code(404);
            echo 'College not found';
            return;
        }

        $items = array_values(array_filter(
            $this->storage->all()['content'],
            fn (array $item): bool => $item['college_slug'] === $slug
        ));

        $departments = $this->storage->getDepartments($slug);
        $administrations = $this->storage->getCollegeAdministrations($slug);
        $faculty = $this->storage->getCollegeFaculty($slug);

        $this->render('college/show', [
            'college' => $college,
            'departments' => $departments,
            'administrations' => $administrations,
            'faculty' => $faculty,
            'items' => array_reverse($items),
        ]);
    }

    public function contact(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $college = $this->storage->findCollege($slug);

        if ($college === null) {
            http_response_code(404);
            echo 'College not found';
            return;
        }

        $this->render('college/contact', [
            'college' => $college,
            'successMessage' => Session::flash('inquiry_success'),
            'errorMessage' => Session::flash('inquiry_error'),
        ]);
    }

    public function submitInquiry(array $params = []): void
    {
        $this->validateCsrf();

        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $college = $this->storage->findCollege($slug);

        if ($college === null) {
            http_response_code(404);
            echo 'College not found';
            return;
        }

        $name = trim((string) $this->input('name', ''));
        $email = trim((string) $this->input('email', ''));
        $subject = trim((string) $this->input('subject', ''));
        $message = trim((string) $this->input('message', ''));

        if ($name === '' || $email === '' || $message === '') {
            Session::flash('inquiry_error', 'يرجى ملء جميع الحقول المطلوبة.');
            $this->redirect('/college/' . urlencode($slug) . '/contact');
            return;
        }

        $this->storage->addInquiry([
            'college_slug' => $slug,
            'name' => $name,
            'email' => $email,
            'subject' => $subject !== '' ? $subject : 'استفسار عام',
            'message' => $message,
        ]);

        Session::flash('inquiry_success', 'تم إرسال رسالتكم بنجاح إلى عمادة الكلية، وسيتواصل معكم الفريق المختص قريباً.');
        $this->redirect('/college/' . urlencode($slug) . '/contact');
    }
}
