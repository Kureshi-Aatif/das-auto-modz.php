<?php
/**
 * DAS AUTO MODZ - Home Page
 * Tagline: MOD YOUR RIDE.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'DAS AUTO MODZ | MOD YOUR RIDE. Performance Parts & Aggressive Styling';

// Fetch Trending Mods from MySQL (ordered by rating and featured status)
$trendingStmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.status != 'discontinued'
    ORDER BY p.featured DESC, p.rating DESC, p.id ASC
    LIMIT 8
");
$trendingStmt->execute();
$trendingProducts = $trendingStmt->fetchAll();

// 10 Popular Brands
$popularBrands = [
    ['name' => 'BMW', 'slug' => 'bmw', 'img' => 'images/brands/bmw.svg', 'models' => 'M3, M4, 3 Series'],
    ['name' => 'Audi', 'slug' => 'audi', 'img' => 'images/brands/audi.svg', 'models' => 'RS5, R8, A4, A5'],
    ['name' => 'Mercedes-Benz', 'slug' => 'mercedes-benz', 'img' => 'images/brands/mercedes-benz.svg', 'models' => 'C63, AMG GT, C-Class'],
    ['name' => 'Porsche', 'slug' => 'porsche', 'img' => 'images/brands/porsche.svg', 'models' => '911, Cayman, Panamera'],
    ['name' => 'Toyota', 'slug' => 'toyota', 'img' => 'images/brands/toyota.svg', 'models' => 'Supra, GR86, Camry'],
    ['name' => 'Nissan', 'slug' => 'nissan', 'img' => 'images/brands/nissan.svg', 'models' => 'GT-R, 370Z'],
    ['name' => 'Honda', 'slug' => 'honda', 'img' => 'images/brands/honda.svg', 'models' => 'Civic, Integra'],
    ['name' => 'Ford', 'slug' => 'ford', 'img' => 'images/brands/ford.svg', 'models' => 'Mustang, Focus'],
    ['name' => 'Volkswagen', 'slug' => 'volkswagen', 'img' => 'images/brands/volkswagen.svg', 'models' => 'Golf GTI, Golf R'],
    ['name' => 'Lamborghini', 'slug' => 'lamborghini', 'img' => 'images/brands/lamborghini.svg', 'models' => 'Huracan, Urus']
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero-cinematic">
    <div class="hero-bg-overlay"></div>
    <div class="container hero-inner">
        <div class="hero-text-block">
            <span class="hero-badge-tag">&#9679; OFFICIAL AFTERMARKET LAB</span>
            <h1 class="hero-title-main">DAS AUTO MODZ</h1>
            <p class="hero-tagline">MOD YOUR RIDE.</p>
            <p class="hero-lead">
                Performance parts. Aggressive styling. Built around your car.
            </p>
            <div class="hero-btn-row">
                <a href="products.php" class="btn btn-primary btn-hero">SHOP MODS</a>
                <a href="cars.php" class="btn btn-outline-hero">FIND YOUR MOD</a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2: SHOP BY MOD
     ============================================================ -->
<section class="section-shop-by-mod">
    <div class="container">
        <div class="section-title-bar">
            <div>
                <span class="section-tag">CATALOG CATEGORIES</span>
                <h2 class="section-heading">SHOP BY MOD</h2>
            </div>
            <a href="products.php" class="section-view-all">View All Modifications &rarr;</a>
        </div>

        <div class="grid-shop-by-mod">
            <!-- 1. WHEELS -->
            <a href="products.php?category=alloy-wheels" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/wheels.jpg" alt="Wheels" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">MOTORSPORT</span>
                    <h3 class="mod-card-title">WHEELS</h3>
                    <span class="mod-card-cta">Explore Wheels &rarr;</span>
                </div>
            </a>

            <!-- 2. SPOILERS -->
            <a href="products.php?category=spoilers" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/spoilers.jpg" alt="Spoilers" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">AERODYNAMICS</span>
                    <h3 class="mod-card-title">SPOILERS</h3>
                    <span class="mod-card-cta">Explore Spoilers &rarr;</span>
                </div>
            </a>

            <!-- 3. EXHAUST -->
            <a href="products.php?category=exhaust" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/exhaust.jpg" alt="Exhaust" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">TITANIUM &amp; VALVED</span>
                    <h3 class="mod-card-title">EXHAUST</h3>
                    <span class="mod-card-cta">Explore Exhausts &rarr;</span>
                </div>
            </a>

            <!-- 4. LIGHTING -->
            <a href="products.php?category=lighting" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/lighting.jpg" alt="Lighting" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">BI-LED &amp; OLED</span>
                    <h3 class="mod-card-title">LIGHTING</h3>
                    <span class="mod-card-cta">Explore Lighting &rarr;</span>
                </div>
            </a>

            <!-- 5. BODY KITS -->
            <a href="products.php?category=body-kits" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/body-kits.jpg" alt="Body Kits" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">WIDEBODY &amp; SPLITTERS</span>
                    <h3 class="mod-card-title">BODY KITS</h3>
                    <span class="mod-card-cta">Explore Body Kits &rarr;</span>
                </div>
            </a>

            <!-- 6. PERFORMANCE -->
            <a href="products.php?category=performance" class="mod-card">
                <div class="mod-card-media">
                    <img src="images/categories/performance.jpg" alt="Performance" class="mod-card-img" onerror="this.src='images/products/placeholder.svg'">
                    <div class="mod-card-gradient"></div>
                </div>
                <div class="mod-card-info">
                    <span class="mod-card-tag">TURBO &amp; TUNING</span>
                    <h3 class="mod-card-title">PERFORMANCE</h3>
                    <span class="mod-card-cta">Explore Performance &rarr;</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 3: POPULAR BRANDS
     ============================================================ -->
<section class="section-popular-brands">
    <div class="container">
        <div class="section-title-bar">
            <div>
                <span class="section-tag">CHASSIS FITMENT</span>
                <h2 class="section-heading">POPULAR BRANDS</h2>
            </div>
            <a href="cars.php" class="section-view-all">All Supported Vehicles &rarr;</a>
        </div>

        <div class="grid-brands">
            <?php foreach ($popularBrands as $brand): ?>
                <a href="cars.php?brand=<?= urlencode($brand['name']) ?>" class="brand-badge-card" title="View mods for <?= sanitize($brand['name']) ?>">
                    <div class="brand-badge-logo">
                        <img src="<?= sanitize($brand['img']) ?>" alt="<?= sanitize($brand['name']) ?>" class="brand-svg-icon" onerror="this.style.display='none'">
                    </div>
                    <div class="brand-badge-name"><?= sanitize($brand['name']) ?></div>
                    <div class="brand-badge-models"><?= sanitize($brand['models']) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 4: FEATURED BUILDS
     ============================================================ -->
<section class="section-featured-builds">
    <div class="container">
        <div class="section-title-bar">
            <div>
                <span class="section-tag">SHOWCASE GALLERY</span>
                <h2 class="section-heading">FEATURED BUILDS</h2>
            </div>
            <a href="cars.php" class="section-view-all">Explore Platform Builds &rarr;</a>
        </div>

        <div class="grid-featured-builds">
            <!-- BUILD 1: BMW -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/bmw-build.jpg" alt="BMW M4 Competition Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">TRACK STANCE</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">BMW MOTORSPORT</span>
                    <h3 class="build-title">BMW BUILD</h3>
                    <p class="build-desc">
                        M4 Competition equipped with 3K Pre-Preg duckbill spoiler, 19-inch forged monoblock wheels, 32-way monotube coilovers, and dual titanium valved exhaust.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">Dyno: <strong>620 HP</strong></span>
                        <a href="cars.php?brand=BMW" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>

            <!-- BUILD 2: AUDI -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/audi-build.jpg" alt="Audi RS5 Widebody Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">WIDEBODY SPEC</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">AUDI SPORT</span>
                    <h3 class="build-title">AUDI BUILD</h3>
                    <p class="build-desc">
                        RS5 Coupe transformed with an 8-piece composite widebody aero conversion, 6-piston Brembo 380mm big brake kit, and Stage 2 dry carbon induction system.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">Aero: <strong>+75mm Fenders</strong></span>
                        <a href="cars.php?brand=Audi" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>

            <!-- BUILD 3: MERCEDES -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/mercedes-build.jpg" alt="Mercedes-AMG C63 Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">VELOCITY SPEC</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">AMG PERFORMANCE</span>
                    <h3 class="build-title">MERCEDES BUILD</h3>
                    <p class="build-desc">
                        Satin black C63 BiTurbo featuring competition swan-neck carbon wing, 3.5-inch high-flow downpipes, OLED dynamic lighting, and forged carbon interior.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">Torque: <strong>850 Nm</strong></span>
                        <a href="cars.php?brand=Mercedes-Benz" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>

            <!-- BUILD 4: PORSCHE -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/porsche-build.jpg" alt="Porsche 911 GT3 RS Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">CIRCUIT SPEC</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">PORSCHE MOTORSPORT</span>
                    <h3 class="build-title">PORSCHE BUILD</h3>
                    <p class="build-desc">
                        911 GT3 RS aerodynamic weapon with swan-neck active carbon wing, 380mm monoblock brakes, and custom-tuned track coilovers.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">Lap Time: <strong>Sub-7 Nurburgring</strong></span>
                        <a href="cars.php?brand=Porsche" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>

            <!-- BUILD 5: TOYOTA -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/toyota-build.jpg" alt="Toyota GR Supra A90 Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">WIDEBODY DRIFT</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">GAZOO RACING</span>
                    <h3 class="build-title">TOYOTA BUILD</h3>
                    <p class="build-desc">
                        GR Supra equipped with widebody aero package, Stage 3 ceramic ball-bearing turbocharger, TE37 bronze forged wheels, and valved catback exhaust.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">Dyno: <strong>720 HP</strong></span>
                        <a href="cars.php?brand=Toyota" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>

            <!-- BUILD 6: NISSAN -->
            <article class="build-card">
                <div class="build-image-wrap">
                    <img src="images/cars/nissan-build.jpg" alt="Nissan GT-R R35 Nismo Build" class="build-img" onerror="this.src='images/hero/hero-car.jpg'">
                    <span class="build-badge">TIME ATTACK</span>
                </div>
                <div class="build-body">
                    <span class="build-brand-tag">NISMO FACTORY</span>
                    <h3 class="build-title">NISSAN BUILD</h3>
                    <p class="build-desc">
                        Godzilla R35 featuring titanium dual catback exhaust, 3-piece track front splitter, Advan semi-slick tyres, and multi-map flash tuning.
                    </p>
                    <div class="build-footer">
                        <span class="build-stat">0-100: <strong>2.5 Sec</strong></span>
                        <a href="cars.php?brand=Nissan" class="btn btn-outline-primary btn-sm">Inspect Build Mods &rarr;</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 5: TRENDING MODS
     ============================================================ -->
<section class="section-trending-mods">
    <div class="container">
        <div class="section-title-bar">
            <div>
                <span class="section-tag">COMMUNITY FAVORITES</span>
                <h2 class="section-heading">TRENDING MODS</h2>
            </div>
            <a href="products.php" class="section-view-all">View All Products &rarr;</a>
        </div>

        <div class="grid-products">
            <?php foreach ($trendingProducts as $item): ?>
                <article class="product-card">
                    <div class="product-image-container">
                        <img src="<?= sanitize($item['image_path']) ?>" 
                             alt="<?= sanitize($item['name']) ?>" 
                             class="product-card-img" 
                             onerror="this.src='images/products/placeholder.svg'">

                        <?php if (stripos($item['compatible_cars'] ?? '', 'Universal') !== false): ?>
                            <span class="badge-universal">UNIVERSAL FIT</span>
                        <?php else: ?>
                            <span class="badge-verified">VEHICLE SPECIFIC</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-content">
                        <div class="product-category-tag"><?= sanitize($item['category_name']) ?></div>
                        <h3 class="product-title">
                            <a href="product.php?id=<?= (int)$item['id'] ?>"><?= sanitize($item['name']) ?></a>
                        </h3>

                        <div class="product-meta">
                            <?= renderRatingStars($item['rating']) ?>
                            <span class="badge badge-<?= sanitize($item['status']) ?>">
                                <?= str_replace('_', ' ', sanitize($item['status'])) ?>
                            </span>
                        </div>

                        <p class="product-snippet">
                            <?= sanitize(substr($item['description'], 0, 110)) ?>...
                        </p>

                        <div class="product-price-row">
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <div class="product-action-btns">
                                <a href="wishlist.php?action=add&product_id=<?= (int)$item['id'] ?>" class="btn-icon-action" title="Save to Wishlist">
                                    &#128156;
                                </a>
                                <form action="cart.php" method="POST" style="margin: 0; display: inline;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm" title="Add to Cart">
                                        &#128722;
                                    </button>
                                </form>
                                <a href="product.php?id=<?= (int)$item['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    View Product
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 6: BUILD YOUR RIDE
     ============================================================ -->
<section class="section-build-your-ride">
    <div class="container">
        <div class="build-cta-card">
            <div class="build-cta-content">
                <span class="hero-badge-tag">&#9679; START YOUR PROJECT</span>
                <h2 class="build-cta-title">BUILD YOUR RIDE</h2>
                <p class="build-cta-text">
                    "Choose your modification. Select your car. Make it yours."
                </p>
                <div class="build-cta-actions">
                    <a href="products.php" class="btn btn-primary btn-hero">SHOP MODS</a>
                    <a href="garage.php" class="btn btn-outline-hero">SETUP GARAGE</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
