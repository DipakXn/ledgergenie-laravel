<?php

use Illuminate\Support\Facades\DB;

// Get the raw media record
$mediaRecord = DB::table('media')->where('id', 4)->first();
echo "=== Raw media record ===" . PHP_EOL;
echo json_encode((array)$mediaRecord, JSON_PRETTY_PRINT) . PHP_EOL;

echo PHP_EOL . "=== All media records ===" . PHP_EOL;
$allMedia = DB::table('media')->orderBy('id', 'desc')->get();
foreach ($allMedia as $m) {
    echo json_encode([
        'id' => $m->id,
        'model_id' => $m->model_id,
        'collection' => $m->collection_name,
        'file_name' => $m->file_name,
        'disk' => $m->disk,
    ]) . PHP_EOL;
}
