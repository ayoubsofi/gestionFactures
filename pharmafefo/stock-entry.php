<?php
$pageTitle = 'Stock Entry';
require_once 'includes/data.php';

$batches = getMedicationBatches();
$stats = getDashboardStats($batches);

require_once 'includes/header.php';
?>

<?php require_once 'includes/sidebar.php'; ?>

<main class="ml-64 p-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Stock Entry / Reception</h2>
            <p class="text-slate-500 mt-1">Register new medication deliveries with FEFO classification</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Auto-FEFO Classification
            </span>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <!-- Entry Form (Step Wizard) -->
        <div class="col-span-2">
            <div class="glass-card rounded-2xl fefo-glow overflow-hidden">
                <!-- Step Indicator -->
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3" id="step-indicators">
                            <div class="flex items-center gap-2 step-active" data-step="1">
                                <div class="w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center">1</div>
                                <span class="text-sm font-medium text-blue-700">Product Info</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <div class="flex items-center gap-2" data-step="2">
                                <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 text-sm font-bold flex items-center justify-center">2</div>
                                <span class="text-sm font-medium text-slate-400">Batch Details</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <div class="flex items-center gap-2" data-step="3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 text-sm font-bold flex items-center justify-center">3</div>
                                <span class="text-sm font-medium text-slate-400">Confirmation</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Product Info -->
                <div class="p-8" id="step-1">
                    <h3 class="text-lg font-semibold text-slate-800 mb-6">Product Information</h3>

                    <div class="space-y-5">
                        <!-- Barcode Scan -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Barcode / Product Code</label>
                            <div class="flex gap-3">
                                <input type="text" id="barcode" placeholder="Scan or enter barcode..." class="flex-1 px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 bg-slate-50">
                                <button class="px-5 py-3 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                    </svg>
                                    Scan
                                </button>
                            </div>
                        </div>

                        <!-- Product Name -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Product Name <span class="text-red-500">*</span></label>
                            <input type="text" id="product-name" placeholder="e.g., Amoxicillin 500mg" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                        </div>

                        <!-- Category & Supplier -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Category <span class="text-red-500">*</span></label>
                                <select class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 bg-white">
                                    <option value="">Select category...</option>
                                    <option>Antibiotics</option>
                                    <option>Anti-inflammatory</option>
                                    <option>Analgesics</option>
                                    <option>Gastrointestinal</option>
                                    <option>Antidiabetics</option>
                                    <option>Cardiovascular</option>
                                    <option>Antihistamines</option>
                                    <option>Respiratory</option>
                                    <option>Antidepressants</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Supplier <span class="text-red-500">*</span></label>
                                <select class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 bg-white">
                                    <option value="">Select supplier...</option>
                                    <option>PharmaCorp</option>
                                    <option>MedSupply Inc</option>
                                    <option>GlobalMed</option>
                                    <option>DiabCare Labs</option>
                                    <option>CardioPharm</option>
                                    <option>AllergyFree Co</option>
                                    <option>RespiMed</option>
                                    <option>NeuroPharm</option>
                                </select>
                            </div>
                        </div>

                        <!-- Batch & Expiry -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Batch Number <span class="text-red-500">*</span></label>
                                <input type="text" id="batch-number" placeholder="e.g., AMX-2026-001" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Expiry Date <span class="text-red-500">*</span></label>
                                <input type="date" id="expiry-date" min="<?= date('Y-m-d') ?>" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                                <p class="text-xs text-slate-400 mt-1" id="expiry-feedback"></p>
                            </div>
                        </div>

                        <!-- Quantity & Unit Price -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Quantity <span class="text-red-500">*</span></label>
                                <input type="number" id="quantity" min="1" placeholder="Enter quantity" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Unit Price (MAD)</label>
                                <input type="number" step="0.01" placeholder="0.00" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400">
                            </div>
                        </div>
                    </div>

                    <!-- Validation Messages -->
                    <div id="validation-area" class="mt-4 hidden">
                        <div class="p-3 bg-red-50 border border-red-200 rounded-xl flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-red-700" id="validation-message"></span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex justify-end">
                        <button onclick="validateAndPreview()" class="px-8 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                            Preview FEFO Classification
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Stock Impact Panel -->
        <div class="space-y-6">
            <!-- FEFO Classification Preview -->
            <div class="glass-card rounded-2xl p-6 fefo-glow border-t-4 border-t-emerald-400">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <h3 class="text-sm font-semibold text-slate-800">FEFO Classification Preview</h3>
                </div>
                <div id="fefo-preview" class="text-center py-8">
                    <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-sm text-slate-400">Fill in the form to see<br>FEFO classification preview</p>
                </div>
            </div>

            <!-- Stock Impact -->
            <div class="glass-card rounded-2xl p-6 fefo-glow">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Current Inventory Impact</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Total Batches</span>
                        <span class="text-sm font-bold text-slate-700"><?= $stats['total_batches'] ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Total Units</span>
                        <span class="text-sm font-bold text-slate-700"><?= number_format($stats['total_quantity']) ?></span>
                    </div>
                    <div class="border-t border-slate-100 pt-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">After Entry</span>
                            <span class="text-sm font-bold text-emerald-600" id="after-entry">—</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Entries -->
            <div class="glass-card rounded-2xl p-6 fefo-glow">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Recent Entries</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 p-2">
                        <div class="w-2 h-2 rounded-full bg-green-400"></div>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-slate-700">Amoxicillin 500mg</p>
                            <p class="text-[10px] text-slate-400">2 hours ago</p>
                        </div>
                        <span class="text-xs text-slate-500">+240</span>
                    </div>
                    <div class="flex items-center gap-3 p-2">
                        <div class="w-2 h-2 rounded-full bg-green-400"></div>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-slate-700">Ibuprofen 400mg</p>
                            <p class="text-[10px] text-slate-400">5 hours ago</p>
                        </div>
                        <span class="text-xs text-slate-500">+500</span>
                    </div>
                    <div class="flex items-center gap-3 p-2">
                        <div class="w-2 h-2 rounded-full bg-green-400"></div>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-slate-700">Metformin 850mg</p>
                            <p class="text-[10px] text-slate-400">Yesterday</p>
                        </div>
                        <span class="text-xs text-slate-500">+800</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function validateAndPreview() {
    const name = document.getElementById('product-name').value;
    const batch = document.getElementById('batch-number').value;
    const expiry = document.getElementById('expiry-date').value;
    const quantity = document.getElementById('quantity').value;
    const validationArea = document.getElementById('validation-area');
    const validationMsg = document.getElementById('validation-message');

    // Reset
    validationArea.classList.add('hidden');

    // Validate
    if (!name || !batch || !expiry || !quantity) {
        validationArea.classList.remove('hidden');
        validationMsg.textContent = 'Please fill in all required fields.';
        return;
    }

    const expiryDate = new Date(expiry);
    const today = new Date();
    if (expiryDate <= today) {
        validationArea.classList.remove('hidden');
        validationMsg.textContent = 'Cannot add expired medications. Expiry date must be in the future.';
        return;
    }

    // Calculate FEFO classification
    const daysLeft = Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24));
    let status, statusColor, statusBg;
    if (daysLeft <= 30) { status = 'Critical'; statusColor = 'text-red-700'; statusBg = 'bg-red-100'; }
    else if (daysLeft <= 90) { status = 'Warning'; statusColor = 'text-orange-700'; statusBg = 'bg-orange-100'; }
    else { status = 'Safe'; statusColor = 'text-green-700'; statusBg = 'bg-green-100'; }

    const score = Math.min(100, Math.round(Math.max(0, 100 - (daysLeft / 3.65)) + Math.min(20, quantity / 50)));

    // Update preview
    document.getElementById('fefo-preview').innerHTML = `
        <div class="text-left space-y-3">
            <div class="p-3 ${statusBg} rounded-xl">
                <p class="text-xs font-semibold ${statusColor} uppercase">FEFO Status: ${status}</p>
            </div>
            <div class="flex justify-between">
                <span class="text-xs text-slate-500">Days until expiry</span>
                <span class="text-xs font-bold ${statusColor}">${daysLeft} days</span>
            </div>
            <div class="flex justify-between">
                <span class="text-xs text-slate-500">Priority Score</span>
                <span class="text-xs font-bold text-blue-600">${score}/100</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden mt-2">
                <div class="h-full rounded-full ${score >= 80 ? 'bg-red-400' : score >= 50 ? 'bg-orange-400' : 'bg-green-400'}" style="width: ${score}%"></div>
            </div>
            <div class="flex justify-between">
                <span class="text-xs text-slate-500">Queue Position</span>
                <span class="text-xs font-bold text-slate-700">#${daysLeft <= 30 ? '1-3' : daysLeft <= 90 ? '4-8' : '9+'}</span>
            </div>
            <button class="w-full mt-4 px-4 py-3 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                Confirm & Save Entry
            </button>
        </div>
    `;

    // Update after entry count
    document.getElementById('after-entry').textContent = (<?= $stats['total_quantity'] ?> + parseInt(quantity)).toLocaleString() + ' units';
}

// Live expiry feedback
document.getElementById('expiry-date').addEventListener('change', function() {
    const date = new Date(this.value);
    const today = new Date();
    const feedback = document.getElementById('expiry-feedback');
    if (date <= today) {
        feedback.textContent = 'Invalid: Date is in the past!';
        feedback.className = 'text-xs text-red-500 mt-1 font-medium';
    } else {
        const days = Math.floor((date - today) / (1000 * 60 * 60 * 24));
        if (days <= 30) {
            feedback.textContent = `Warning: Only ${days} days until expiry (Critical)`;
            feedback.className = 'text-xs text-red-500 mt-1 font-medium';
        } else if (days <= 90) {
            feedback.textContent = `Caution: ${days} days until expiry (Warning)`;
            feedback.className = 'text-xs text-orange-500 mt-1 font-medium';
        } else {
            feedback.textContent = `Good: ${days} days until expiry (Safe)`;
            feedback.className = 'text-xs text-green-500 mt-1 font-medium';
        }
    }
});
</script>

</body>
</html>
