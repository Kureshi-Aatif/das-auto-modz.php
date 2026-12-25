<?php
/**
 * Test HTML rendering of all pages in DAS AUTO MODZ
 */

declare(strict_types=1);

echo "Testing HTML page rendering across all project pages...\n\n";

function testRender(string $file, array $expectedStrings, array $queryParams = []): void {
    $_GET = $queryParams;
    $_POST = [];
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['PHP_SELF'] = '/' . $file;
    $_SERVER['REQUEST_URI'] = '/' . $file;
    $_SERVER['HTTP_HOST'] = 'localhost';

    ob_start();
    require __DIR__ . '/../' . $file;
    $html = ob_get_clean();

    echo "Testing {$file}:\n";
    $allOk = true;
    foreach ($expectedStrings as $str) {
        $found = stripos($html, $str) !== false;
        if (!$found) {
            echo "  [FAIL] Missing '{$str}'\n";
            $allOk = false;
        }
    }
    if ($allOk) {
        echo "  [PASS] All expected strings present (" . count($expectedStrings) . " checks)\n";
    }
}

// 1. Index
testRender('index.php', [
    'DAS AUTO MODZ',
    'MOD YOUR RIDE.',
    'SHOP BY MOD',
    'POPULAR BRANDS',
    'FEATURED BUILDS',
    'TRENDING MODS',
    'BUILD YOUR RIDE',
    'SHOP MODS',
    'FIND YOUR MOD',
    'images/hero/hero-car.jpg'
]);

// 2. Products
testRender('products.php', [
    'SHOP MODS',
    'WHEELS',
    'SPOILERS',
    'EXHAUST',
    'LIGHTING',
    'TURBO',
    'BODY KITS',
    'Displaying',
    'View'
]);

// 3. Product Detail (ID 3 = CarbonTech Duckbill Spoiler)
testRender('product.php', [
    'CarbonTech Duckbill Trunk Spoiler',
    'SELECT YOUR CAR',
    '[ Select Brand ▼ ]',
    '[ Select Model ▼ ]',
    'CHECK COMPATIBILITY',
    'ADD TO CART',
    'ADD TO WISHLIST',
    'Technical Specifications'
], ['id' => 3]);

// 4. Cars Platform Page
testRender('cars.php', [
    'BROWSE BY VEHICLE',
    'BMW',
    'Audi',
    'Mercedes-Benz',
    'Porsche',
    'Toyota',
    'Nissan',
    'Honda',
    'Ford',
    'Volkswagen',
    'Lamborghini'
]);

// 5. Garage Page
testRender('garage.php', [
    'MY GARAGE',
    'Park Your Car',
    'Select Car Brand'
]);

// 6. Wishlist Page
testRender('wishlist.php', [
    'MY WISHLIST',
    'SAVED MODIFICATIONS'
]);

// 7. Cart Page
testRender('cart.php', [
    'Build Modification Cart',
    'Your Build Cart is Empty'
]);

// 8. Compare Page
testRender('compare.php', [
    'Side-by-Side',
    'Parameter',
    'Price',
    'Vehicle Fitment'
]);

// 9. Mod Finder Page
testRender('mod-finder.php', [
    'Build & Mod Finder',
    'Matched Recommendations'
]);

// 10. About Page
testRender('about.php', [
    'About Project & Architecture',
    'DAS AUTO MODZ'
]);

// 11. Support Page
testRender('support.php', [
    'Technical Support & Fitment',
    'DAS AUTO MODZ'
]);

// 12. Contact Page
testRender('contact.php', [
    'Contact Engineering',
    'Send Engineering Message'
]);

echo "\nAll Page Render Tests Finished!\n";
