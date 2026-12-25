<?php
/**
 * Run each page in an isolated PHP process to test end-to-end rendering
 */

declare(strict_types=1);

$phpBinary = 'C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe';
$pages = [
    'index.php',
    'products.php',
    'product.php',
    'cars.php',
    'garage.php',
    'wishlist.php',
    'cart.php',
    'compare.php',
    'mod-finder.php',
    'about.php',
    'support.php',
    'contact.php',
    'login.php',
    'register.php'
];

echo "============================================================\n";
echo "ISOLATED PROCESS PAGE RENDER TESTS\n";
echo "============================================================\n";

$pass = 0;
$fail = 0;

foreach ($pages as $page) {
    $cmd = "\"{$phpBinary}\" -d display_errors=1 -r \"ob_start(); require '{$page}'; \$h = ob_get_clean(); echo strlen(\$h);\"";
    $output = shell_exec($cmd);
    $len = (int)trim($output ?? '');

    if ($len > 500) {
        echo "  [PASS] {$page} rendered successfully ({$len} bytes HTML)\n";
        $pass++;
    } else {
        echo "  [FAIL] {$page} failed to render or returned empty. Output: {$output}\n";
        $fail++;
    }
}

echo "============================================================\n";
echo "PAGES RESULT: {$pass} PASSED, {$fail} FAILED\n";
echo "============================================================\n";

if ($fail > 0) {
    exit(1);
}
