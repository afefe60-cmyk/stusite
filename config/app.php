<?php

declare(strict_types=1);

$configuredBaseUrl = getenv('APP_BASE_URL');

if ($configuredBaseUrl === false || $configuredBaseUrl === null || trim($configuredBaseUrl) === '') {
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDirectory = str_replace('\\', '/', dirname($scriptName));
    $configuredBaseUrl = $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/');
}

$isLocalEnvironment = in_array(strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')), ['localhost', '127.0.0.1'], true)
    || str_starts_with((string) ($_SERVER['HTTP_HOST'] ?? ''), 'localhost:');

$isComingSoon = getenv('COMING_SOON') !== false
    ? filter_var(getenv('COMING_SOON'), FILTER_VALIDATE_BOOLEAN)
    : (!$isLocalEnvironment);

if (isset($_GET['coming_soon'])) {
    $isComingSoon = true;
}

return [
    'name' => 'Sudan Technological University',
    'short_name' => 'STU',
    'app_key' => getenv('APP_KEY') !== false ? (string) getenv('APP_KEY') : '',
    'coming_soon' => $isComingSoon,
    'base_url' => $configuredBaseUrl,
    'database' => require __DIR__ . '/database.php',
    'legacy_storage_path' => __DIR__ . '/../storage/data.json',
    'upload_path' => __DIR__ . '/../public/uploads/colleges',
];
