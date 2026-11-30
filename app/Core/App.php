<?php

declare(strict_types=1);

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/View.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Storage.php';
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../Controllers/HomeController.php';
require_once __DIR__ . '/../Controllers/CollegeController.php';
require_once __DIR__ . '/../Controllers/AuthController.php';
require_once __DIR__ . '/../Controllers/AdminController.php';
require_once __DIR__ . '/../Controllers/SiteAdminController.php';
require_once __DIR__ . '/../Controllers/ApiController.php';
require_once __DIR__ . '/../Controllers/DeanshipController.php';
require_once __DIR__ . '/../Controllers/AdministrationController.php';
require_once __DIR__ . '/../Controllers/FacultyController.php';

final class App
{
    public function __construct(private array $config)
    {
    }

    public function run(): void
    {
        Auth::setBaseUrl($this->config['base_url'] ?? '');

        // Coming Soon / Maintenance Mode Interceptor
        if (!empty($this->config['coming_soon'])) {
            $path = $this->requestPath();
            $allowedAdminPaths = ['/login', '/logout', '/admin', '/site-admin'];
            $isAllowed = false;
            foreach ($allowedAdminPaths as $allowed) {
                if ($path === $allowed || str_starts_with($path, $allowed . '/')) {
                    $isAllowed = true;
                    break;
                }
            }

            $isAdminPreview = (Auth::user() !== null && isset($_GET['preview']));

            if (!$isAllowed && !$isAdminPreview) {
                View::render('home/coming-soon', ['config' => $this->config]);
                return;
            }
        }

        try {
            $database = new Database($this->config['database']);
            $storage = new Storage($database, $this->config['legacy_storage_path'] ?? null);
        } catch (\Throwable $e) {
            View::render('home/coming-soon', ['config' => $this->config]);
            return;
        }

        $router = new Router($this->config, $storage);

        $router->get('/', [HomeController::class, 'index']);
        $router->get('/college', [CollegeController::class, 'show']);
        $router->get('/college/contact', [CollegeController::class, 'contact']);
        $router->post('/college/contact', [CollegeController::class, 'submitInquiry']);
        $router->get('/college/{slug}', [CollegeController::class, 'show']);
        $router->get('/college/{slug}/contact', [CollegeController::class, 'contact']);
        $router->post('/college/{slug}/contact', [CollegeController::class, 'submitInquiry']);
        $router->get('/news', [HomeController::class, 'news']);
        $router->get('/events', [HomeController::class, 'events']);
        $router->get('/articles', [HomeController::class, 'articles']);
        $router->get('/search', [HomeController::class, 'search']);

        $router->get('/deanships', [DeanshipController::class, 'index']);
        $router->get('/deanship/{slug}', [DeanshipController::class, 'show']);
        $router->get('/administrations', [AdministrationController::class, 'index']);
        $router->get('/administration/{id}', [AdministrationController::class, 'show']);
        $router->get('/faculty/{id}', [FacultyController::class, 'show']);

        $router->get('/login', [AuthController::class, 'showLogin']);
        $router->post('/login', [AuthController::class, 'login']);
        $router->post('/logout', [AuthController::class, 'logout']);

        $router->get('/admin', [AdminController::class, 'dashboard']);
        $router->post('/admin/college/update', [AdminController::class, 'updateCollege']);
        $router->post('/admin/content/create', [AdminController::class, 'createContent']);
        $router->post('/admin/content/delete', [AdminController::class, 'deleteContent']);
        $router->post('/admin/department/create', [AdminController::class, 'createDepartment']);
        $router->post('/admin/department/delete', [AdminController::class, 'deleteDepartment']);

        $router->get('/site-admin', [SiteAdminController::class, 'dashboard']);
        $router->post('/site-admin/settings/update', [SiteAdminController::class, 'updateSettings']);
        $router->post('/site-admin/colleges/create', [SiteAdminController::class, 'createCollege']);
        $router->post('/site-admin/colleges/update', [SiteAdminController::class, 'updateCollege']);
        $router->post('/site-admin/colleges/delete', [SiteAdminController::class, 'deleteCollege']);
        $router->post('/site-admin/users/reset-password', [SiteAdminController::class, 'resetUserPassword']);

        // Academic Deanships Management Routes
        $router->post('/site-admin/deanships/create', [SiteAdminController::class, 'createDeanship']);
        $router->post('/site-admin/deanships/update', [SiteAdminController::class, 'updateDeanship']);
        $router->post('/site-admin/deanships/delete', [SiteAdminController::class, 'deleteDeanship']);

        // Administrations Management Routes
        $router->post('/site-admin/administrations/create', [SiteAdminController::class, 'createAdministration']);
        $router->post('/site-admin/administrations/update', [SiteAdminController::class, 'updateAdministration']);
        $router->post('/site-admin/administrations/delete', [SiteAdminController::class, 'deleteAdministration']);

        // Faculty Members Management Routes
        $router->post('/site-admin/faculty/create', [SiteAdminController::class, 'createFacultyMember']);
        $router->post('/site-admin/faculty/update', [SiteAdminController::class, 'updateFacultyMember']);
        $router->post('/site-admin/faculty/delete', [SiteAdminController::class, 'deleteFacultyMember']);

        // RESTful API Endpoints
        $router->get('/api/colleges', [ApiController::class, 'colleges']);
        $router->get('/api/college/{slug}', [ApiController::class, 'college']);
        $router->get('/api/news', [ApiController::class, 'news']);
        $router->get('/api/events', [ApiController::class, 'events']);
        $router->get('/api/articles', [ApiController::class, 'articles']);

        $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $this->requestPath());
    }

    private function requestPath(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $baseUrl = rtrim($this->config['base_url'], '/');

        if ($baseUrl && str_starts_with($uri, $baseUrl)) {
            $uri = substr($uri, strlen($baseUrl)) ?: '/';
        }

        return $uri;
    }
}
