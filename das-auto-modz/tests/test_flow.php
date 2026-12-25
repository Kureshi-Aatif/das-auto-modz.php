<?php
/**
 * DAS AUTO MODZ - End-to-End Verification Test Script
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

echo "============================================================\n";
echo "DAS AUTO MODZ - AUTOMATED VERIFICATION SUITE\n";
echo "============================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $name, bool $condition): void {
    global $passCount, $failCount;
    if ($condition) {
        echo "  [PASS] {$name}\n";
        $passCount++;
    } else {
        echo "  [FAIL] {$name}\n";
        $failCount++;
    }
}

// 1. Database & Table Integrity
echo "1. DATABASE CHECKS:\n";
$productCount = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
assertTest("Products table has records (count: {$productCount})", $productCount >= 24);

$catCount = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
assertTest("Categories table has records (count: {$catCount})", $catCount >= 16);

// 2. Compatible Cars Column
echo "\n2. VEHICLE COMPATIBILITY SCHEMA & DATA:\n";
$cols = $pdo->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
assertTest("Column 'compatible_cars' exists in products", in_array('compatible_cars', $cols, true));

$populatedCompat = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE compatible_cars IS NOT NULL AND compatible_cars != ''")->fetchColumn();
assertTest("All products have populated compatibility strings ({$populatedCompat}/{$productCount})", $populatedCompat === $productCount);

// 3. Image Assets Verification
echo "\n3. IMAGE ASSETS VERIFICATION:\n";
$baseDir = dirname(__DIR__);

// Check hero car image
$heroImg = $baseDir . '/images/hero/hero-car.jpg';
assertTest("Hero car image exists: images/hero/hero-car.jpg", file_exists($heroImg));

// Check car builds
$cars = ['bmw-build.jpg', 'audi-build.jpg', 'mercedes-build.jpg', 'porsche-build.jpg'];
foreach ($cars as $car) {
    $p = $baseDir . '/images/cars/' . $car;
    assertTest("Car build image exists: {$car}", file_exists($p));
}

// Check category images
$cats = ['wheels.jpg', 'spoilers.jpg', 'exhaust.jpg', 'lighting.jpg', 'body-kits.jpg', 'performance.jpg'];
foreach ($cats as $cat) {
    $p = $baseDir . '/images/categories/' . $cat;
    assertTest("Category image exists: {$cat}", file_exists($p));
}

// Check all database products image paths exist on disk
$stmt = $pdo->query("SELECT id, name, image_path FROM products");
$products = $stmt->fetchAll();
$allImgsExist = true;
foreach ($products as $pr) {
    $imgPath = $baseDir . '/' . ltrim($pr['image_path'], '/\\');
    if (!file_exists($imgPath)) {
        echo "  Missing image for #{$pr['id']} ({$pr['name']}): {$imgPath}\n";
        $allImgsExist = false;
    }
}
assertTest("Every product's image_path exists on disk", $allImgsExist);

// Check brand logos
$brands = ['bmw', 'audi', 'mercedes-benz', 'porsche', 'toyota', 'nissan', 'honda', 'ford', 'volkswagen', 'lamborghini'];
$allBrandsExist = true;
foreach ($brands as $b) {
    $bPath = $baseDir . '/images/brands/' . $b . '.svg';
    if (!file_exists($bPath)) {
        $allBrandsExist = false;
    }
}
assertTest("All 10 brand badges exist in images/brands/", $allBrandsExist);

// 4. Vehicle Compatibility Checking Logic Tests
echo "\n4. COMPATIBILITY LOGIC TESTS:\n";

// Test A: Duckbill Spoiler (#3) on BMW M4 -> Compatible
$spoilerCompat = $pdo->query("SELECT compatible_cars FROM products WHERE id = 3")->fetchColumn();
$resA = checkVehicleCompatibility($spoilerCompat, 'BMW', 'M4');
assertTest("Duckbill Spoiler (#3) on BMW M4 => TRUE", $resA === true);

// Test B: Duckbill Spoiler (#3) on Toyota Camry -> Not compatible
$resB = checkVehicleCompatibility($spoilerCompat, 'Toyota', 'Camry');
assertTest("Duckbill Spoiler (#3) on Toyota Camry => FALSE", $resB === false);

// Test C: Universal Fit Item (#2, #7, #8, #15, #18, #23, #24) on ANY vehicle => TRUE
$ledCompat = $pdo->query("SELECT compatible_cars FROM products WHERE id = 7")->fetchColumn();
$resC = checkVehicleCompatibility($ledCompat, 'Lamborghini', 'Huracan');
assertTest("HyperGlow LED (#7, Universal Fit) on Lamborghini Huracan => TRUE", $resC === true);

// Test D: Titanium Exhaust (#11) on Nissan GT-R => TRUE
$exhaustCompat = $pdo->query("SELECT compatible_cars FROM products WHERE id = 11")->fetchColumn();
$resD = checkVehicleCompatibility($exhaustCompat, 'Nissan', 'GT-R');
assertTest("Titanium Exhaust (#11) on Nissan GT-R => TRUE", $resD === true);

// Test E: Titanium Exhaust (#11) on Honda Civic => FALSE
$resE = checkVehicleCompatibility($exhaustCompat, 'Honda', 'Civic');
assertTest("Titanium Exhaust (#11) on Honda Civic => FALSE", $resE === false);

// 5. Brands & Models Matrix
echo "\n5. CAR BRANDS & MODELS MATRIX:\n";
$brandMatrix = getCarBrandsAndModels();
assertTest("10 Brands mapped in matrix", count($brandMatrix) === 10);
assertTest("BMW models include M3 and M4", in_array('M3', $brandMatrix['BMW']) && in_array('M4', $brandMatrix['BMW']));
assertTest("Audi models include RS5", in_array('RS5', $brandMatrix['Audi']));
assertTest("Mercedes models include C63", in_array('C63', $brandMatrix['Mercedes-Benz']));
assertTest("Toyota models include Supra", in_array('Supra', $brandMatrix['Toyota']));
assertTest("Nissan models include GT-R", in_array('GT-R', $brandMatrix['Nissan']));

echo "\n============================================================\n";
echo "RESULTS: {$passCount} PASSED, {$failCount} FAILED\n";
echo "============================================================\n";

if ($failCount > 0) {
    exit(1);
}
