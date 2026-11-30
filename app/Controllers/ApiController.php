<?php

declare(strict_types=1);

final class ApiController extends Controller
{
    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');

        echo json_encode([
            'status' => $statusCode >= 200 && $statusCode < 300 ? 'success' : 'error',
            'timestamp' => date('c'),
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        exit;
    }

    public function colleges(): void
    {
        $data = $this->storage->all();
        $this->jsonResponse([
            'count' => count($data['colleges']),
            'colleges' => $data['colleges'],
        ]);
    }

    public function college(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $college = $this->storage->findCollege($slug);

        if ($college === null) {
            $this->jsonResponse(['message' => 'الكلية غير موجودة'], 404);
        }

        $allData = $this->storage->all();
        $content = array_values(array_filter(
            $allData['content'],
            fn (array $item): bool => $item['college_slug'] === $slug
        ));
        $departments = $this->storage->getDepartments($slug);

        $this->jsonResponse([
            'college' => $college,
            'departments' => $departments,
            'content' => array_reverse($content),
        ]);
    }

    public function news(): void
    {
        $this->contentListing('news');
    }

    public function events(): void
    {
        $this->contentListing('event');
    }

    public function articles(): void
    {
        $this->contentListing('article');
    }

    private function contentListing(string $type): void
    {
        $all = $this->storage->all();
        $items = array_values(array_filter($all['content'], fn (array $item): bool => $item['type'] === $type));

        $this->jsonResponse([
            'type' => $type,
            'count' => count($items),
            'items' => array_reverse($items),
        ]);
    }
}
