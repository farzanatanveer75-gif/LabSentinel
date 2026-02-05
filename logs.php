<?php

declare(strict_types=1);

$pageTitle = 'Log Viewer';
require_once __DIR__ . '/header.php';

$logKey = in_array($_GET['log'] ?? 'evilginx', ['evilginx', 'gophish'], true) ? (string) $_GET['log'] : 'evilginx';
$lines = isset($_GET['lines']) ? (int) $_GET['lines'] : 100;
$content = tail_log($logKey, $lines);
?>
<div class="bg-slate-900 border border-slate-800 rounded p-4 mb-4 flex flex-wrap items-end gap-3">
    <form method="get" class="flex flex-wrap items-end gap-2 text-sm">
        <div>
            <label class="block text-slate-400">Log</label>
            <select name="log" class="rounded bg-slate-800 border border-slate-700 px-3 py-2">
                <option value="evilginx" <?= $logKey === 'evilginx' ? 'selected' : '' ?>>evilginx</option>
                <option value="gophish" <?= $logKey === 'gophish' ? 'selected' : '' ?>>gophish</option>
            </select>
        </div>
        <div>
            <label class="block text-slate-400">Lines</label>
            <input name="lines" type="number" min="10" max="500" value="<?= htmlspecialchars((string) $lines) ?>" class="rounded bg-slate-800 border border-slate-700 px-3 py-2 w-28">
        </div>
        <button class="bg-sky-600 hover:bg-sky-500 rounded px-4 py-2">Refresh</button>
    </form>
</div>
<pre class="bg-black/40 border border-slate-800 rounded p-4 text-xs whitespace-pre-wrap max-h-[65vh] overflow-auto"><?= htmlspecialchars($content) ?></pre>
<?php require_once __DIR__ . '/footer.php'; ?>
