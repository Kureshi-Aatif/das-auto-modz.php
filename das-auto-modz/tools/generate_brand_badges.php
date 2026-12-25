<?php
/**
 * Generate clean SVG brand badges for the 10 automotive brands
 */

$brands = [
    'bmw' => ['name' => 'BMW', 'origin' => 'MUNICH, GERMANY', 'tag' => 'M PERFORMANCE', 'color' => '#0066B1'],
    'audi' => ['name' => 'AUDI', 'origin' => 'INGOLSTADT, GERMANY', 'tag' => 'RS MOTORSPORT', 'color' => '#BB0A30'],
    'mercedes-benz' => ['name' => 'MERCEDES-BENZ', 'origin' => 'STUTTGART, GERMANY', 'tag' => 'AMG DIVISION', 'color' => '#CCCCCC'],
    'porsche' => ['name' => 'PORSCHE', 'origin' => 'STUTTGART, GERMANY', 'tag' => 'GT MOTORSPORT', 'color' => '#D50000'],
    'toyota' => ['name' => 'TOYOTA', 'origin' => 'AICHI, JAPAN', 'tag' => 'GAZOO RACING', 'color' => '#EB0A1E'],
    'nissan' => ['name' => 'NISSAN', 'origin' => 'YOKOHAMA, JAPAN', 'tag' => 'NISMO PERFORMANCE', 'color' => '#C3002F'],
    'honda' => ['name' => 'HONDA', 'origin' => 'TOKYO, JAPAN', 'tag' => 'TYPE R HERITAGE', 'color' => '#CC0000'],
    'ford' => ['name' => 'FORD', 'origin' => 'MICHIGAN, USA', 'tag' => 'FORD PERFORMANCE', 'color' => '#002C6C'],
    'volkswagen' => ['name' => 'VOLKSWAGEN', 'origin' => 'WOLFSBURG, GERMANY', 'tag' => 'R-PERFORMANCE', 'color' => '#001E50'],
    'lamborghini' => ['name' => 'LAMBORGHINI', 'origin' => 'SANT\'AGATA, ITALY', 'tag' => 'SQUADRA CORSE', 'color' => '#D4AF37']
];

$dir = __DIR__ . '/../images/brands/';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($brands as $slug => $b) {
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 120" width="300" height="120">
  <defs>
    <linearGradient id="bgGrad_{$slug}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#14171d"/>
      <stop offset="100%" stop-color="#0d0f13"/>
    </linearGradient>
    <linearGradient id="lineGrad_{$slug}" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="{$b['color']}"/>
      <stop offset="100%" stop-color="#e10600"/>
    </linearGradient>
  </defs>
  <rect x="1" y="1" width="298" height="118" rx="8" fill="url(#bgGrad_{$slug})" stroke="#222733" stroke-width="1.5"/>
  <line x1="20" y1="2" x2="80" y2="2" stroke="url(#lineGrad_{$slug})" stroke-width="2.5"/>
  <text x="50%" y="54" text-anchor="middle" fill="#FFFFFF" font-family="'Rajdhani', sans-serif" font-weight="700" font-size="24" letter-spacing="3">{$b['name']}</text>
  <text x="50%" y="78" text-anchor="middle" fill="{$b['color']}" font-family="'Inter', sans-serif" font-weight="600" font-size="10" letter-spacing="2">{$b['tag']}</text>
  <text x="50%" y="98" text-anchor="middle" fill="#667085" font-family="'Inter', sans-serif" font-weight="500" font-size="9" letter-spacing="1">{$b['origin']}</text>
</svg>
SVG;
    file_put_contents($dir . $slug . '.svg', $svg);
    echo "Created brand badge: {$slug}.svg\n";
}
