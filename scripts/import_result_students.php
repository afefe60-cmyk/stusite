<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require_once $root . '/app/Core/Database.php';
require_once $root . '/app/Core/Storage.php';
require_once $root . '/app/Repositories/StuPassRepository.php';

$config = require $root . '/config/app.php';
$sqlitePath = $argv[1] ?? 'E:\\wamp64old\\www\\result\\storage\\database.sqlite';
$collegeSlug = 'al-damazin';
$defaultPin = '123456';

if (!is_file($sqlitePath)) {
    fwrite(STDERR, "SQLite source not found: {$sqlitePath}\n");
    exit(1);
}

$mysqlDb = new Database($config['database']);
$mysqlDb->initializeSchema();
$storage = new Storage($mysqlDb, $config['legacy_storage_path'] ?? null);
$stuPass = $storage->stuPass();

if ($storage->findCollege($collegeSlug) === null) {
    fwrite(STDERR, "Target college slug '{$collegeSlug}' not found in MySQL colleges table.\n");
    exit(1);
}

$sqlite = new PDO('sqlite:' . $sqlitePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$sourceStudents = $sqlite->query(
    'SELECT university_number, full_name, batch_year, specialization, current_semester FROM students ORDER BY id ASC'
)->fetchAll();

$levelMap = static function (int $semester): array {
    return match (true) {
        $semester <= 1 => ['المستوى الأول', 'الفصل الأول'],
        $semester === 2 => ['المستوى الأول', 'الفصل الثاني'],
        $semester === 3 => ['المستوى الثاني', 'الفصل الثالث'],
        $semester === 4 => ['المستوى الثاني', 'الفصل الرابع'],
        $semester === 5 => ['المستوى الثالث', 'الفصل الخامس'],
        $semester === 6 => ['المستوى الثالث', 'الفصل السادس'],
        $semester === 7 => ['المستوى الرابع', 'الفصل السابع'],
        default => ['المستوى الرابع', 'الفصل الثامن'],
    };
};

$imported = 0;
$skipped = 0;

foreach ($sourceStudents as $row) {
    $studentNumber = strtoupper(trim((string) ($row['university_number'] ?? '')));
    $fullName = trim((string) ($row['full_name'] ?? ''));
    if ($studentNumber === '' || $fullName === '') {
        continue;
    }

    if ($stuPass->findStudentByNumber($studentNumber) !== null) {
        $skipped++;
        continue;
    }

    $semNum = max(1, (int) ($row['current_semester'] ?? 6));
    [$academicLevel, $semesterLabel] = $levelMap($semNum);
    $spec = trim((string) ($row['specialization'] ?? '')) ?: 'الكترونيات';
    $batch = trim((string) ($row['batch_year'] ?? ''));
    $deptDisplay = $batch !== '' ? "{$spec} ({$batch})" : $spec;

    $stuPass->createStudent([
        'student_number' => $studentNumber,
        'full_name' => $fullName,
        'full_name_en' => '',
        'college_slug' => $collegeSlug,
        'department_name' => $deptDisplay,
        'academic_level' => $academicLevel,
        'semester' => $semesterLabel,
        'phone' => '',
        'email' => '',
        'photo_path' => '',
        'password' => $defaultPin,
        'enrollment_status' => 'active',
        'issued_at' => date('Y-m-d'),
        'expires_at' => date('Y-m-d', strtotime('+1 year')),
    ]);
    $imported++;
}

$stats = $stuPass->getStats();
echo "IMPORT_COMPLETE: imported={$imported}, skipped={$skipped}, total_students={$stats['total_students']}, active_cards={$stats['active_cards']}\n";
