<?php

declare(strict_types=1);

final class HomeController extends Controller
{
    public function comingSoon(): void
    {
        $this->render('home/coming-soon', []);
    }

    public function index(): void
    {
        $data = $this->storage->all();
        $this->render('home/index', [
            'hero' => $data['hero'],
            'aboutTabs' => $data['about_tabs'],
            'colleges' => $data['colleges'],
            'deanships' => $this->storage->getDeanships(),
            'leadership' => $this->storage->getLeadership(),
            'administrations' => $this->storage->getUniversityAdministrations(),
            'content' => array_slice(array_reverse($data['content']), 0, 6),
        ]);
    }

    public function news(): void
    {
        $this->listing('news', __t('أحدث الأخبار', 'Latest News'));
    }

    public function events(): void
    {
        $this->listing('event', __t('فعاليات الجامعة', 'University Events'));
    }

    public function articles(): void
    {
        $this->listing('article', __t('المقالات والمواد التحريرية', 'Articles & Research'));
    }

    public function search(): void
    {
        $query = $this->input('q');
        $results = $this->storage->search($query);

        $this->render('home/search', [
            'query' => $query,
            'results' => $results,
        ]);
    }

    public function switchLanguage(array $params = []): void
    {
        $locale = strtolower((string) ($params['locale'] ?? 'ar'));
        Lang::set($locale);

        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        $targetPath = '/';
        if ($referer !== '') {
            $parsed = parse_url($referer);
            $refHost = strtolower((string) ($parsed['host'] ?? ''));
            $curHost = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
            if ($refHost === '' || $refHost === $curHost) {
                $path = (string) ($parsed['path'] ?? '/');
                $baseUrl = rtrim((string) ($this->config['base_url'] ?? ''), '/');
                if ($baseUrl !== '' && str_starts_with($path, $baseUrl)) {
                    $path = substr($path, strlen($baseUrl)) ?: '/';
                }
                $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?' . $parsed['query'] : '';
                if (!str_starts_with($path, '/lang/')) {
                    $targetPath = $path . $query;
                }
            }
        }

        $this->redirect($targetPath);
    }

    public function showContent(array $params = []): void
    {
        $id = (string) ($params['id'] ?? $this->input('id'));
        $item = $id !== '' ? $this->storage->findContent($id) : null;

        if ($item === null) {
            $this->renderError(
                404,
                __t('المنشور غير موجود', 'Publication Not Found'),
                __t('تعذر العثور على الخبر أو الفعالية أو المقال المطلوب.', 'Could not find the requested news, event, or article.')
            );
            return;
        }

        $collegeSlug = (string) ($item['college_slug'] ?? '');
        $college = $collegeSlug !== '' ? $this->storage->findCollege($collegeSlug) : null;
        $relatedItems = $this->storage->getRelatedContent($id, (string) ($item['type'] ?? 'news'), 3);

        $this->render('home/content-show', [
            'item' => $item,
            'college' => $college,
            'relatedItems' => $relatedItems,
        ]);
    }

    private function listing(string $type, string $title): void
    {
        $data = $this->storage->all();
        $allItems = array_values(array_filter($data['content'], fn (array $item): bool => $item['type'] === $type));
        $allItems = array_reverse($allItems);

        $perPage = 6;
        $totalItems = count($allItems);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = max(1, min((int) ($this->input('page', '1')), $totalPages));
        $offset = ($page - 1) * $perPage;

        $items = array_slice($allItems, $offset, $perPage);

        $this->render('home/listing', [
            'title' => $title,
            'type' => $type,
            'items' => $items,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'colleges' => $data['colleges'],
        ]);
    }
}
