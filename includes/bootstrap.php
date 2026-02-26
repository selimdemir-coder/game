<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$config = require __DIR__ . '/../data/config.php';
$lang = $_GET['lang'] ?? $config['site']['default_language'];
if (!array_key_exists($lang, $config['site']['languages'])) {
    $lang = $config['site']['default_language'];
}

$user = currentUser();
