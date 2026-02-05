<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', '1');
    ini_set('session.use_strict_mode', '1');
    session_name('labsentinel_admin');
    session_start();
}

const DB_HOST = '127.0.0.1';
const DB_NAME = 'labsentinel';
const DB_USER = 'labsentinel_user';
const DB_PASS = 'change-this-password';
const DB_CHARSET = 'utf8mb4';

const HOSTINGER_API_TOKEN = 'replace-with-hostinger-api-token';
const HOSTINGER_DOMAIN = 'example.com';

const LOG_FILES = [
    'evilginx' => '/var/log/evilginx.log',
    'gophish' => '/var/log/gophish.log',
];

const SERVICE_COMMANDS = [
    'evilginx' => [
        'start' => 'sudo systemctl start evilginx',
        'stop' => 'sudo systemctl stop evilginx',
        'restart' => 'sudo systemctl restart evilginx',
        'status' => 'sudo systemctl status evilginx --no-pager | head -n 20',
    ],
    'gophish' => [
        'start' => 'sudo systemctl start gophish',
        'stop' => 'sudo systemctl stop gophish',
        'restart' => 'sudo systemctl restart gophish',
        'status' => 'sudo systemctl status gophish --no-pager | head -n 20',
    ],
];

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
