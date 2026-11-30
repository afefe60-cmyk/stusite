<?php

declare(strict_types=1);

final class AdministrationController extends Controller
{
    public function index(): void
    {
        $uniAdmins = $this->storage->getUniversityAdministrations();
        $collegeAdmins = $this->storage->getAllCollegeAdministrations();
        $colleges = $this->storage->all()['colleges'] ?? [];

        $this->render('administration/index', [
            'uniAdmins' => $uniAdmins,
            'collegeAdmins' => $collegeAdmins,
            'colleges' => $colleges,
        ]);
    }

    public function show(array $params = []): void
    {
        $id = (int) ($params['id'] ?? $this->input('id'));
        $administration = $this->storage->getAdministrationById($id);

        if ($administration === null) {
            http_response_code(404);
            echo 'Administration not found';
            return;
        }

        $college = null;
        if (!empty($administration['college_slug'])) {
            $college = $this->storage->findCollege($administration['college_slug']);
        }

        $relatedAdmins = $this->storage->getUniversityAdministrations();

        $this->render('administration/show', [
            'admin' => $administration,
            'college' => $college,
            'relatedAdmins' => $relatedAdmins,
        ]);
    }
}
