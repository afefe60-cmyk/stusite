<?php

declare(strict_types=1);

$configuredBaseUrl = getenv('APP_BASE_URL');

if ($configuredBaseUrl === false || $configuredBaseUrl === null || trim($configuredBaseUrl) === '') {
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDirectory = str_replace('\\', '/', dirname($scriptName));
    $configuredBaseUrl = $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/');
}

return [
    'name' => 'Sudan Technological University',
    'short_name' => 'STU',
    'coming_soon' => true,
    'base_url' => $configuredBaseUrl,
    'database' => require __DIR__ . '/database.php',
    'legacy_storage_path' => __DIR__ . '/../storage/data.json',
    'upload_path' => __DIR__ . '/../public/uploads/colleges',
];
