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
            'administrations' => $this->storage->getUniversityAdministrations(),
            'content' => array_slice(array_reverse($data['content']), 0, 6),
        ]);
    }

    public function news(): void
    {
        $this->listing('news', 'أحدث الأخبار');
    }

    public function events(): void
    {
        $this->listing('event', 'فعاليات الجامعة');
    }

    public function articles(): void
    {
        $this->listing('article', 'المقالات والمواد التحريرية');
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
