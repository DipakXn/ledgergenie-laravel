<?php

$fonts = [
    '400' => 'inter-v18-latin-400.woff2',
    '500' => 'inter-v18-latin-500.woff2',
    '600' => 'inter-v18-latin-600.woff2',
    '700' => 'inter-v18-latin-700.woff2',
    '800' => 'inter-v18-latin-800.woff2',
    '900' => 'inter-v18-latin-900.woff2',
];

$dir = __DIR__ . '/../public/fonts/inter';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

foreach ($fonts as $weight => $filename) {
    $url = "https://cdn.jsdelivr.net/fontsource/fonts/inter@latest/latin-{$weight}-normal.woff2";
    $dest = "{$dir}/{$filename}";
    echo "Downloading {$url} -> {$dest}\n";
    $content = @file_get_contents($url);
    if ($content !== false && strlen($content) > 1000) {
        file_put_contents($dest, $content);
        echo "Saved " . strlen($content) . " bytes to {$filename}\n";
    } else {
        echo "Failed downloading {$url}\n";
    }
}

// Convert images in storage/app/public/ settings and date dirs to WebP and AVIF
$searchDirs = [
    __DIR__ . '/../storage/app/public/settings/logo',
    __DIR__ . '/../storage/app/public/24-07-2026',
    __DIR__ . '/../storage/app/public/23-07-2026',
    __DIR__ . '/../storage/app/public/1',
    __DIR__ . '/../storage/app/public/2',
];

foreach ($searchDirs as $sDir) {
    if (!is_dir($sDir)) continue;
    $files = glob("{$sDir}/*.png");
    foreach ($files as $pngFile) {
        echo "Converting {$pngFile}...\n";
        $im = @imagecreatefrompng($pngFile);
        if ($im) {
            imagealphablending($im, true);
            imagesavealpha($im, true);

            $webpPath = preg_replace('/\.png$/i', '.webp', $pngFile);
            $avifPath = preg_replace('/\.png$/i', '.avif', $pngFile);

            if (function_exists('imagewebp')) {
                imagewebp($im, $webpPath, 90);
                echo "Created WebP: {$webpPath}\n";
            }
            if (function_exists('imageavif')) {
                imageavif($im, $avifPath, 80);
                echo "Created AVIF: {$avifPath}\n";
            }
            imagedestroy($im);
        }
    }
}
