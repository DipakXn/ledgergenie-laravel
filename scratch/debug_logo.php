<?php

use App\Models\WebsiteSetting;

$r = WebsiteSetting::where('key', 'logo')->first();
if ($r) {
    $m = $r->getFirstMedia('logo');
    if ($m) {
        echo 'File: ' . $m->file_name . PHP_EOL;
        echo 'URL: ' . $r->getFirstMediaUrl('logo') . PHP_EOL;
        echo 'Disk: ' . $m->disk . PHP_EOL;
        echo 'Path: ' . $m->getPath() . PHP_EOL;
        echo 'File exists: ' . (file_exists($m->getPath()) ? 'yes' : 'no') . PHP_EOL;
        echo 'Custom: ' . json_encode($m->custom_properties) . PHP_EOL;
    } else {
        echo 'No media attached to logo record';
    }
} else {
    echo 'No logo WebsiteSetting record found';
}

echo PHP_EOL . '--- Media table for logo record ---' . PHP_EOL;
if ($r) {
    $allMedia = $r->getMedia('logo');
    echo 'Count: ' . count($allMedia) . PHP_EOL;
    foreach ($allMedia as $item) {
        echo json_encode([
            'id' => $item->id,
            'model_id' => $item->model_id,
            'collection_name' => $item->collection_name,
            'name' => $item->name,
            'file_name' => $item->file_name,
            'disk' => $item->disk,
            'size' => $item->size,
            'url' => $item->getUrl(),
        ]) . PHP_EOL;
    }
}

echo PHP_EOL . '--- setting() helper result ---' . PHP_EOL;
echo 'logo_url: ' . (setting('logo_url', 'EMPTY') ?: 'EMPTY_STRING') . PHP_EOL;
echo 'logo: ' . (setting('logo', 'EMPTY') ?: 'EMPTY_STRING') . PHP_EOL;
