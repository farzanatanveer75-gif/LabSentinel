<?php

declare(strict_types=1);

$pageTitle = 'DNS Management';
require_once __DIR__ . '/header.php';

$message = null;
$domain = HOSTINGER_DOMAIN;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $message = ['type' => 'error', 'text' => 'Invalid CSRF token'];
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            $result = add_dns_record(
                $domain,
                (string) ($_POST['type'] ?? ''),
                (string) ($_POST['name'] ?? ''),
                (string) ($_POST['content'] ?? ''),
                (int) ($_POST['ttl'] ?? 300)
            );
            $message = ['type' => $result['ok'] ? 'ok' : 'error', 'text' => $result['ok'] ? 'Record added.' : 'API error while adding record'];
        }

        if ($action === 'delete') {
            $result = delete_dns_record($domain, (string) ($_POST['record_id'] ?? ''));
            $message = ['type' => $result['ok'] ? 'ok' : 'error', 'text' => $result['ok'] ? 'Record deleted.' : 'API error while deleting record'];
        }
    }
}

$recordsResponse = list_dns_records($domain);
$records = $recordsResponse['data']['records'] ?? [];
?>
<?php if ($message): ?><div class="mb-4 p-3 rounded <?= $message['type'] === 'ok' ? 'bg-emerald-900/30 border-emerald-700' : 'bg-red-900/30 border-red-700' ?> border"><?= htmlspecialchars($message['text']) ?></div><?php endif; ?>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="bg-slate-900 border border-slate-800 rounded p-4">
        <h3 class="font-semibold mb-3">Add DNS Record</h3>
        <form method="post" class="space-y-3 text-sm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="add">
            <div class="grid grid-cols-2 gap-2">
                <select name="type" class="rounded bg-slate-800 border border-slate-700 px-3 py-2"><option>A</option><option>CNAME</option><option>CAA</option></select>
                <input name="ttl" type="number" value="300" class="rounded bg-slate-800 border border-slate-700 px-3 py-2">
            </div>
            <input name="name" placeholder="Record name" class="w-full rounded bg-slate-800 border border-slate-700 px-3 py-2" required>
            <input name="content" placeholder="Content / Target" class="w-full rounded bg-slate-800 border border-slate-700 px-3 py-2" required>
            <button class="bg-sky-600 hover:bg-sky-500 rounded px-4 py-2">Create Record</button>
        </form>
    </section>

    <section class="bg-slate-900 border border-slate-800 rounded p-4">
        <h3 class="font-semibold mb-3">Current Records (<?= htmlspecialchars($domain) ?>)</h3>
        <div class="space-y-2 text-sm max-h-96 overflow-auto">
            <?php foreach ($records as $record): ?>
                <div class="bg-slate-800 rounded p-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-medium"><?= htmlspecialchars(($record['type'] ?? '') . ' ' . ($record['name'] ?? '')) ?></p>
                        <p class="text-slate-400 text-xs break-all"><?= htmlspecialchars($record['content'] ?? '') ?></p>
                    </div>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="record_id" value="<?= htmlspecialchars((string) ($record['id'] ?? '')) ?>">
                        <button class="text-xs bg-red-600 hover:bg-red-500 px-2 py-1 rounded">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
