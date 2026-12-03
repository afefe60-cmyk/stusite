<?php

declare(strict_types=1);

final class FacultyController extends Controller
{
    public function show(array $params = []): void
    {
        $id = (int) ($params['id'] ?? $this->input('id'));
        $member = $this->storage->getFacultyById($id);

        if ($member === null) {
            $this->renderError(404, __t('ملف عضو هيئة التدريس غير موجود', 'Faculty Profile Not Found'), __t('تعذر العثور على ملف عضو هيئة التدريس المطلوب.', 'Could not find the requested faculty profile.'));
            return;
        }

        $college = $this->storage->findCollege($member['college_slug']);
        $colleagues = array_filter(
            $this->storage->getCollegeFaculty($member['college_slug']),
            fn (array $m): bool => (int) $m['id'] !== $id
        );

        $this->render('faculty/show', [
            'member' => $member,
            'college' => $college,
            'colleagues' => array_values($colleagues),
        ]);
    }
}
