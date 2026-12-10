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
            $this->renderError(404, __t('العمادة غير موجودة', 'Deanship Not Found'), __t('تعذر العثور على العمادة المطلوبة.', 'Could not find the requested deanship.'));
            return;
        }

        $allDeanships = $this->storage->getDeanships();
        $administrations = $this->storage->getDeanshipAdministrations($slug);

        $this->render('deanship/show', [
            'deanship' => $deanship,
            'allDeanships' => $allDeanships,
            'administrations' => $administrations,
        ]);
    }
}
