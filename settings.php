<?php

declare(strict_types=1);

$pageTitle = 'Settings';
require_once __DIR__ . '/header.php';
?>
<div class="bg-slate-900 border border-slate-800 rounded p-4 text-sm text-slate-300">
    <p>Update credentials and integration values in <code class="text-sky-300">config.php</code>.</p>
    <ul class="list-disc ml-6 mt-2 space-y-1 text-slate-400">
        <li>Database connection (DB_HOST, DB_NAME, DB_USER, DB_PASS)</li>
        <li>Hostinger DNS API token/domain</li>
        <li>Service command mappings and log paths</li>
    </ul>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
