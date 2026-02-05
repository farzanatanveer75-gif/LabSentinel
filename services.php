<?php

declare(strict_types=1);

$pageTitle = 'Service Control';
require_once __DIR__ . '/header.php';

$output = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $output = 'Invalid CSRF token';
    } else {
        $service = (string) ($_POST['service'] ?? '');
        $action = (string) ($_POST['action'] ?? '');
        $output = run_service_command($service, $action);
    }
}
?>
<div class="bg-slate-900 border border-slate-800 rounded p-4 mb-6">
    <h3 class="font-semibold mb-3">Manage Services</h3>
    <div class="space-y-4">
        <?php foreach (['evilginx', 'gophish'] as $service): ?>
            <form method="post" class="bg-slate-800 p-3 rounded flex flex-wrap items-center gap-2">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="service" value="<?= $service ?>">
                <span class="font-medium mr-4 uppercase"><?= htmlspecialchars($service) ?></span>
                <?php foreach (['start', 'stop', 'restart', 'status'] as $action): ?>
                    <button name="action" value="<?= $action ?>" class="px-3 py-1 rounded bg-sky-700 hover:bg-sky-600 text-sm"><?= ucfirst($action) ?></button>
                <?php endforeach; ?>
            </form>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($output !== null): ?>
    <pre class="bg-black/40 border border-slate-800 rounded p-4 text-xs whitespace-pre-wrap"><?= htmlspecialchars($output) ?></pre>
<?php endif; ?>
<?php require_once __DIR__ . '/footer.php'; ?>
