<?php
declare(strict_types=1);

$baseDir = dirname(__DIR__);

function createCarBuildGraphic(
    string $outputPath,
    string $brandName,
    string $modelName,
    string $specBadge,
    string $accentHex,
    string $hpStat,
    string $modsSummary
): void {
    $w = 1200;
    $h = 800;
    $img = imagecreatetruecolor($w, $h);

    $ar = hexdec(substr($accentHex, 0, 2));
    $ag = hexdec(substr($accentHex, 2, 2));
    $ab = hexdec(substr($accentHex, 4, 2));

    $bgDark = imagecolorallocate($img, 10, 12, 16);
    $borderCol = imagecolorallocate($img, 36, 42, 54);
    $accentCol = imagecolorallocate($img, $ar, $ag, $ab);
    $white = imagecolorallocate($img, 245, 247, 250);
    $muted = imagecolorallocate($img, 150, 160, 175);
    $dim = imagecolorallocate($img, 60, 70, 85);

    imagefill($img, 0, 0, $bgDark);

    // Carbon weave grid texture
    for ($y = 0; $y < $h; $y += 8) {
        $c = imagecolorallocate($img, 13, 16, 21);
        imageline($img, 0, $y, $w, $y, $c);
    }
    for ($x = 0; $x < $w; $x += 8) {
        $c = imagecolorallocate($img, 14, 17, 23);
        imageline($img, $x, 0, $x, $h, $c);
    }

    // Dynamic motorsport speed slashes
    for ($i = 0; $i < 6; $i++) {
        $sx = 250 + ($i * 90);
        $slashCol = imagecolorallocatealpha($img, $ar, $ag, $ab, 115 - ($i * 12));
        imagefilledpolygon($img, [
            $sx, 0,
            $sx + 35, 0,
            $sx - 200, $h,
            $sx - 235, $h
        ], $slashCol);
    }

    // Technical chassis curves & aero silhouette
    $wireCol = imagecolorallocatealpha($img, 180, 200, 230, 95);
    $cx = (int)($w / 2);
    $cy = (int)($h / 2) - 40;

    // Car silhouette contour
    imagearc($img, $cx, $cy + 40, 780, 260, 180, 360, $wireCol);
    // Roofline arch
    imagearc($img, $cx + 20, $cy - 20, 380, 170, 195, 345, $accentCol);
    // Wheel arches
    imagearc($img, $cx - 240, $cy + 110, 170, 170, 180, 360, $accentCol);
    imagearc($img, $cx + 240, $cy + 110, 170, 170, 180, 360, $accentCol);
    // Ground diffuser line
    imageline($img, $cx - 360, $cy + 110, $cx + 360, $cy + 110, $accentCol);
    imageline($img, $cx - 360, $cy + 111, $cx + 360, $cy + 111, $accentCol);

    // Front splitter & rear wing indicators
    imageline($img, $cx - 380, $cy + 110, $cx - 320, $cy + 75, $white);
    imageline($img, $cx + 320, $cy + 10, $cx + 380, $cy + 10, $accentCol);
    imageline($img, $cx + 340, $cy + 40, $cx + 360, $cy + 10, $white);

    // Wheels wireframe
    imageellipse($img, $cx - 240, $cy + 110, 120, 120, $dim);
    imageellipse($img, $cx + 240, $cy + 110, 120, 120, $dim);
    imageellipse($img, $cx - 240, $cy + 110, 60, 60, $accentCol);
    imageellipse($img, $cx + 240, $cy + 110, 60, 60, $accentCol);

    // Surrounding tech frame
    imagerectangle($img, 24, 24, $w - 25, $h - 25, $borderCol);
    imagerectangle($img, 25, 25, $w - 26, $h - 26, imagecolorallocate($img, 18, 22, 29));

    // Corner racing brackets
    $bLen = 45;
    imageline($img, 24, 24, 24 + $bLen, 24, $accentCol);
    imageline($img, 24, 25, 24 + $bLen, 25, $accentCol);
    imageline($img, 24, 24, 24, 24 + $bLen, $accentCol);
    imageline($img, 25, 24, 25, 24 + $bLen, $accentCol);

    imageline($img, $w - 25 - $bLen, $h - 25, $w - 25, $h - 25, $accentCol);
    imageline($img, $w - 25 - $bLen, $h - 26, $w - 25, $h - 26, $accentCol);
    imageline($img, $w - 25, $h - 25 - $bLen, $w - 25, $h - 25, $accentCol);
    imageline($img, $w - 26, $h - 25 - $bLen, $w - 26, $h - 25, $accentCol);

    // Top Header
    imagefilledrectangle($img, 50, 42, 340, 78, imagecolorallocatealpha($img, 15, 18, 24, 30));
    imagerectangle($img, 50, 42, 340, 78, $borderCol);
    imageline($img, 50, 42, 120, 42, $accentCol);
    imagestring($img, 4, 68, 52, "DAS AUTO MODZ // SHOWCASE", $white);

    // Top Right Spec
    imagestring($img, 4, $w - 250, 52, "SPEC: " . strtoupper($specBadge), $accentCol);

    // Bottom Info Plaque
    $cardY = $h - 160;
    imagefilledrectangle($img, 50, $cardY, $w - 51, $h - 48, imagecolorallocatealpha($img, 13, 16, 22, 20));
    imagerectangle($img, 50, $cardY, $w - 51, $h - 48, $borderCol);
    imageline($img, 50, $cardY, 180, $cardY, $accentCol);
    imageline($img, 50, $cardY + 1, 180, $cardY + 1, $accentCol);

    imagestring($img, 5, 75, $cardY + 22, strtoupper($brandName . " " . $modelName), $white);
    imagestring($img, 4, 75, $cardY + 50, "MODS: " . $modsSummary, $muted);
    imagestring($img, 5, $w - 260, $cardY + 32, "OUTPUT: " . $hpStat, $accentCol);

    imagejpeg($img, $outputPath, 92);
    imagedestroy($img);
}

// 1. Generate Toyota Build
createCarBuildGraphic(
    $baseDir . '/images/cars/toyota-build.jpg',
    'TOYOTA',
    'GR SUPRA A90',
    'WIDEBODY DRIFT / TRACK',
    'e10600',
    '720 HP / 880 NM',
    'Full Pandem Widebody, Pure800 Turbo, Valved Titanium Exhaust, TE37 Bronze Forged'
);
echo "Created: images/cars/toyota-build.jpg\n";

// 2. Generate Nissan Build
createCarBuildGraphic(
    $baseDir . '/images/cars/nissan-build.jpg',
    'NISSAN',
    'GT-R R35 NISMO',
    'TIME ATTACK SPEC',
    'e10600',
    '850 HP / 980 NM',
    'Carbon Swan-Neck Wing, Stage 3 Twin Turbo, 380mm Brembo BBK, Titanflow Catback'
);
echo "Created: images/cars/nissan-build.jpg\n";

// 3. Generate product-placeholder.jpg
function createPlaceholderImage(string $outputPath): void {
    $w = 600;
    $h = 450;
    $img = imagecreatetruecolor($w, $h);

    $bgDark = imagecolorallocate($img, 14, 17, 22);
    $borderCol = imagecolorallocate($img, 36, 42, 54);
    $accentCol = imagecolorallocate($img, 225, 6, 0);
    $white = imagecolorallocate($img, 240, 243, 248);
    $muted = imagecolorallocate($img, 140, 150, 165);

    imagefill($img, 0, 0, $bgDark);

    // Carbon weave
    for ($y = 0; $y < $h; $y += 6) {
        imageline($img, 0, $y, $w, $y, imagecolorallocate($img, 18, 21, 28));
    }

    // Outer border
    imagerectangle($img, 12, 12, $w - 13, $h - 13, $borderCol);
    imageline($img, 12, 12, 50, 12, $accentCol);
    imageline($img, 12, 12, 12, 50, $accentCol);

    // Center icon circle & crosshair
    $cx = (int)($w / 2);
    $cy = (int)($h / 2) - 15;
    imageellipse($img, $cx, $cy, 120, 120, $accentCol);
    imageellipse($img, $cx, $cy, 140, 140, $borderCol);
    imageline($img, $cx - 80, $cy, $cx + 80, $cy, $borderCol);
    imageline($img, $cx, $cy - 80, $cx, $cy + 80, $borderCol);

    // Title
    $text = "DAS AUTO MODZ";
    $tw = strlen($text) * 9;
    imagestring($img, 5, (int)($cx - $tw / 2), $cy + 85, $text, $white);

    $sub = "AUTOMOTIVE COMPONENT";
    $sw = strlen($sub) * 7;
    imagestring($img, 3, (int)($cx - $sw / 2), $cy + 110, $sub, $muted);

    imagejpeg($img, $outputPath, 90);
    imagedestroy($img);
}

createPlaceholderImage($baseDir . '/images/products/product-placeholder.jpg');
echo "Created: images/products/product-placeholder.jpg\n";
