<?php

declare(strict_types=1);

final class FacultyController extends Controller
{
    public function show(array $params = []): void
    {
        $id = (int) ($params['id'] ?? $this->input('id'));
        $member = $this->storage->getFacultyById($id);

        if ($member === null) {
            http_response_code(404);
            echo 'Faculty member not found';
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
