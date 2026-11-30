<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/app/Core/App.php';

$app = new App(require __DIR__ . '/config/app.php');
$app->run();
