<?php
$pageTitle = 'Alerts & Risk Monitoring';
require_once 'includes/data.php';

$batches = getMedicationBatches();

// Categorize by risk
$expired = array_filter($batches, fn($b) => $b['days_left'] < 0);
$critical = array_filter($batches, fn($b) => $b['days_left'] > 0 && $b['days_left'] <= 30);
$warning = array_filter($batches, fn($b) => $b['days_left'] > 30 && $b['days_left'] <= 60);
$caution = array_filter($batches, fn($b) => $b['days_left'] > 60 && $b['days_left'] <= 90);
$safe = array_filter($batches, fn($b) => $b['days_left'] > 90);

$showCriticalOnly = isset($_GET['critical']);

require_once 'includes/header.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<main class="ml-64 p-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Expiration Alerts & Risk Monitoring</h2>
            <p class="text-slate-500 mt-1">Monitor medication expiry risks and prevent safety incidents</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="?critical" class="flex items-center gap-2 px-4 py-2.5 <?= $showCriticalOnly ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600 hover:bg-red-100' ?> rounded-xl text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
                Show Critical Only
            </a>
            <a href="alerts.php" class="px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-200 transition">
                Show All
            </a>
        </div>
    </div>

    <!-- Risk Severity Board -->
    <div class="grid grid-cols-5 gap-4 mb-8">
        <div class="glass-card rounded-2xl p-5 fefo-glow border-t-4 border-t-green-400">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                <span class="text-xs font-semibold text-green-700 uppercase">Safe</span>
            </div>
            <p class="text-3xl font-bold text-slate-800"><?= count($safe) ?></p>
            <p class="text-xs text-slate-500 mt-1">&gt; 90 days</p>
        </div>
        <div class="glass-card rounded-2xl p-5 fefo-glow border-t-4 border-t-yellow-400">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                <span class="text-xs font-semibold text-yellow-700 uppercase">Caution</span>
            </div>
            <p class="text-3xl font-bold text-slate-800"><?= count($caution) ?></p>
            <p class="text-xs text-slate-500 mt-1">60–90 days</p>
        </div>
        <div class="glass-card rounded-2xl p-5 fefo-glow border-t-4 border-t-orange-400">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-3 h-3 rounded-full bg-orange-400"></div>
                <span class="text-xs font-semibold text-orange-700 uppercase">Warning</span>
            </div>
            <p class="text-3xl font-bold text-slate-800"><?= count($warning) ?></p>
            <p class="text-xs text-slate-500 mt-1">30–60 days</p>
        </div>
        <div class="glass-card rounded-2xl p-5 fefo-glow border-t-4 border-t-red-500">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                <span class="text-xs font-semibold text-red-700 uppercase">Critical</span>
            </div>
            <p class="text-3xl font-bold text-red-600"><?= count($critical) ?></p>
            <p class="text-xs text-slate-500 mt-1">&lt; 30 days</p>
        </div>
        <div class="glass-card rounded-2xl p-5 fefo-glow border-t-4 border-t-red-900">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-3 h-3 rounded-full bg-red-900"></div>
                <span class="text-xs font-semibold text-red-900 uppercase">Expired</span>
            </div>
            <p class="text-3xl font-bold text-red-900"><?= count($expired) ?></p>
            <p class="text-xs text-slate-500 mt-1">Past due</p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <!-- Expiring within 30 days -->
        <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-red-50/50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <h3 class="text-sm font-bold text-red-800">Within 30 Days</h3>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($critical as $item): ?>
                <div class="p-4 hover:bg-red-50/30 transition">
                    <p class="text-sm font-medium text-slate-800"><?= $item['name'] ?></p>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-slate-500"><?= $item['batch'] ?></span>
                        <span class="text-xs font-bold text-red-600"><?= $item['days_left'] ?> days</span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($critical)): ?>
                <div class="p-6 text-center text-sm text-slate-400">No items</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Expiring within 60 days -->
        <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-orange-50/50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-sm font-bold text-orange-800">Within 60 Days</h3>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($warning as $item): ?>
                <div class="p-4 hover:bg-orange-50/30 transition">
                    <p class="text-sm font-medium text-slate-800"><?= $item['name'] ?></p>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-slate-500"><?= $item['batch'] ?></span>
                        <span class="text-xs font-bold text-orange-600"><?= $item['days_left'] ?> days</span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($warning)): ?>
                <div class="p-6 text-center text-sm text-slate-400">No items</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Expiring within 90 days -->
        <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-yellow-50/50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-sm font-bold text-yellow-800">Within 90 Days</h3>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($caution as $item): ?>
                <div class="p-4 hover:bg-yellow-50/30 transition">
                    <p class="text-sm font-medium text-slate-800"><?= $item['name'] ?></p>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-slate-500"><?= $item['batch'] ?></span>
                        <span class="text-xs font-bold text-yellow-700"><?= $item['days_left'] ?> days</span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($caution)): ?>
                <div class="p-6 text-center text-sm text-slate-400">No items</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-2 gap-6 mb-8">
        <!-- Expiry Timeline Chart -->
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Expiration Forecast (Next 3 Months)</h3>
            <canvas id="expiryTimeline" height="200"></canvas>
        </div>

        <!-- Risk Distribution Heatmap -->
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Risk Distribution by Category</h3>
            <canvas id="riskDistribution" height="200"></canvas>
        </div>
    </div>

    <!-- Notification Center -->
    <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">System Notifications</h3>
                <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">Mark all read</button>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            <?php foreach (array_slice(array_merge($expired, $critical), 0, 5) as $alert): ?>
            <div class="p-5 flex items-center gap-4 hover:bg-slate-50/50 transition">
                <div class="w-10 h-10 rounded-full <?= $alert['days_left'] < 0 ? 'bg-red-100' : 'bg-orange-100' ?> flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 <?= $alert['days_left'] < 0 ? 'text-red-600' : 'text-orange-600' ?>" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-slate-800">
                        <?= $alert['days_left'] < 0 ? 'EXPIRED' : 'CRITICAL' ?>: <?= $alert['name'] ?> (<?= $alert['batch'] ?>)
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        <?= $alert['days_left'] < 0 ? 'Expired ' . abs($alert['days_left']) . ' days ago — immediate removal required' : 'Expires in ' . $alert['days_left'] . ' days — prioritize dispensing' ?>
                    </p>
                </div>
                <span class="text-xs text-slate-400">Just now</span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<script>
// Expiry Timeline Chart
const timelineCtx = document.getElementById('expiryTimeline').getContext('2d');
new Chart(timelineCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5-8', 'Week 9-12'],
        datasets: [{
            label: 'Batches Expiring',
            data: [<?= count($critical) ?>, 2, 1, 3, <?= count($warning) ?>, <?= count($caution) ?>],
            backgroundColor: ['#ef4444', '#ef4444', '#f97316', '#f97316', '#eab308', '#22c55e'],
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// Risk Distribution Chart
const riskCtx = document.getElementById('riskDistribution').getContext('2d');
new Chart(riskCtx, {
    type: 'doughnut',
    data: {
        labels: ['Safe (>90d)', 'Caution (60-90d)', 'Warning (30-60d)', 'Critical (<30d)', 'Expired'],
        datasets: [{
            data: [<?= count($safe) ?>, <?= count($caution) ?>, <?= count($warning) ?>, <?= count($critical) ?>, <?= count($expired) ?>],
            backgroundColor: ['#22c55e', '#eab308', '#f97316', '#ef4444', '#7f1d1d'],
            borderWidth: 0,
            spacing: 2,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } }
        }
    }
});
</script>

</body>
</html>
