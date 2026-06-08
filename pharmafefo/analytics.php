<?php
$pageTitle = 'Analytics & Reports';
require_once 'includes/data.php';

$batches = getMedicationBatches();
$monthlyLoss = getMonthlyLossData();
$topWasted = getTopWastedMedications();

$totalLoss = array_sum(array_column($monthlyLoss, 'loss'));
$totalWastedItems = array_sum(array_column($monthlyLoss, 'items'));
$avgMonthlyLoss = $totalLoss / count($monthlyLoss);

require_once 'includes/header.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<main class="ml-64 p-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Analytics & Loss Reports</h2>
            <p class="text-slate-500 mt-1">Track financial impact of expired medications and optimize purchasing</p>
        </div>
        <div class="flex items-center gap-3">
            <select class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option>Last 6 months</option>
                <option>Last 3 months</option>
                <option>Last year</option>
                <option>Custom range</option>
            </select>
            <button class="flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-medium hover:bg-slate-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Report
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <p class="text-sm text-slate-500 mb-2">Total Loss (6 months)</p>
            <p class="text-3xl font-bold text-red-600"><?= number_format($totalLoss, 2) ?></p>
            <p class="text-xs text-slate-400 mt-1">MAD</p>
            <div class="mt-3 flex items-center gap-1 text-xs text-red-500">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                <span>+12% vs previous period</span>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <p class="text-sm text-slate-500 mb-2">Avg Monthly Loss</p>
            <p class="text-3xl font-bold text-slate-800"><?= number_format($avgMonthlyLoss, 2) ?></p>
            <p class="text-xs text-slate-400 mt-1">MAD / month</p>
            <div class="mt-3 flex items-center gap-1 text-xs text-emerald-500">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                </svg>
                <span>-5% vs previous month</span>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <p class="text-sm text-slate-500 mb-2">Items Wasted</p>
            <p class="text-3xl font-bold text-slate-800"><?= $totalWastedItems ?></p>
            <p class="text-xs text-slate-400 mt-1">medication batches</p>
            <div class="mt-3 flex items-center gap-1 text-xs text-orange-500">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/>
                </svg>
                <span><?= count(array_filter($batches, fn($b) => $b['days_left'] <= 30 && $b['days_left'] > 0)) ?> at risk now</span>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-6 fefo-glow border-l-4 border-l-emerald-400">
            <p class="text-sm text-slate-500 mb-2">Potential Savings</p>
            <p class="text-3xl font-bold text-emerald-600"><?= number_format($totalLoss * 0.35, 2) ?></p>
            <p class="text-xs text-slate-400 mt-1">MAD (with optimal FEFO)</p>
            <div class="mt-3 flex items-center gap-1 text-xs text-emerald-500">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                </svg>
                <span>35% reduction possible</span>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-2 gap-6 mb-8">
        <!-- Loss Over Time -->
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-800">Expired Stock Value Over Time</h3>
                <div class="flex gap-2">
                    <button class="px-3 py-1 text-xs font-medium bg-blue-50 text-blue-600 rounded-lg">Value</button>
                    <button class="px-3 py-1 text-xs font-medium text-slate-400 rounded-lg hover:bg-slate-50">Items</button>
                </div>
            </div>
            <canvas id="lossChart" height="180"></canvas>
        </div>

        <!-- Category Distribution -->
        <div class="glass-card rounded-2xl p-6 fefo-glow">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Loss by Product Category</h3>
            <canvas id="categoryChart" height="180"></canvas>
        </div>
    </div>

    <!-- Top Wasted Medications Table -->
    <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Top 10 Most Wasted Medications</h3>
                <div class="flex gap-2">
                    <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-xl hover:bg-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        PDF
                    </button>
                    <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-xl hover:bg-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Excel
                    </button>
                </div>
            </div>
        </div>
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">#</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Medication</th>
                    <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Units Wasted</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Value Lost (MAD)</th>
                    <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Impact</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($topWasted as $i => $item): ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="w-7 h-7 rounded-lg <?= $i < 3 ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-500' ?> text-xs font-bold flex items-center justify-center">
                            <?= $i + 1 ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-slate-800"><?= $item['name'] ?></span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-sm font-medium text-slate-700"><?= $item['units_wasted'] ?></span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-bold text-red-600"><?= number_format($item['value_lost'], 2) ?></span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php $pct = ($item['value_lost'] / $totalLoss) * 100; ?>
                        <div class="inline-flex items-center gap-2">
                            <div class="w-20 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-red-400 rounded-full" style="width: <?= min(100, $pct * 2) ?>%"></div>
                            </div>
                            <span class="text-xs text-slate-500"><?= number_format($pct, 1) ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
// Loss Over Time Chart
const lossCtx = document.getElementById('lossChart').getContext('2d');
new Chart(lossCtx, {
    type: 'line',
    data: {
        labels: [<?= implode(',', array_map(fn($m) => "'" . $m['month'] . "'", $monthlyLoss)) ?>],
        datasets: [{
            label: 'Loss Value (MAD)',
            data: [<?= implode(',', array_column($monthlyLoss, 'loss')) ?>],
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 2,
            pointBackgroundColor: '#ef4444',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { callback: v => v.toLocaleString() + ' MAD' } },
            x: { grid: { display: false } }
        }
    }
});

// Category Chart
const catCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(catCtx, {
    type: 'bar',
    data: {
        labels: ['Antibiotics', 'Cardiovascular', 'Antidiabetics', 'Analgesics', 'Gastrointestinal', 'Respiratory'],
        datasets: [{
            label: 'Loss (MAD)',
            data: [975, 835, 4425, 725, 530, 1120],
            backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#f97316', '#06b6d4'],
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { callback: v => v + ' MAD' } },
            y: { grid: { display: false } }
        }
    }
});
</script>

</body>
</html>
