<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Storage.php';

$config = require __DIR__ . '/../config/app.php';
$database = new Database($config['database']);
$storage = new Storage($database, $config['legacy_storage_path'] ?? null, false);
$storage->migrate();

echo "Database schema and seed migration completed successfully.\n";
