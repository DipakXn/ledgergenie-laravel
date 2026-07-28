<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::create('/pricing/', 'GET')
);

echo "Status Code: " . $response->getStatusCode() . "\n";

if ($response->getStatusCode() === 200) {
    $content = $response->getContent();
    echo "Content Length: " . strlen($content) . " bytes\n";

    $checks = [
        'Plans that scale with your business',
        'CPA Starter Plan',
        'End Client Pricing',
        'Starter',
        'Standard',
        'Growth',
        'Enterprise',
        'Billing Terms',
        'Payment Method',
        'Credit Card Payments',
        'Billing Cycle',
        'Disputes',
        'Escalations',
        'Late Payment',
        '15',
        '150',
        '64',
        '265',
        '540',
        '75',
    ];

    echo "\n=== Content Verifications ===\n";
    $allPassed = true;
    foreach ($checks as $check) {
        $found = strpos($content, $check) !== false;
        if (!$found) $allPassed = false;
        echo ($found ? "[OK] " : "[FAIL] ") . "Contains: '$check'\n";
    }

    echo "\nResult: " . ($allPassed ? "ALL VERIFICATIONS PASSED SUCCESSFULLY!" : "SOME CHECKS FAILED") . "\n";
} else {
    echo $response->getContent();
}
