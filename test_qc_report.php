<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\QcCheck;
use App\Models\WorkOrder;

$workOrderId = 5;

echo "=== Work Order ID: $workOrderId ===\n";

$workOrder = WorkOrder::with(['brand', 'plant', 'category'])->find($workOrderId);
if (!$workOrder) {
    echo "Work order not found!\n";
    exit;
}

echo "Invoice: {$workOrder->invoice_number}\n";
echo "Status: {$workOrder->status}\n\n";

$qcCheck = QcCheck::with(['parameters', 'supervisor'])
    ->where('work_order_id', $workOrderId)
    ->latest()
    ->first();

if (!$qcCheck) {
    echo "No QC check found for this work order!\n";
    exit;
}

echo "=== QC Check ID: {$qcCheck->id} ===\n";
echo "Overall Status: {$qcCheck->overall_status}\n";
echo "Check Date: {$qcCheck->check_date}\n";
echo "Supervisor: " . ($qcCheck->supervisor ? $qcCheck->supervisor->name : 'NULL') . "\n\n";

echo "=== Parameters ({$qcCheck->parameters->count()}) ===\n";
foreach ($qcCheck->parameters as $param) {
    echo "- {$param->parameter_name}: {$param->actual_value} ({$param->status})";
    if ($param->image_url) echo " [IMG: {$param->image_url}]";
    echo "\n";
}
