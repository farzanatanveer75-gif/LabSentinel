<?php

declare(strict_types=1);

$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';

$stats = get_system_stats();
$sessions = get_active_sessions();
$lures = get_evilginx_lures();
?>
<div class="grid gap-4 md:grid-cols-3 mb-6">
    <div class="bg-slate-900 border border-slate-800 rounded p-4">
        <p class="text-slate-400 text-sm">CPU Load (1m)</p>
        <p class="text-2xl font-bold"><?= htmlspecialchars((string) $stats['cpu_load_1m']) ?></p>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded p-4">
        <p class="text-slate-400 text-sm">Memory Usage</p>
        <p class="text-2xl font-bold"><?= htmlspecialchars((string) $stats['memory_percent']) ?>%</p>
        <p class="text-xs text-slate-500"><?= htmlspecialchars((string) $stats['memory_used_mb']) ?>MB / <?= htmlspecialchars((string) $stats['memory_total_mb']) ?>MB</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded p-4">
        <p class="text-slate-400 text-sm">Active Sessions</p>
        <p class="text-2xl font-bold"><?= count($sessions) ?></p>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="bg-slate-900 border border-slate-800 rounded p-4">
        <h3 class="text-lg font-semibold mb-3">Active Admin Sessions</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                <tr class="text-left text-slate-400 border-b border-slate-800">
                    <th class="py-2">User</th><th>IP</th><th>Created</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($sessions as $row): ?>
                    <tr class="border-b border-slate-800/50">
                        <td class="py-2"><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['ip_address']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="bg-slate-900 border border-slate-800 rounded p-4">
        <h3 class="text-lg font-semibold mb-3">Evilginx Lure URLs</h3>
        <?php if ($lures): ?>
            <ul class="space-y-2 text-sm">
                <?php foreach ($lures as $lure): ?>
                    <li class="bg-slate-800 p-3 rounded flex items-center justify-between gap-2">
                        <span class="truncate"><?= htmlspecialchars($lure['url']) ?></span>
                        <button class="bg-sky-700 text-xs px-2 py-1 rounded" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($lure['url'], ENT_QUOTES) ?>')">Copy</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-slate-400 text-sm">No lure URLs detected.</p>
        <?php endif; ?>
    </section>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
