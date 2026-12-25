<?php
/**
 * DAS AUTO MODZ - Compatibility & Image Path Migration
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

echo "Checking 'compatible_cars' column in products table...\n";

// Check if compatible_cars column exists
$columns = $pdo->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);

if (!in_array('compatible_cars', $columns, true)) {
    echo "Adding 'compatible_cars' TEXT column to products table...\n";
    $pdo->exec("ALTER TABLE products ADD COLUMN compatible_cars TEXT NULL AFTER image_path");
    echo "Column added successfully.\n";
} else {
    echo "'compatible_cars' column already exists.\n";
}

// Update products with realistic compatible cars and structured image paths
$productUpdates = [
    1 => [
        'compatible_cars' => 'BMW M3, BMW M4, Audi A4, Audi A5, Audi RS5, Nissan 370Z, Toyota Supra',
        'image_path' => 'images/products/wheel-01.jpg'
    ],
    2 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/tyre-01.jpg'
    ],
    3 => [
        'compatible_cars' => 'BMW M3, BMW M4, BMW 3 Series, Audi A4, Audi RS5, Mercedes C63',
        'image_path' => 'images/products/spoiler-01.jpg'
    ],
    4 => [
        'compatible_cars' => 'Porsche 911, Toyota Supra, Nissan GT-R, BMW M4, Ford Mustang',
        'image_path' => 'images/products/wing-01.jpg'
    ],
    5 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, Audi A4, Mercedes C-Class',
        'image_path' => 'images/products/headlight-01.jpg'
    ],
    6 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, BMW M4, Audi A5, Audi RS5',
        'image_path' => 'images/products/tail-light-01.jpg'
    ],
    7 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/led-01.jpg'
    ],
    8 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/wrap-01.jpg'
    ],
    9 => [
        'compatible_cars' => 'BMW M3, Audi RS5, Nissan 370Z, Toyota Supra, Ford Mustang, Volkswagen Golf R',
        'image_path' => 'images/products/turbo-01.jpg'
    ],
    10 => [
        'compatible_cars' => 'BMW M3, BMW M4, Audi RS5, Volkswagen Golf GTI, Volkswagen Golf R',
        'image_path' => 'images/products/intake-01.jpg'
    ],
    11 => [
        'compatible_cars' => 'Nissan GT-R, BMW M4, Audi RS5, Mercedes C63, Porsche 911',
        'image_path' => 'images/products/exhaust-01.jpg'
    ],
    12 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, BMW M4, Audi A4, Audi RS5, Volkswagen Golf GTI, Volkswagen Golf R',
        'image_path' => 'images/products/coilovers-01.jpg'
    ],
    13 => [
        'compatible_cars' => 'BMW M3, BMW M4, Audi RS5, Mercedes C63, Porsche 911, Nissan GT-R',
        'image_path' => 'images/products/bbk-01.jpg'
    ],
    14 => [
        'compatible_cars' => 'Toyota Supra, Nissan GT-R, BMW M4, Ford Mustang, Audi RS5',
        'image_path' => 'images/products/bodykit-01.jpg'
    ],
    15 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/seat-01.jpg'
    ],
    16 => [
        'compatible_cars' => 'BMW M3, BMW M4, Toyota Supra, Ford Mustang',
        'image_path' => 'images/products/hood-01.jpg'
    ],
    17 => [
        'compatible_cars' => 'Toyota Supra, Toyota GR86, Honda Civic, Nissan 370Z, Volkswagen Golf GTI',
        'image_path' => 'images/products/wheel-02.jpg'
    ],
    18 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/tyre-02.jpg'
    ],
    19 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, BMW M4, Audi A4, Audi RS5, Volkswagen Golf GTI, Volkswagen Golf R, Ford Focus',
        'image_path' => 'images/products/tuner-01.jpg'
    ],
    20 => [
        'compatible_cars' => 'BMW M3, BMW M4, Audi RS5, Volkswagen Golf GTI, Volkswagen Golf R',
        'image_path' => 'images/products/exhaust-02.jpg'
    ],
    21 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, Audi A4, Volkswagen Golf GTI, Ford Focus',
        'image_path' => 'images/products/swaybar-01.jpg'
    ],
    22 => [
        'compatible_cars' => 'BMW 3 Series, BMW M3, BMW M4, Audi A4, Audi RS5, Mercedes C-Class, Mercedes C63',
        'image_path' => 'images/products/steering-01.jpg'
    ],
    23 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/fogpod-01.jpg'
    ],
    24 => [
        'compatible_cars' => 'Universal Fit',
        'image_path' => 'images/products/spoiler-02.jpg'
    ]
];

$stmt = $pdo->prepare("UPDATE products SET compatible_cars = :compat, image_path = :img WHERE id = :id");

foreach ($productUpdates as $id => $data) {
    $stmt->execute([
        ':compat' => $data['compatible_cars'],
        ':img' => $data['image_path'],
        ':id' => $id
    ]);
}

echo "Successfully updated " . count($productUpdates) . " products with compatibility data and image paths.\n";

// Update category image paths
$categoryUpdates = [
    1 => 'images/categories/wheels.jpg',
    2 => 'images/categories/tyres.jpg',
    3 => 'images/categories/spoilers.jpg',
    4 => 'images/categories/wings.jpg',
    5 => 'images/categories/headlights.jpg',
    6 => 'images/categories/tail-lights.jpg',
    7 => 'images/categories/lighting.jpg',
    8 => 'images/categories/car-wraps.jpg',
    9 => 'images/categories/turbo.jpg',
    10 => 'images/categories/performance.jpg',
    11 => 'images/categories/exhaust.jpg',
    12 => 'images/categories/suspension.jpg',
    13 => 'images/categories/brakes.jpg',
    14 => 'images/categories/body-kits.jpg',
    15 => 'images/categories/interior.jpg',
    16 => 'images/categories/exterior-accessories.jpg'
];

$catStmt = $pdo->prepare("UPDATE categories SET image = :img WHERE id = :id");
foreach ($categoryUpdates as $id => $img) {
    $catStmt->execute([':img' => $img, ':id' => $id]);
}

echo "Successfully updated " . count($categoryUpdates) . " category image paths.\n";
