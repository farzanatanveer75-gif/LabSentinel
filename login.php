<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security token validation failed.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Username and password are required.';
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

            if (attempt_login($username, $password, $ip, $ua)) {
                header('Location: index.php');
                exit;
            }

            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LabSentinel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Admin Login</h1>
    <?php if ($error): ?>
        <div class="mb-4 p-3 rounded bg-red-900/40 border border-red-800 text-red-200 text-sm"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div>
            <label class="block mb-1 text-sm">Username</label>
            <input name="username" class="w-full rounded bg-slate-800 border border-slate-700 px-3 py-2" required>
        </div>
        <div>
            <label class="block mb-1 text-sm">Password</label>
            <input type="password" name="password" class="w-full rounded bg-slate-800 border border-slate-700 px-3 py-2" required>
        </div>
        <button class="w-full bg-sky-600 hover:bg-sky-500 rounded px-4 py-2 font-medium">Sign In</button>
    </form>
</div>
</body>
</html>
