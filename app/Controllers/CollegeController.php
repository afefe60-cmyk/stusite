<?php

declare(strict_types=1);

final class CollegeController extends Controller
{
    public function show(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $college = $this->storage->findCollege($slug);

        if ($college === null) {
            $this->renderError(404, __t('الكلية غير موجودة', 'College Not Found'), __t('تعذر العثور على صفحة الكلية المطلوبة.', 'Could not find the requested college page.'));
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
            $this->renderError(404, __t('الكلية غير موجودة', 'College Not Found'), __t('تعذر العثور على صفحة الكلية المطلوبة.', 'Could not find the requested college page.'));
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
            $this->renderError(404, __t('الكلية غير موجودة', 'College Not Found'), __t('تعذر العثور على صفحة الكلية المطلوبة.', 'Could not find the requested college page.'));
            return;
        }

        $rateKey = 'inquiry:' . RateLimiter::clientIp() . ':' . $slug;
        $maxAttempts = 5;
        $decaySeconds = 600;

        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts, $decaySeconds)) {
            $wait = RateLimiter::remainingSeconds($rateKey, $decaySeconds);
            Session::flash('inquiry_error', "تم إرسال عدة استفسارات متتالية. يرجى الانتظار {$wait} ثانية قبل المحاولة مرة أخرى.");
            $this->redirect('/college/' . urlencode($slug) . '/contact');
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

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('inquiry_error', 'يرجى إدخال بريد إلكتروني صحيح.');
            $this->redirect('/college/' . urlencode($slug) . '/contact');
            return;
        }

        RateLimiter::hit($rateKey, $decaySeconds);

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
