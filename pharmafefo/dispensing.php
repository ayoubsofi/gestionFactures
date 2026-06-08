<?php
$pageTitle = 'FEFO Dispensing';
require_once 'includes/data.php';

$batches = getMedicationBatches();
$searchQuery = $_GET['search'] ?? '';
$filteredBatches = $batches;

if ($searchQuery) {
    $filteredBatches = array_filter($batches, fn($b) => stripos($b['name'], $searchQuery) !== false || stripos($b['batch'], $searchQuery) !== false);
}

// Sort by expiry date (FEFO order)
usort($filteredBatches, fn($a, $b) => $a['days_left'] - $b['days_left']);
$filteredBatches = array_filter($filteredBatches, fn($b) => $b['days_left'] > 0);

$recommendation = !empty($filteredBatches) ? reset($filteredBatches) : null;

require_once 'includes/header.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<main class="ml-64 p-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">FEFO Smart Dispensing</h2>
            <p class="text-slate-500 mt-1">Dispense medications following First Expired First Out protocol</p>
        </div>
        <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-xl">
            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm text-blue-700 font-medium">FEFO Mode Active</span>
        </div>
    </div>

    <!-- Search Section -->
    <div class="glass-card rounded-2xl p-6 fefo-glow mb-6">
        <form method="GET" class="flex items-center gap-4">
            <div class="relative flex-1">
                <svg class="w-5 h-5 text-slate-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Search medication name or scan barcode..." class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
            </div>
            <button type="submit" class="px-6 py-3.5 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Search
            </button>
            <button type="button" class="px-6 py-3.5 bg-slate-100 text-slate-600 font-medium rounded-xl hover:bg-slate-200 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                Scan Barcode
            </button>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <!-- Recommended Batch -->
        <div class="col-span-1">
            <?php if ($recommendation): ?>
            <div class="glass-card rounded-2xl p-6 fefo-glow border-2 border-blue-200 bg-gradient-to-br from-blue-50/50 to-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-100 rounded-full -mr-16 -mt-16 opacity-50"></div>
                <div class="relative">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-blue-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-blue-700">FEFO RECOMMENDED</span>
                    </div>

                    <h3 class="text-xl font-bold text-slate-800 mb-2"><?= $recommendation['name'] ?></h3>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Batch Number</span>
                            <span class="text-sm font-mono font-medium text-slate-700"><?= $recommendation['batch'] ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Expiry Date</span>
                            <span class="text-sm font-medium text-slate-700"><?= date('M j, Y', strtotime($recommendation['expiry'])) ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Days Remaining</span>
                            <span class="text-sm font-bold <?= $recommendation['status']['text'] ?>"><?= $recommendation['days_left'] ?> days</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Available Qty</span>
                            <span class="text-sm font-medium text-slate-700"><?= $recommendation['quantity'] ?> units</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">FEFO Priority</span>
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full" style="width: <?= $recommendation['fefo_score'] ?>%"></div>
                                </div>
                                <span class="text-xs font-bold text-blue-600"><?= $recommendation['fefo_score'] ?>/100</span>
                            </div>
                        </div>
                    </div>

                    <!-- Dispense Controls -->
                    <div class="border-t border-blue-100 pt-4">
                        <label class="text-sm text-slate-600 mb-2 block">Quantity to dispense:</label>
                        <div class="flex gap-2 mb-4">
                            <input type="number" min="1" max="<?= $recommendation['quantity'] ?>" value="1" class="flex-1 px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <span class="px-3 py-2.5 bg-slate-50 rounded-xl text-sm text-slate-500">/ <?= $recommendation['quantity'] ?></span>
                        </div>
                        <button class="w-full px-6 py-3.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Confirm Dispense
                        </button>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="glass-card rounded-2xl p-6 fefo-glow text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-slate-500">No matching batches found</p>
                <p class="text-sm text-slate-400 mt-1">Try a different search term</p>
            </div>
            <?php endif; ?>

            <!-- Safety Notice -->
            <div class="mt-6 glass-card rounded-2xl p-5 fefo-glow border-l-4 border-l-amber-400">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-amber-800">Safety Notice</p>
                        <p class="text-xs text-amber-600 mt-1">Always verify batch details before dispensing. FEFO suggestions are automated — pharmacist confirmation required.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Batches List -->
        <div class="col-span-2 glass-card rounded-2xl fefo-glow overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800">Available Batches</h3>
                    <span class="text-sm text-slate-500">Sorted by expiry (FEFO)</span>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <?php $index = 0; foreach (array_values($filteredBatches) as $batch): $index++; ?>
                <div class="p-5 hover:bg-blue-50/30 transition-colors <?= $index === 1 ? 'bg-blue-50/50 ring-2 ring-blue-200 ring-inset' : '' ?>">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <?php if ($index === 1): ?>
                            <div class="w-10 h-10 rounded-xl bg-blue-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                            <?php else: ?>
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center">
                                <span class="text-sm font-bold text-slate-500">#<?= $index ?></span>
                            </div>
                            <?php endif; ?>
                            <div>
                                <p class="text-sm font-semibold text-slate-800"><?= $batch['name'] ?></p>
                                <p class="text-xs text-slate-500">Batch: <?= $batch['batch'] ?> &middot; <?= $batch['category'] ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6">
                            <div class="text-right">
                                <p class="text-sm font-medium text-slate-700"><?= date('M j, Y', strtotime($batch['expiry'])) ?></p>
                                <p class="text-xs <?= $batch['status']['text'] ?> font-medium"><?= $batch['days_left'] ?> days remaining</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-bold text-slate-700"><?= $batch['quantity'] ?></p>
                                <p class="text-xs text-slate-400">units</p>
                            </div>
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium <?= $batch['status']['bg'] ?> <?= $batch['status']['text'] ?>">
                                <?= $batch['status']['label'] ?>
                            </span>
                            <button class="px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
                                Select
                            </button>
                        </div>
                    </div>
                    <?php if ($index === 1): ?>
                    <div class="mt-3 flex items-center gap-2 text-xs text-blue-600 bg-blue-100/50 rounded-lg px-3 py-1.5 w-fit">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">FEFO Priority — Dispense this batch first</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

</body>
</html>
