<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_login();
$admin = current_admin();
$pageTitle = $pageTitle ?? 'LabSentinel Admin';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-900 border-r border-slate-800 p-4 hidden md:block">
        <h1 class="text-xl font-bold mb-6">LabSentinel</h1>
        <nav class="space-y-2 text-sm">
            <?php
            $items = [
                'index.php' => 'Dashboard',
                'dns.php' => 'DNS Management',
                'services.php' => 'Service Control',
                'logs.php' => 'Logs',
                'settings.php' => 'Settings',
            ];
            foreach ($items as $href => $label):
                $activeClass = $current === $href ? 'bg-sky-600 text-white' : 'hover:bg-slate-800 text-slate-300';
            ?>
                <a class="block px-3 py-2 rounded <?= $activeClass ?>" href="<?= $href ?>"><?= htmlspecialchars($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <main class="flex-1 p-4 md:p-8">
        <header class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold"><?= htmlspecialchars($pageTitle) ?></h2>
                <p class="text-slate-400 text-sm">Signed in as <?= htmlspecialchars($admin['username'] ?? 'admin') ?></p>
            </div>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <button class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded">Logout</button>
            </form>
        </header>
