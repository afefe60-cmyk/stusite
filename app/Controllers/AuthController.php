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

        $username = $this->input('username');
        $rateKey = 'login:' . RateLimiter::clientIp() . ':' . strtolower($username);
        $maxAttempts = 5;
        $decaySeconds = 300;

        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts, $decaySeconds)) {
            $wait = RateLimiter::remainingSeconds($rateKey, $decaySeconds);
            Session::flash('error', "تم تجاوز الحد المسموح لمحاولات الدخول. يرجى المحاولة بعد {$wait} ثانية.");
            $this->redirect('/login');
        }

        $success = Auth::attempt($this->storage, $username, $this->input('password'));

        if (!$success) {
            RateLimiter::hit($rateKey, $decaySeconds);
            Session::flash('error', 'بيانات الدخول غير صحيحة.');
            $this->redirect('/login');
        }

        RateLimiter::clear($rateKey);
        Session::flash('message', 'مرحباً بعودتك.');
        $user = Auth::user();
        $role = (string) ($user['role'] ?? '');
        if ($role === 'site_admin') {
            $this->redirect('/site-admin');
        }
        if ($role === 'stu_pass_scanner') {
            $this->redirect('/stu-pass/scanner');
        }
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        $this->validateCsrf();

        Auth::logout();
        Session::flash('message', 'تم تسجيل الخروج بنجاح.');
        $this->redirect('/login');
    }
}
