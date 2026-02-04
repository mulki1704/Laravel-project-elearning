<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CEK DATA TUGAS ===\n\n";

$totalTugas = App\Models\Tugas::count();
echo "Total tugas: $totalTugas\n";

$tugasDenganDeadline = App\Models\Tugas::whereNotNull('due_date')->count();
echo "Tugas dengan deadline: $tugasDenganDeadline\n";

$tugasAkanDatang = App\Models\Tugas::where('due_date', '>', now())->count();
echo "Tugas akan datang: $tugasAkanDatang\n\n";

if ($tugasAkanDatang > 0) {
    echo "Contoh tugas:\n";
    $tugas = App\Models\Tugas::with('module.course')->where('due_date', '>', now())->first();
    echo "- {$tugas->title}\n";
    echo "  Modul: {$tugas->module->title}\n";
    echo "  Kelas: {$tugas->module->course->title}\n";
    echo "  Deadline: {$tugas->due_date}\n";
}
