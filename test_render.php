<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$view = view('livewire.admin.manage-document-types', [
    'scores' => [], 'documentTypes' => collect(), 'scoringMode' => 'category',
    'activeTab' => 'types', 'newCategoryName' => [], 'newCategoryScore' => [],
    'editingCategoryId' => null, 'editCategoryName' => '', 'editCategoryScore' => 0,
    'globalCategories' => collect(), 'newGlobalCategoryName' => '',
    'newGlobalCategoryDescription' => '', 'editingGlobalCategoryId' => null,
    'editGlobalCategoryName' => '', 'editGlobalCategoryDescription' => '',
]);
$html = $view->render();
$lines = explode("\n", $html);
$depth = 0; $drops = 0;
foreach ($lines as $i => $line) {
    $opens = substr_count($line, '<div');
    $closes = substr_count($line, '</div>');
    $prev = $depth;
    $depth += $opens - $closes;
    if ($prev > 0 && $depth <= 0) { $drops++; echo "Drop at line " . ($i+1) . "\n"; }
}
echo "Drops to 0: $drops (should be 1)\n";
echo "Open: " . substr_count($html, '<div') . " Close: " . substr_count($html, '</div>') . "\n";
