<?php

require_once __DIR__ . '/modules/database.php';
require_once __DIR__ . '/modules/page.php';
require_once __DIR__ . '/config.php';

$dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['database']};charset=utf8";
$db = new Database($dsn, $config['db']['username'], $config['db']['password']);
$page = new Page(__DIR__ . '/templates/index.tpl');

$requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$pageId = $requestedPage ?: 1;
$data = $db->Read('page', $pageId);

if (!$data) {
    $data = [
        'title' => 'Docker Secrets demo',
        'content' => 'Backend reads database credentials from files mounted into /run/secrets.',
    ];
}

echo $page->Render($data);
