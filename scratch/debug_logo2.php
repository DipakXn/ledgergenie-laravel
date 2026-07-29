<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\DB;

// Check all media records
$mediaRecords = DB::table('media')
    ->where('collection_name', 'logo')
    ->orderBy('created_at', 'desc')
    ->get();

echo "=== Media records for 'logo' collection ===" . PHP_EOL;
foreach ($mediaRecords as $m) {
    echo json_encode([
        'id' => $m->id,
        'model_id' => $m->model_id,
        'file_name' => $m->file_name,
        'disk' => $m->disk,
        'conversions_disk' => $m->conversions_disk,
        'path' => $m->id . '/' . $m->file_name,
    ]) . PHP_EOL;
}

echo PHP_EOL . "=== WebsiteSetting records ===" . PHP_EOL;
$settings = WebsiteSetting::whereIn('key', ['logo', 'logo_url', 'favicon', 'favicon_url'])->get();
foreach ($settings as $s) {
    echo json_encode(['id' => $s->id, 'key' => $s->key, 'value' => $s->value]) . PHP_EOL;
}

echo PHP_EOL . "=== setting() helper calls ===" . PHP_EOL;
echo 'setting(logo_url): ' . (setting('logo_url', 'NOT_SET') ?: 'EMPTY') . PHP_EOL;
echo 'setting(logo): ' . (setting('logo', 'NOT_SET') ?: 'EMPTY') . PHP_EOL;
echo 'setting(favicon_url): ' . (setting('favicon_url', 'NOT_SET') ?: 'EMPTY') . PHP_EOL;

echo PHP_EOL . "=== WebsiteSetting::get() calls ===" . PHP_EOL;
echo 'get(logo_url): ' . (WebsiteSetting::get('logo_url', 'NOT_SET') ?: 'EMPTY') . PHP_EOL;
echo 'get(logo): ' . (WebsiteSetting::get('logo', 'NOT_SET') ?: 'EMPTY') . PHP_EOL;
