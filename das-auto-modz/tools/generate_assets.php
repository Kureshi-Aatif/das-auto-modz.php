<?php
/**
 * DAS AUTO MODZ - Asset Generator for Products, Categories & Brands
 */

declare(strict_types=1);

$baseDir = dirname(__DIR__);

// Ensure directories exist
$dirs = [
    $baseDir . '/images/hero',
    $baseDir . '/images/cars',
    $baseDir . '/images/categories',
    $baseDir . '/images/products',
    $baseDir . '/images/brands'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

echo "Generating automotive visual assets...\n";

// Helper to create a dark automotive composite image
function createDarkAutomotiveGraphic(
    string $outputPath,
    string $title,
    string $subtitle,
    string $accentColorHex = 'e10600',
    string $badge = 'DAS AUTO MODZ',
    ?string $sourcePhoto = null,
    string $iconType = 'generic'
): void {
    $width = 800;
    $height = 600;
    $img = imagecreatetruecolor($width, $height);

    // Parse accent color
    $ar = hexdec(substr($accentColorHex, 0, 2));
    $ag = hexdec(substr($accentColorHex, 2, 2));
    $ab = hexdec(substr($accentColorHex, 4, 2));

    // Base colors
    $bgDark = imagecolorallocate($img, 12, 14, 18);
    $bgCard = imagecolorallocate($img, 19, 22, 28);
    $borderCol = imagecolorallocate($img, 36, 42, 53);
    $accentCol = imagecolorallocate($img, $ar, $ag, $ab);
    $textWhite = imagecolorallocate($img, 245, 247, 250);
    $textMuted = imagecolorallocate($img, 140, 148, 160);
    $textDim = imagecolorallocate($img, 70, 78, 92);

    imagefill($img, 0, 0, $bgDark);

    // If a source photo exists, blend it as background with a dark vignette
    if ($sourcePhoto && file_exists($sourcePhoto)) {
        $src = imagecreatefromjpeg($sourcePhoto);
        if ($src) {
            $sw = imagesx($src);
            $sh = imagesy($src);
            // Copy center crop
            imagecopyresampled($img, $src, 0, 0, 0, 0, $width, $height, $sw, $sh);
            imagedestroy($src);

            // Apply dark gradient overlay
            for ($y = 0; $y < $height; $y++) {
                $alpha = (int)(60 + ($y / $height) * 55); // semi-transparent
                $overlayCol = imagecolorallocatealpha($img, 10, 11, 14, min(120, $alpha));
                imageline($img, 0, $y, $width, $y, $overlayCol);
            }
        }
    } else {
        // Create dark motorsport carbon weave background
        for ($y = 0; $y < $height; $y += 6) {
            $lineCol = imagecolorallocate($img, 15, 17, 22);
            imageline($img, 0, $y, $width, $y, $lineCol);
        }
        for ($x = 0; $x < $width; $x += 6) {
            $lineCol = imagecolorallocate($img, 16, 18, 23);
            imageline($img, $x, 0, $x, $height, $lineCol);
        }

        // Draw central technical chassis grid & circle
        $gridCol = imagecolorallocate($img, 24, 28, 36);
        imageellipse($img, (int)($width / 2), (int)($height / 2), 400, 400, $gridCol);
        imageellipse($img, (int)($width / 2), (int)($height / 2), 260, 260, $gridCol);
        imageline($img, 0, (int)($height / 2), $width, (int)($height / 2), $gridCol);
        imageline($img, (int)($width / 2), 0, (int)($width / 2), $height, $gridCol);
    }

    // Outer subtle border
    imagerectangle($img, 15, 15, $width - 16, $height - 16, $borderCol);
    imagerectangle($img, 16, 16, $width - 17, $height - 17, imagecolorallocate($img, 20, 23, 30));

    // Corner racing brackets (top-left, top-right, bottom-left, bottom-right)
    $bracketLen = 30;
    // Top-left
    imageline($img, 15, 15, 15 + $bracketLen, 15, $accentCol);
    imageline($img, 15, 16, 15 + $bracketLen, 16, $accentCol);
    imageline($img, 15, 15, 15, 15 + $bracketLen, $accentCol);
    imageline($img, 16, 15, 16, 15 + $bracketLen, $accentCol);
    // Bottom-right
    imageline($img, $width - 16 - $bracketLen, $height - 16, $width - 16, $height - 16, $accentCol);
    imageline($img, $width - 16 - $bracketLen, $height - 17, $width - 16, $height - 17, $accentCol);
    imageline($img, $width - 16, $height - 16 - $bracketLen, $width - 16, $height - 16, $accentCol);
    imageline($img, $width - 17, $height - 16 - $bracketLen, $width - 17, $height - 16, $accentCol);

    // Top Header Badge
    imagefilledrectangle($img, 35, 30, 220, 56, imagecolorallocatealpha($img, 10, 10, 12, 30));
    imagerectangle($img, 35, 30, 220, 56, $borderCol);
    imagestring($img, 3, 48, 36, strtoupper($badge), $accentCol);

    // Top Right Spec code
    $sku = "DAM-MOD-" . abs(crc32($title) % 9000 + 1000);
    imagestring($img, 3, $width - 175, 36, $sku, $textMuted);

    // Center Graphic Icon / Component Visualization
    $cx = (int)($width / 2);
    $cy = (int)($height / 2) - 15;

    switch ($iconType) {
        case 'turbo':
            // Glowing turbocharger spiral & compressor blades
            imagearc($img, $cx, $cy, 180, 180, 0, 300, $accentCol);
            imagearc($img, $cx, $cy, 140, 140, 30, 330, $textWhite);
            imageellipse($img, $cx, $cy, 70, 70, $accentCol);
            for ($a = 0; $a < 360; $a += 45) {
                $rad = deg2rad($a);
                imageline($img, (int)($cx + cos($rad) * 35), (int)($cy + sin($rad) * 35), (int)($cx + cos($rad) * 65), (int)($cy + sin($rad) * 65), $textWhite);
            }
            break;

        case 'exhaust':
            // Dual titanium exhaust tips with burnt flame effect
            imagefilledellipse($img, $cx - 65, $cy, 95, 95, imagecolorallocate($img, 25, 30, 42));
            imagefilledellipse($img, $cx + 65, $cy, 95, 95, imagecolorallocate($img, 25, 30, 42));
            imageellipse($img, $cx - 65, $cy, 95, 95, imagecolorallocate($img, 45, 125, 240)); // burnt blue tip
            imageellipse($img, $cx - 65, $cy, 85, 85, $accentCol);
            imageellipse($img, $cx + 65, $cy, 95, 95, imagecolorallocate($img, 45, 125, 240));
            imageellipse($img, $cx + 65, $cy, 85, 85, $accentCol);
            imagefilledellipse($img, $cx - 65, $cy, 55, 55, imagecolorallocate($img, 10, 10, 14));
            imagefilledellipse($img, $cx + 65, $cy, 55, 55, imagecolorallocate($img, 10, 10, 14));
            break;

        case 'spoiler':
        case 'wing':
            // Aerodynamic carbon fiber wing profile
            imagefilledpolygon($img, [
                $cx - 180, $cy - 20,
                $cx + 180, $cy - 30,
                $cx + 175, $cy - 5,
                $cx - 175, $cy + 5
            ], imagecolorallocate($img, 30, 32, 38));
            imageline($img, $cx - 180, $cy - 20, $cx + 180, $cy - 30, $accentCol);
            // Wing stands
            imageline($img, $cx - 90, $cy, $cx - 100, $cy + 75, $textWhite);
            imageline($img, $cx + 90, $cy, $cx + 100, $cy + 75, $textWhite);
            // Endplates
            imagefilledrectangle($img, $cx - 185, $cy - 45, $cx - 175, $cy + 25, $accentCol);
            imagefilledrectangle($img, $cx + 175, $cy - 55, $cx + 185, $cy + 15, $accentCol);
            break;

        case 'brakes':
            // Cross-drilled brake rotor & red monoblock caliper
            imagefilledellipse($img, $cx, $cy, 220, 220, imagecolorallocate($img, 40, 44, 52));
            imageellipse($img, $cx, $cy, 220, 220, $borderCol);
            imagefilledellipse($img, $cx, $cy, 80, 80, imagecolorallocate($img, 20, 22, 28));
            // Red caliper on right
            imagefilledrectangle($img, $cx + 60, $cy - 85, $cx + 115, $cy + 85, $accentCol);
            imagestring($img, 3, $cx + 72, $cy - 7, 'BREMBO', $textWhite);
            break;

        case 'suspension':
            // Coilover damper and spring
            imagefilledrectangle($img, $cx - 18, $cy - 110, $cx + 18, $cy + 110, imagecolorallocate($img, 35, 40, 50));
            // Spring coils
            for ($sy = $cy - 80; $sy < $cy + 60; $sy += 25) {
                imagefilledrectangle($img, $cx - 36, $sy, $cx + 36, $sy + 10, $accentCol);
            }
            // Top mount
            imagefilledrectangle($img, $cx - 50, $cy - 115, $cx + 50, $cy - 95, imagecolorallocate($img, 200, 205, 215));
            break;

        case 'lighting':
        case 'headlight':
            // Projector laser headlight lens
            imagefilledellipse($img, $cx - 60, $cy, 90, 90, imagecolorallocate($img, 30, 36, 48));
            imagefilledellipse($img, $cx - 60, $cy, 45, 45, imagecolorallocate($img, 180, 225, 255));
            imagefilledellipse($img, $cx + 60, $cy, 90, 90, imagecolorallocate($img, 30, 36, 48));
            imagefilledellipse($img, $cx + 60, $cy, 45, 45, imagecolorallocate($img, 180, 225, 255));
            // DRL strip
            imageline($img, $cx - 140, $cy - 50, $cx + 140, $cy - 50, $accentCol);
            imageline($img, $cx - 140, $cy - 49, $cx + 140, $cy - 49, $accentCol);
            break;

        default:
            // High-tech automotive badge
            imageellipse($img, $cx, $cy, 180, 180, $accentCol);
            imageellipse($img, $cx, $cy, 160, 160, $borderCol);
            imagestring($img, 5, $cx - 55, $cy - 8, 'DAS AUTO MODZ', $textWhite);
            break;
    }

    // Lower Title Plate Card
    $cardY = $height - 120;
    imagefilledrectangle($img, 35, $cardY, $width - 36, $height - 35, imagecolorallocatealpha($img, 14, 16, 21, 20));
    imagerectangle($img, 35, $cardY, $width - 36, $height - 35, $borderCol);
    imageline($img, 35, $cardY, 110, $cardY, $accentCol);
    imageline($img, 35, $cardY + 1, 110, $cardY + 1, $accentCol);

    // Title & Subtitle
    imagestring($img, 5, 55, $cardY + 16, strtoupper(substr($title, 0, 48)), $textWhite);
    imagestring($img, 3, 55, $cardY + 45, substr($subtitle, 0, 65), $textMuted);

    // Save as JPEG
    imagejpeg($img, $outputPath, 92);
    imagedestroy($img);
}

// 1. Categories
$categories = [
    'spoilers.jpg' => ['title' => 'AERODYNAMIC SPOILERS', 'sub' => 'Duckbills & Rear Trunk Downforce Lips', 'icon' => 'spoiler', 'src' => $baseDir . '/images/cars/bmw-build.jpg'],
    'wings.jpg' => ['title' => 'COMPETITION GT WINGS', 'sub' => 'Autoclave Pre-Preg Carbon Fiber Aerodynamics', 'icon' => 'wing', 'src' => $baseDir . '/images/cars/mercedes-build.jpg'],
    'exhaust.jpg' => ['title' => 'VALVED EXHAUST SYSTEMS', 'sub' => 'Titanium & Stainless Steel Valvetronic Catbacks', 'icon' => 'exhaust', 'src' => null],
    'lighting.jpg' => ['title' => 'LIGHTING & ILLUMINATION', 'sub' => 'Laser Projectors, OLED & RGB Underbody Kits', 'icon' => 'lighting', 'src' => null],
    'body-kits.jpg' => ['title' => 'WIDEBODY AERO KITS', 'sub' => 'Aggressive Widebody Conversions & Diffusers', 'icon' => 'spoiler', 'src' => $baseDir . '/images/cars/audi-build.jpg'],
    'performance.jpg' => ['title' => 'PERFORMANCE TUNING', 'sub' => 'Cold Air Intakes, ECU Modules & Downpipes', 'icon' => 'turbo', 'src' => null],
    'turbo.jpg' => ['title' => 'TURBOCHARGERS & BOOST', 'sub' => 'Billet Ceramic Ball-Bearing Turbo Kits', 'icon' => 'turbo', 'src' => null],
    'suspension.jpg' => ['title' => 'RACE SUSPENSION & COILOVERS', 'sub' => '32-Way Adjustable Monotube Track Damper Kits', 'icon' => 'suspension', 'src' => null],
    'brakes.jpg' => ['title' => 'BIG BRAKE KITS', 'sub' => '6-Piston Calipers & 380mm Two-Piece Rotors', 'icon' => 'brakes', 'src' => null],
    'car-wraps.jpg' => ['title' => 'CAST VINYL CAR WRAPS', 'sub' => 'Satin Metallic, Matte & Forged Carbon Films', 'icon' => 'generic', 'src' => null],
    'interior.jpg' => ['title' => 'INTERIOR MOTORSPORT', 'sub' => 'Carbon-Kevlar Seats & LED Display Wheels', 'icon' => 'generic', 'src' => null],
    'tyres.jpg' => ['title' => 'PERFORMANCE TYRES', 'sub' => 'Track Day Semi-Slicks & R-Compound Tyres', 'icon' => 'generic', 'src' => null],
    'headlights.jpg' => ['title' => 'BI-LED PROJECTOR LIGHTS', 'sub' => 'Demon Eye Startup & Sequential DRL Lighting', 'icon' => 'headlight', 'src' => null],
    'tail-lights.jpg' => ['title' => 'OLED SEQUENTIAL TAIL LIGHTS', 'sub' => 'Smoked Lenses with Cascading Turn Indicators', 'icon' => 'lighting', 'src' => null],
    'exterior-accessories.jpg' => ['title' => 'EXTERIOR ACCESSORIES', 'sub' => 'Vented Carbon Hoods, Diffusers & Tie Rods', 'icon' => 'spoiler', 'src' => null]
];

foreach ($categories as $file => $cfg) {
    $target = $baseDir . '/images/categories/' . $file;
    if (!file_exists($target)) {
        createDarkAutomotiveGraphic($target, $cfg['title'], $cfg['sub'], 'e10600', 'CATEGORY', $cfg['src'], $cfg['icon']);
        echo "Created category image: {$file}\n";
    }
}

// 2. Products
$products = [
    'tyre-01.jpg' => ['title' => 'Advan SuperGrip R-Compound Tyres', 'sub' => '255/35R19 Track Day Semi-Slick Tyres (Pair)', 'icon' => 'generic', 'src' => null],
    'spoiler-01.jpg' => ['title' => 'CarbonTech Duckbill Trunk Spoiler', 'sub' => '3K Pre-Preg Autoclave Carbon Fiber Aerodynamic Lip', 'icon' => 'spoiler', 'src' => $baseDir . '/images/cars/bmw-build.jpg'],
    'wing-01.jpg' => ['title' => 'AeroForce GT-3 Swan-Neck Wing', 'sub' => '1600mm Carbon Fiber Competition Track Wing', 'icon' => 'wing', 'src' => $baseDir . '/images/cars/mercedes-build.jpg'],
    'headlight-01.jpg' => ['title' => 'Phantom Bi-LED Projector Headlights', 'sub' => 'Sequential DRL Animation & Laser High Output Pods', 'icon' => 'headlight', 'src' => null],
    'tail-light-01.jpg' => ['title' => 'Vortex Smoke OLED Tail Lights', 'sub' => 'Dragon-Scale 3D OLED with Cascading Sweep Indicators', 'icon' => 'lighting', 'src' => null],
    'led-01.jpg' => ['title' => 'HyperGlow PRO Underbody RGBW Kit', 'sub' => 'IP68 Waterproof Smartphone App Controlled LED Kit', 'icon' => 'lighting', 'src' => null],
    'wrap-01.jpg' => ['title' => 'KPMF Satin Midnight Purple Wrap', 'sub' => '5ft x 65ft Dual-Cast Air Release Vinyl Wrap', 'icon' => 'generic', 'src' => null],
    'turbo-01.jpg' => ['title' => 'Vortex GT3582R Stage 3 Turbo', 'sub' => 'Ceramic Ball-Bearing 750HP Billet Compressor Kit', 'icon' => 'turbo', 'src' => null],
    'intake-01.jpg' => ['title' => 'CarbonAir Stage 2 Induction System', 'sub' => 'Dry Carbon Cold Air Intake with Aluminum Heat Shield', 'icon' => 'turbo', 'src' => null],
    'exhaust-01.jpg' => ['title' => 'TitanFlow Valvetronic Titanium Catback', 'sub' => 'Grade-5 Full Titanium Exhaust with Wireless Dual Valves', 'icon' => 'exhaust', 'src' => null],
    'coilovers-01.jpg' => ['title' => 'TrackPro 32-Way Monotube Coilovers', 'sub' => 'Independent Height & Damping with Camber Plates', 'icon' => 'suspension', 'src' => null],
    'bbk-01.jpg' => ['title' => 'Brembo TrackMaster 6-Piston BBK', 'sub' => '380mm Floating Two-Piece Rotors & Red Calipers', 'icon' => 'brakes', 'src' => null],
    'bodykit-01.jpg' => ['title' => 'ApexWide 8-Piece Widebody Aero Kit', 'sub' => 'FRP Carbon-Reinforced Overfenders & Diffusers', 'icon' => 'spoiler', 'src' => $baseDir . '/images/cars/audi-build.jpg'],
    'seat-01.jpg' => ['title' => 'Apex Carbon-Kevlar Sport Seat', 'sub' => 'Perforated Alcantara Reclinable Bucket Seat', 'icon' => 'generic', 'src' => null],
    'hood-01.jpg' => ['title' => 'Vented Carbon Fiber Aero Hood', 'sub' => 'Double-Sided 3K Carbon with Heat Extraction Louvers', 'icon' => 'spoiler', 'src' => null],
    'wheel-02.jpg' => ['title' => 'Volk FlowForged TE37-Style 18x8.5', 'sub' => 'Matte Bronze Motorsport 6-Spoke Concave Wheels', 'icon' => 'generic', 'src' => $baseDir . '/images/categories/wheels.jpg'],
    'tyre-02.jpg' => ['title' => 'Michelin Pilot Sport 4S 235/40R18', 'sub' => 'Maximum Performance Summer Tyres (Set of 4)', 'icon' => 'generic', 'src' => null],
    'tuner-01.jpg' => ['title' => 'RaceMap OBD2 Flash Tuner Programmer', 'sub' => 'Multi-Map Touchscreen ECU Flash with Live Telemetry', 'icon' => 'turbo', 'src' => null],
    'exhaust-02.jpg' => ['title' => 'TurboBack 3.5-inch Stainless Downpipe', 'sub' => 'T304 Stainless with 200-Cell Metallic Sport Cat', 'icon' => 'exhaust', 'src' => null],
    'swaybar-01.jpg' => ['title' => 'ProBillet Heavy-Duty Sway Bar Kit', 'sub' => '3-Way Adjustable Chromoly Bars & Billet Endlinks', 'icon' => 'suspension', 'src' => null],
    'steering-01.jpg' => ['title' => 'Formula Carbon LED Display Wheel', 'sub' => 'Forged Carbon Flat-Bottom with OLED Shift Lights', 'icon' => 'generic', 'src' => null],
    'fogpod-01.jpg' => ['title' => 'RallySpec 3-inch Dual-LED Fog Pods', 'sub' => '40W Cree Amber & White Spot / Fog Beam Pair', 'icon' => 'lighting', 'src' => null],
    'spoiler-02.jpg' => ['title' => 'AeroBlade 3-Piece Track Front Splitter', 'sub' => 'Composite Thermoplastic Splitter & Stainless Tie Rods', 'icon' => 'spoiler', 'src' => null]
];

foreach ($products as $file => $cfg) {
    $target = $baseDir . '/images/products/' . $file;
    if (!file_exists($target)) {
        createDarkAutomotiveGraphic($target, $cfg['title'], $cfg['sub'], 'e10600', 'PART SPEC', $cfg['src'], $cfg['icon']);
        echo "Created product image: {$file}\n";
    }
}

echo "All images successfully generated!\n";
