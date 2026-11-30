<?php

declare(strict_types=1);

final class DeanshipController extends Controller
{
    public function index(): void
    {
        $deanships = $this->storage->getDeanships();

        $this->render('deanship/index', [
            'deanships' => $deanships,
        ]);
    }

    public function show(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? $this->input('slug'));
        $deanship = $this->storage->getDeanshipBySlug($slug);

        if ($deanship === null) {
            http_response_code(404);
            echo 'Deanship not found';
            return;
        }

        $allDeanships = $this->storage->getDeanships();

        $this->render('deanship/show', [
            'deanship' => $deanship,
            'allDeanships' => $allDeanships,
        ]);
    }
}
