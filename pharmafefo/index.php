<?php
$pageTitle = 'Dashboard';
require_once 'includes/data.php';

$batches = getMedicationBatches();
$stats = getDashboardStats($batches);
$fefoNext = getFefoRecommendation($batches);

// Sort batches by FEFO score (highest first)
usort($batches, fn($a, $b) => $b['fefo_score'] - $a['fefo_score']);

require_once 'includes/header.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="ml-64 p-8">
    <!-- Top Bar -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Dashboard Overview</h2>
            <p class="text-slate-500 mt-1">Real-time FEFO stock monitoring</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative">
                <input type="text" placeholder="Search medications..." class="pl-10 pr-4 py-2.5 bg-white/70 backdrop-blur border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 w-72">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button class="relative p-2.5 bg-white/70 backdrop-blur border border-slate-200 rounded-xl hover:bg-white transition">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?= $stats['critical'] ?></span>
            </button>
            <div class="text-right">
                <p class="text-sm font-medium text-slate-700"><?= date('l, M j') ?></p>
                <p class="text-xs text-slate-400"><?= date('H:i') ?> UTC</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <!-- Total Stock -->
        <div class="glass-card rounded-2xl p-6 fefo-glow slide-in">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full"><?= $stats['total_batches'] ?> batches</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-800"><?= number_format($stats['total_quantity']) ?></h3>
            <p class="text-sm text-slate-500 mt-1">Total Stock Units</p>
        </div>

        <!-- Expiring Soon -->
        <div class="glass-card rounded-2xl p-6 fefo-glow slide-in" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-orange-600 bg-orange-50 px-2 py-1 rounded-full">&lt; 90 days</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-800"><?= $stats['expiring_soon'] ?></h3>
            <p class="text-sm text-slate-500 mt-1">Expiring Soon</p>
        </div>

        <!-- Critical Alerts -->
        <div class="glass-card rounded-2xl p-6 fefo-glow slide-in border-l-4 border-l-red-400" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500 animate-pulse-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">&lt; 30 days</span>
            </div>
            <h3 class="text-3xl font-bold text-red-600"><?= $stats['critical'] ?></h3>
            <p class="text-sm text-slate-500 mt-1">Critical Alerts</p>
        </div>

        <!-- Expired -->
        <div class="glass-card rounded-2xl p-6 fefo-glow slide-in" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-slate-600 bg-slate-100 px-2 py-1 rounded-full">Removed</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-800"><?= $stats['expired'] ?></h3>
            <p class="text-sm text-slate-500 mt-1">Expired Items</p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <!-- Medication Table -->
        <div class="col-span-2 glass-card rounded-2xl fefo-glow overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800">Medication Batches</h3>
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 text-xs font-medium bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">All</button>
                        <button class="px-3 py-1.5 text-xs font-medium text-slate-500 rounded-lg hover:bg-slate-50 transition">Critical</button>
                        <button class="px-3 py-1.5 text-xs font-medium text-slate-500 rounded-lg hover:bg-slate-50 transition">Warning</button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Product</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Batch</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Expiry</th>
                            <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Qty</th>
                            <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">FEFO Score</th>
                            <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach (array_slice($batches, 0, 10) as $batch): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <?php if ($batch['days_left'] <= 30 && $batch['days_left'] > 0): ?>
                                    <svg class="w-4 h-4 text-red-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <?php endif; ?>
                                    <span class="text-sm font-medium text-slate-800"><?= $batch['name'] ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-500 font-mono"><?= $batch['batch'] ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600"><?= date('M j, Y', strtotime($batch['expiry'])) ?></span>
                                <span class="block text-xs <?= $batch['status']['text'] ?>"><?= $batch['days_left'] > 0 ? $batch['days_left'] . ' days left' : abs($batch['days_left']) . ' days ago' ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-medium text-slate-700"><?= $batch['quantity'] ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <div class="w-16 h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full <?= $batch['fefo_score'] >= 80 ? 'bg-red-400' : ($batch['fefo_score'] >= 50 ? 'bg-orange-400' : 'bg-green-400') ?>" style="width: <?= $batch['fefo_score'] ?>%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-600"><?= $batch['fefo_score'] ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium <?= $batch['status']['bg'] ?> <?= $batch['status']['text'] ?>">
                                    <?= $batch['status']['label'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FEFO Suggestion Panel -->
        <div class="space-y-6">
            <!-- Next to Dispense -->
            <div class="glass-card rounded-2xl p-6 fefo-glow border-t-4 border-t-blue-500">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <h3 class="text-sm font-semibold text-slate-800">FEFO Suggestion</h3>
                </div>
                <p class="text-xs text-slate-500 mb-4">Next batch to dispense:</p>
                <?php if ($fefoNext): ?>
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                    <p class="font-semibold text-blue-800"><?= $fefoNext['name'] ?></p>
                    <p class="text-sm text-blue-600 mt-1">Batch: <?= $fefoNext['batch'] ?></p>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-xs text-blue-500">Expires: <?= date('M j, Y', strtotime($fefoNext['expiry'])) ?></span>
                        <span class="text-xs font-bold text-red-600"><?= $fefoNext['days_left'] ?> days</span>
                    </div>
                    <a href="dispensing.php" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Dispense Now
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Expiry Timeline Mini -->
            <div class="glass-card rounded-2xl p-6 fefo-glow">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Upcoming Expirations</h3>
                <div class="space-y-3">
                    <?php
                    $upcoming = array_filter($batches, fn($b) => $b['days_left'] > 0 && $b['days_left'] <= 90);
                    usort($upcoming, fn($a, $b) => $a['days_left'] - $b['days_left']);
                    foreach (array_slice($upcoming, 0, 5) as $item):
                    ?>
                    <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition">
                        <div class="w-2 h-2 rounded-full <?= $item['status']['badge'] ?>"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-slate-700 truncate"><?= $item['name'] ?></p>
                            <p class="text-[10px] text-slate-400"><?= $item['days_left'] ?> days left</p>
                        </div>
                        <span class="text-[10px] font-medium <?= $item['status']['text'] ?>"><?= $item['status']['label'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="glass-card rounded-2xl p-6 fefo-glow">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="stock-entry.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition group">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="text-sm text-slate-600 group-hover:text-blue-700">New Stock Entry</span>
                    </a>
                    <a href="alerts.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-red-50 transition group">
                        <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center group-hover:bg-red-200 transition">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/>
                            </svg>
                        </div>
                        <span class="text-sm text-slate-600 group-hover:text-red-700">View All Alerts</span>
                    </a>
                    <a href="analytics.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-emerald-50 transition group">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="text-sm text-slate-600 group-hover:text-emerald-700">Generate Report</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
