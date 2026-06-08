<?php
/**
 * PharmaFEFO - Mock Data & Helper Functions
 */

date_default_timezone_set('UTC');

// Helper: Calculate days until expiry
function daysUntilExpiry($expiryDate) {
    $now = new DateTime();
    $expiry = new DateTime($expiryDate);
    $diff = $now->diff($expiry);
    return $diff->invert ? -$diff->days : $diff->days;
}

// Helper: Get status based on days until expiry
function getExpiryStatus($daysLeft) {
    if ($daysLeft < 0) return ['label' => 'Expired', 'color' => 'red', 'bg' => 'bg-red-100', 'text' => 'text-red-700', 'badge' => 'bg-red-500'];
    if ($daysLeft <= 30) return ['label' => 'Critical', 'color' => 'red', 'bg' => 'bg-red-50', 'text' => 'text-red-600', 'badge' => 'bg-red-400'];
    if ($daysLeft <= 90) return ['label' => 'Warning', 'color' => 'orange', 'bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'badge' => 'bg-orange-400'];
    return ['label' => 'Safe', 'color' => 'green', 'bg' => 'bg-green-50', 'text' => 'text-green-600', 'badge' => 'bg-green-400'];
}

// Helper: Calculate FEFO Priority Score (0-100, higher = more urgent)
function fefoScore($daysLeft, $quantity) {
    if ($daysLeft < 0) return 100;
    $urgency = max(0, 100 - ($daysLeft / 3.65));
    $volumeFactor = min(20, $quantity / 50);
    return min(100, round($urgency + $volumeFactor));
}

// Mock medication batch data
function getMedicationBatches() {
    $batches = [
        ['id' => 1, 'name' => 'Amoxicillin 500mg', 'batch' => 'AMX-2024-001', 'expiry' => '2026-06-20', 'quantity' => 240, 'supplier' => 'PharmaCorp', 'category' => 'Antibiotics', 'unit_price' => 12.50],
        ['id' => 2, 'name' => 'Ibuprofen 400mg', 'batch' => 'IBU-2024-034', 'expiry' => '2026-07-15', 'quantity' => 500, 'supplier' => 'MedSupply Inc', 'category' => 'Anti-inflammatory', 'unit_price' => 8.20],
        ['id' => 3, 'name' => 'Paracetamol 1g', 'batch' => 'PAR-2024-112', 'expiry' => '2026-08-30', 'quantity' => 1200, 'supplier' => 'GlobalMed', 'category' => 'Analgesics', 'unit_price' => 5.00],
        ['id' => 4, 'name' => 'Omeprazole 20mg', 'batch' => 'OMP-2023-089', 'expiry' => '2026-06-25', 'quantity' => 180, 'supplier' => 'PharmaCorp', 'category' => 'Gastrointestinal', 'unit_price' => 15.80],
        ['id' => 5, 'name' => 'Metformin 850mg', 'batch' => 'MET-2024-056', 'expiry' => '2026-09-10', 'quantity' => 800, 'supplier' => 'DiabCare Labs', 'category' => 'Antidiabetics', 'unit_price' => 9.40],
        ['id' => 6, 'name' => 'Losartan 50mg', 'batch' => 'LOS-2024-023', 'expiry' => '2026-06-12', 'quantity' => 320, 'supplier' => 'CardioPharm', 'category' => 'Cardiovascular', 'unit_price' => 18.90],
        ['id' => 7, 'name' => 'Cetirizine 10mg', 'batch' => 'CET-2023-145', 'expiry' => '2026-05-28', 'quantity' => 90, 'supplier' => 'AllergyFree Co', 'category' => 'Antihistamines', 'unit_price' => 6.50],
        ['id' => 8, 'name' => 'Azithromycin 250mg', 'batch' => 'AZI-2024-067', 'expiry' => '2026-12-01', 'quantity' => 150, 'supplier' => 'PharmaCorp', 'category' => 'Antibiotics', 'unit_price' => 22.00],
        ['id' => 9, 'name' => 'Atorvastatin 20mg', 'batch' => 'ATO-2024-011', 'expiry' => '2027-03-15', 'quantity' => 600, 'supplier' => 'CardioPharm', 'category' => 'Cardiovascular', 'unit_price' => 14.30],
        ['id' => 10, 'name' => 'Salbutamol Inhaler', 'batch' => 'SAL-2024-078', 'expiry' => '2026-07-08', 'quantity' => 45, 'supplier' => 'RespiMed', 'category' => 'Respiratory', 'unit_price' => 35.00],
        ['id' => 11, 'name' => 'Ciprofloxacin 500mg', 'batch' => 'CIP-2023-200', 'expiry' => '2026-06-05', 'quantity' => 60, 'supplier' => 'GlobalMed', 'category' => 'Antibiotics', 'unit_price' => 19.50],
        ['id' => 12, 'name' => 'Diclofenac 75mg', 'batch' => 'DIC-2024-044', 'expiry' => '2026-11-20', 'quantity' => 400, 'supplier' => 'MedSupply Inc', 'category' => 'Anti-inflammatory', 'unit_price' => 10.80],
        ['id' => 13, 'name' => 'Insulin Glargine', 'batch' => 'INS-2024-005', 'expiry' => '2026-06-18', 'quantity' => 25, 'supplier' => 'DiabCare Labs', 'category' => 'Antidiabetics', 'unit_price' => 85.00],
        ['id' => 14, 'name' => 'Amlodipine 5mg', 'batch' => 'AML-2024-091', 'expiry' => '2027-01-25', 'quantity' => 750, 'supplier' => 'CardioPharm', 'category' => 'Cardiovascular', 'unit_price' => 11.20],
        ['id' => 15, 'name' => 'Pantoprazole 40mg', 'batch' => 'PAN-2023-178', 'expiry' => '2026-06-09', 'quantity' => 110, 'supplier' => 'PharmaCorp', 'category' => 'Gastrointestinal', 'unit_price' => 16.40],
        ['id' => 16, 'name' => 'Doxycycline 100mg', 'batch' => 'DOX-2024-033', 'expiry' => '2026-08-14', 'quantity' => 200, 'supplier' => 'GlobalMed', 'category' => 'Antibiotics', 'unit_price' => 13.70],
        ['id' => 17, 'name' => 'Fluoxetine 20mg', 'batch' => 'FLU-2024-055', 'expiry' => '2027-05-30', 'quantity' => 300, 'supplier' => 'NeuroPharm', 'category' => 'Antidepressants', 'unit_price' => 17.60],
        ['id' => 18, 'name' => 'Clopidogrel 75mg', 'batch' => 'CLO-2024-019', 'expiry' => '2026-10-05', 'quantity' => 220, 'supplier' => 'CardioPharm', 'category' => 'Cardiovascular', 'unit_price' => 21.30],
        ['id' => 19, 'name' => 'Tramadol 50mg', 'batch' => 'TRA-2023-167', 'expiry' => '2026-05-15', 'quantity' => 40, 'supplier' => 'MedSupply Inc', 'category' => 'Analgesics', 'unit_price' => 24.00],
        ['id' => 20, 'name' => 'Metronidazole 500mg', 'batch' => 'MTZ-2024-088', 'expiry' => '2026-09-22', 'quantity' => 350, 'supplier' => 'GlobalMed', 'category' => 'Antibiotics', 'unit_price' => 7.80],
    ];

    // Add computed fields
    foreach ($batches as &$batch) {
        $batch['days_left'] = daysUntilExpiry($batch['expiry']);
        $batch['status'] = getExpiryStatus($batch['days_left']);
        $batch['fefo_score'] = fefoScore($batch['days_left'], $batch['quantity']);
    }

    return $batches;
}

// Get dashboard stats
function getDashboardStats($batches) {
    $total = count($batches);
    $totalQuantity = array_sum(array_column($batches, 'quantity'));
    $expiringSoon = count(array_filter($batches, fn($b) => $b['days_left'] > 0 && $b['days_left'] <= 90));
    $critical = count(array_filter($batches, fn($b) => $b['days_left'] > 0 && $b['days_left'] <= 30));
    $expired = count(array_filter($batches, fn($b) => $b['days_left'] < 0));

    return [
        'total_batches' => $total,
        'total_quantity' => $totalQuantity,
        'expiring_soon' => $expiringSoon,
        'critical' => $critical,
        'expired' => $expired,
    ];
}

// Get FEFO recommendation (batch to dispense next)
function getFefoRecommendation($batches, $productName = null) {
    $available = array_filter($batches, fn($b) => $b['days_left'] > 0);
    if ($productName) {
        $available = array_filter($available, fn($b) => stripos($b['name'], $productName) !== false);
    }
    usort($available, fn($a, $b) => $a['days_left'] - $b['days_left']);
    return $available ? reset($available) : null;
}

// Monthly loss data (mock)
function getMonthlyLossData() {
    return [
        ['month' => 'Jan 2026', 'loss' => 1250.00, 'items' => 15],
        ['month' => 'Feb 2026', 'loss' => 890.50, 'items' => 11],
        ['month' => 'Mar 2026', 'loss' => 2100.00, 'items' => 23],
        ['month' => 'Apr 2026', 'loss' => 750.00, 'items' => 8],
        ['month' => 'May 2026', 'loss' => 1680.00, 'items' => 19],
        ['month' => 'Jun 2026', 'loss' => 420.00, 'items' => 5],
    ];
}

// Top wasted medications
function getTopWastedMedications() {
    return [
        ['name' => 'Insulin Glargine', 'units_wasted' => 45, 'value_lost' => 3825.00],
        ['name' => 'Salbutamol Inhaler', 'units_wasted' => 32, 'value_lost' => 1120.00],
        ['name' => 'Azithromycin 250mg', 'units_wasted' => 28, 'value_lost' => 616.00],
        ['name' => 'Tramadol 50mg', 'units_wasted' => 25, 'value_lost' => 600.00],
        ['name' => 'Losartan 50mg', 'units_wasted' => 22, 'value_lost' => 415.80],
        ['name' => 'Cetirizine 10mg', 'units_wasted' => 20, 'value_lost' => 130.00],
        ['name' => 'Omeprazole 20mg', 'units_wasted' => 18, 'value_lost' => 284.40],
        ['name' => 'Pantoprazole 40mg', 'units_wasted' => 15, 'value_lost' => 246.00],
        ['name' => 'Ciprofloxacin 500mg', 'units_wasted' => 12, 'value_lost' => 234.00],
        ['name' => 'Amoxicillin 500mg', 'units_wasted' => 10, 'value_lost' => 125.00],
    ];
}
