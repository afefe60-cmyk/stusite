<?php

declare(strict_types=1);

final class AdministrationController extends Controller
{
    public function index(): void
    {
        $leadership = $this->storage->getLeadership();
        $uniAdmins = $this->storage->getUniversityAdministrations();
        $collegeAdmins = $this->storage->getAllCollegeAdministrations();
        $colleges = $this->storage->all()['colleges'] ?? [];

        $this->render('administration/index', [
            'leadership' => $leadership,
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
            $this->renderError(404, __t('الإدارة غير موجودة', 'Administration Not Found'), __t('تعذر العثور على الإدارة المطلوبة.', 'Could not find the requested administrative unit.'));
            return;
        }

        $college = null;
        if (!empty($administration['college_slug'])) {
            $college = $this->storage->findCollege($administration['college_slug']);
        }

        $leadershipMap = [];
        foreach ($this->storage->getLeadership() as $leader) {
            $key = (string) ($leader['office_key'] ?? '');
            if ($key !== '') {
                $leadershipMap[$key] = $leader;
            }
        }
        $relatedAdmins = $this->storage->getUniversityAdministrations();

        $this->render('administration/show', [
            'admin' => $administration,
            'college' => $college,
            'leadershipMap' => $leadershipMap,
            'relatedAdmins' => $relatedAdmins,
        ]);
    }
}
