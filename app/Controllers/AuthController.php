<?php

declare(strict_types=1);

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'message' => Session::flash('message'),
            'error' => Session::flash('error'),
        ]);
    }

    public function login(): void
    {
        $this->validateCsrf();

        $success = Auth::attempt($this->storage, $this->input('username'), $this->input('password'));

        if (!$success) {
            Session::flash('error', 'بيانات الدخول غير صحيحة.');
            $this->redirect('/login');
        }

        Session::flash('message', 'مرحباً بعودتك.');
        $user = Auth::user();
        $this->redirect(($user['role'] ?? '') === 'site_admin' ? '/site-admin' : '/admin');
    }

    public function logout(): void
    {
        $this->validateCsrf();

        Auth::logout();
        Session::flash('message', 'تم تسجيل الخروج بنجاح.');
        $this->redirect('/login');
    }
}
