-- ==============================================================================
-- DAS AUTO MODZ - DATABASE SCHEMA & SEED DATA
-- Database: das_auto_modz_db
-- Target: MySQL 8.0+ / MariaDB 10.4+
-- ==============================================================================

SET FOREIGN_KEY_CHECKS = 0;
CREATE DATABASE IF NOT EXISTS `das_auto_modz_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `das_auto_modz_db`;

-- ------------------------------------------------------------------------------
-- 1. Table: users
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `wishlist`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `newsletter_subscribers`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(25) NULL DEFAULT NULL,
  `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
  `status` ENUM('active', 'inactive', 'banned') NOT NULL DEFAULT 'active',
  `avatar` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Table: categories
-- ------------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_name` (`name`),
  UNIQUE KEY `uk_categories_slug` (`slug`),
  KEY `idx_categories_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 3. Table: products
-- ------------------------------------------------------------------------------
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(190) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `rating` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
  `review_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `image_path` VARCHAR(255) NOT NULL,
  `compatible_cars` TEXT NULL DEFAULT NULL,
  `specifications` JSON NULL DEFAULT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('in_stock', 'low_stock', 'out_of_stock', 'discontinued') NOT NULL DEFAULT 'in_stock',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_products_slug` (`slug`),
  KEY `idx_products_category_id` (`category_id`),
  KEY `idx_products_featured` (`featured`),
  KEY `idx_products_price` (`price`),
  KEY `idx_products_rating` (`rating`),
  KEY `idx_products_created_at` (`created_at`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 4. Table: cart
-- ------------------------------------------------------------------------------
CREATE TABLE `cart` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL DEFAULT NULL,
  `session_id` VARCHAR(128) NULL DEFAULT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cart_user_id` (`user_id`),
  KEY `idx_cart_session_id` (`session_id`),
  KEY `idx_cart_product_id` (`product_id`),
  CONSTRAINT `fk_cart_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 5. Table: wishlist
-- ------------------------------------------------------------------------------
CREATE TABLE `wishlist` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_wishlist_user_product` (`user_id`, `product_id`),
  KEY `idx_wishlist_product_id` (`product_id`),
  CONSTRAINT `fk_wishlist_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlist_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 6. Table: orders
-- ------------------------------------------------------------------------------
CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(50) NOT NULL,
  `user_id` INT UNSIGNED NULL DEFAULT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pending', 'processing', 'shipped', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'cash_on_delivery',
  `payment_status` ENUM('unpaid', 'paid', 'refunded', 'failed') NOT NULL DEFAULT 'unpaid',
  `shipping_full_name` VARCHAR(100) NOT NULL,
  `shipping_email` VARCHAR(100) NOT NULL,
  `shipping_phone` VARCHAR(25) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `shipping_city` VARCHAR(80) NOT NULL,
  `shipping_postal_code` VARCHAR(20) NOT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_orders_order_number` (`order_number`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_created_at` (`created_at`),
  CONSTRAINT `fk_orders_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 7. Table: order_items
-- ------------------------------------------------------------------------------
CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NULL DEFAULT NULL,
  `product_name` VARCHAR(180) NOT NULL,
  `product_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  KEY `idx_order_items_product_id` (`product_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`)
    REFERENCES `orders` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 8. Table: contact_messages
-- ------------------------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(25) NULL DEFAULT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('unread', 'read', 'replied') NOT NULL DEFAULT 'unread',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_status` (`status`),
  KEY `idx_contact_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 9. Table: newsletter_subscribers
-- ------------------------------------------------------------------------------
CREATE TABLE `newsletter_subscribers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(100) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `subscribed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_newsletter_email` (`email`),
  KEY `idx_newsletter_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;


-- ==============================================================================
-- SEED DATA: CATEGORIES (16 Categories as requested)
-- ==============================================================================
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `display_order`) VALUES
(1,  'Alloy Wheels',          'alloy-wheels',          'High-strength lightweight forged and flow-formed alloy wheels.',       'images/categories/alloy-wheels.jpg', 1),
(2,  'Tyres',                 'tyres',                 'Track day, ultra-high performance, and all-weather sport tyres.',      'images/categories/tyres.jpg', 2),
(3,  'Spoilers',              'spoilers',              'Aerodynamic trunk spoilers and duckbills for enhanced downforce.',     'images/categories/spoilers.jpg', 3),
(4,  'Wings',                 'wings',                 'Competition GT carbon fiber wings and swan-neck aerodynamic systems.', 'images/categories/wings.jpg', 4),
(5,  'Headlights',            'headlights',            'Custom projector headlights, bi-xenon and laser LED assemblies.',      'images/categories/headlights.jpg', 5),
(6,  'Tail Lights',           'tail-lights',           'OLED & sequential dynamic smoked tail light conversion sets.',        'images/categories/tail-lights.jpg', 6),
(7,  'LED Lights',            'led-lights',            'Underglow ambient kits, interior footwell lights, and fog pods.',      'images/categories/led-lights.jpg', 7),
(8,  'Car Wraps',             'car-wraps',             'Premium cast vinyl wraps in gloss, matte, satin, and forged carbon.',  'images/categories/car-wraps.jpg', 8),
(9,  'Turbo',                 'turbo',                 'Dual ball-bearing turbochargers, manifolds, and boost control kits.',  'images/categories/turbo.jpg', 9),
(10, 'Performance',           'performance',           'Stage tuning ECU modules, cold air intakes, and charge coolers.',      'images/categories/performance.jpg', 10),
(11, 'Exhaust',               'exhaust',               'Valvetronic titanium & stainless steel cat-back exhaust systems.',     'images/categories/exhaust.jpg', 11),
(12, 'Suspension',            'suspension',            'Coilover systems, lowering springs, sway bars, and camber kits.',      'images/categories/suspension.jpg', 12),
(13, 'Brakes',                'brakes',                'Multi-piston big brake kits, slotted rotors, and ceramic pads.',       'images/categories/brakes.jpg', 13),
(14, 'Body Kits',             'body-kits',             'Full widebody aerodynamic kits, front splitters, and diffusers.',      'images/categories/body-kits.jpg', 14),
(15, 'Interior',              'interior',              'Racing bucket seats, alcantara steering wheels, and shift knobs.',     'images/categories/interior.jpg', 15),
(16, 'Exterior Accessories',   'exterior-accessories',  'Vented hoods, carbon mirrors, tow hooks, and vortex generators.',      'images/categories/exterior-accessories.jpg', 16);


-- ==============================================================================
-- SEED DATA: PRODUCTS (24 Realistic Automotive Modification Products)
-- ==============================================================================
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `rating`, `review_count`, `image_path`, `specifications`, `featured`, `status`, `created_at`) VALUES

-- 1. Alloy Wheels
(1, 1, 'Apex Monoblock GT 19x9.5 ET35 Wheels (Set of 4)', 'apex-monoblock-gt-19x95-wheels',
'Precision-engineered 6061-T6 aerospace forged aluminum monoblock wheels. Designed for minimum unsprung weight and high structural rigidity for track and spirited street driving.',
1850.00, 8, 4.90, 38, 'images/products/apex-monoblock-gt.jpg',
'{"Bolt Pattern": "5x114.3 / 5x112", "Diameter": "19 inch", "Width": "9.5J", "Offset": "ET35", "Finish": "Satin Gunmetal", "Weight": "8.8 kg per wheel", "Material": "Forged 6061-T6 Aluminum"}',
1, 'in_stock', '2026-08-01 10:00:00'),

-- 2. Tyres
(2, 2, 'Advan SuperGrip R-Compound 255/35R19 Semi-Slick Tyres (Pair)', 'advan-supergrip-r-compound-255-35r19',
'DOT-compliant semi-slick track day tyres engineered for extreme lateral grip and razor-sharp steering feedback. Reinforced sidewall reduces deformation under high G-forces.',
580.00, 24, 4.80, 52, 'images/products/advan-supergrip-tyre.jpg',
'{"Size": "255/35R19", "Load Index": "96Y", "UTQG": "200 AA A", "Tread Compound": "Silica-Infused R-Spec", "Speed Rating": "Y (186+ mph)", "Optimal Pressure": "32-34 PSI hot"}',
0, 'in_stock', '2026-08-02 11:30:00'),

-- 3. Spoilers
(3, 3, 'CarbonTech Duckbill Trunk Spoiler (3K Pre-Preg Carbon)', 'carbontech-duckbill-trunk-spoiler',
'Autoclave-cured high gloss 3K twill weave carbon fiber duckbill spoiler. Provides functional rear downforce while accentuating the aggressive rear bodylines.',
320.00, 15, 4.70, 29, 'images/products/carbontech-duckbill-spoiler.jpg',
'{"Material": "Autoclave 3K Pre-Preg Carbon Fiber", "Finish": "UV-Resistant High Gloss Clear Coat", "Installation": "3M VHB Automotive Tape & Optional Hardware", "Weight": "1.2 kg", "Fitment": "Universal / Sedan Trunklid"}',
1, 'in_stock', '2026-08-03 14:15:00'),

-- 4. Wings
(4, 4, 'AeroForce GT-3 Swan-Neck Carbon Race Wing (1600mm)', 'aeroforce-gt-3-swan-neck-race-wing',
'Aerodynamically optimized CFD-tested swan-neck mounted track wing. Generates up to 320 lbs of downforce at 120 mph with minimal parasitic drag penalty.',
1150.00, 6, 4.95, 17, 'images/products/aeroforce-gt3-wing.jpg',
'{"Span": "1600mm", "Chord": "285mm", "Stands": "CNC Billet 7075-T6 Swan Neck", "Adjustment": "0 - 16 degrees angle of attack", "End Plates": "Carbon Fiber High-Efficiency Gurney Ready"}',
1, 'in_stock', '2026-08-04 09:20:00'),

-- 5. Headlights
(5, 5, 'Phantom Bi-LED Dual Projector Headlights with Sequential DRL', 'phantom-biled-projector-headlights',
'Full plug-and-play headlight upgrade featuring dual high-output LED laser projectors, demonic startup animation, and switchback sequential amber indicator bars.',
750.00, 12, 4.85, 43, 'images/products/phantom-biled-headlights.jpg',
'{"Lumen Output": "12,000 Lumens / Pair", "Color Temp": "6000K Pure White", "DRL Function": "Dynamic Startup & Sequential Amber", "Lens": "Optical Glass Projector", "Certification": "DOT / SAE Approved"}',
1, 'in_stock', '2026-08-05 16:45:00'),

-- 6. Tail Lights
(6, 6, 'Vortex Smoke OLED Dynamic Sequential Tail Lights (Pair)', 'vortex-smoke-oled-tail-lights',
'Futuristic OLED dragon-scale lighting pattern encased in durable smoked polycarbonate lenses. Features smooth startup sequence and cascading sweep indicators.',
460.00, 18, 4.75, 31, 'images/products/vortex-smoke-tail-lights.jpg',
'{"Technology": "Dragon-scale OLED 3D Element", "Lens Color": "Deep Smoke Polycarbonate", "Turn Signal": "Cascading Sequential Amber", "Wiring": "Direct OEM Harness Plug-and-Play", "Warranty": "2 Years"}',
0, 'in_stock', '2026-08-06 12:10:00'),

-- 7. LED Lights
(7, 7, 'HyperGlow PRO Underbody RGBW Smartphone App Kit', 'hyperglow-pro-underbody-rgbw-kit',
'Ultra-bright IP68 waterproof flexible LED strips with true white diodes and unlimited RGB chase patterns. Includes wireless Bluetooth controller and brake light trigger.',
189.99, 35, 4.60, 68, 'images/products/hyperglow-underbody-kit.jpg',
'{"LED Type": "High-Density SMD 5050 RGBW", "Waterproof Rating": "IP68 Submersible", "Control": "iOS / Android App & RF Remote", "Sync Mode": "Music Rhythm & Speed Sync", "Voltage": "12V DC with inline fuse"}',
0, 'in_stock', '2026-08-07 15:30:00'),

-- 8. Car Wraps
(8, 8, 'KPMF Satin Metallic Midnight Purple Cast Vinyl Wrap (5ft x 65ft)', 'kpmf-satin-metallic-midnight-purple-wrap',
'Premium dual-cast automotive vinyl with advanced air-release micro channels. Color shifts between deep royal violet and stealth charcoal depending on angle of light.',
640.00, 10, 4.90, 22, 'images/products/kpmf-midnight-purple-wrap.jpg',
'{"Roll Size": "5 ft x 65 ft (Full Vehicle Wrap)", "Finish": "Satin Metallic Pearl", "Thickness": "3.8 mil Cast Vinyl", "Durability": "Up to 7 Years Outdoor", "Technology": "Repositionable Bubble-Free Acrylic Adhesive"}',
1, 'in_stock', '2026-08-08 11:00:00'),

-- 9. Turbo
(9, 9, 'Vortex GT3582R Ceramic Ball-Bearing Turbocharger Stage 3', 'vortex-gt3582r-ball-bearing-turbocharger',
'Forged billet 11-blade compressor wheel paired with ceramic ball-bearing center section. Supports up to 750 horsepower with rapid spool-up and sustained top-end boost.',
1390.00, 5, 4.95, 19, 'images/products/vortex-gt3582r-turbo.jpg',
'{"Horsepower Rating": "450 - 750 HP", "Compressor Wheel": "Billet 61.4mm / 82mm Inducer/Exducer", "Turbine Housing": "0.82 A/R T3 Flange 4-Bolt", "Cooling": "Dual Water & Oil Cooled", "Bearings": "Dual Ceramic Hybrid Ball Bearing"}',
1, 'in_stock', '2026-08-09 13:20:00'),

-- 10. Performance
(10, 10, 'CarbonAir Stage 2 Cold Air Induction System with Heat Shield', 'carbonair-stage-2-cold-air-intake',
'Mandrel-bent dry carbon induction tube paired with washable high-flow nanofiber inverted cone filter. Reduces intake temperatures by up to 24°F for proven dyno gains.',
420.00, 14, 4.70, 39, 'images/products/carbonair-cold-air-intake.jpg',
'{"Dyno Gains": "+18 WHP / +22 lb-ft Torque", "Pipe Material": "Pre-Preg Gloss Carbon Fiber", "Filter": "Oilless Washable Nanofiber Dual-Cone", "Heat Shield": "Powdercoated Laser-Cut Aluminum", "MAF Housing": "Precision CNC Integrated"}',
0, 'in_stock', '2026-08-10 17:05:00'),

-- 11. Exhaust
(11, 11, 'TitanFlow Valvetronic Dual-Mode Titanium Cat-Back System', 'titanflow-valvetronic-titanium-catback',
'Full Grade-5 lightweight titanium exhaust featuring wireless valve control. Switch instantly between discreet muffled street mode and open-pipe straight-through race sound.',
2190.00, 4, 5.00, 14, 'images/products/titanflow-titanium-exhaust.jpg',
'{"Material": "Grade 5 Titanium (GR5)", "Piping Diameter": "3.0 inch (76mm) Mandrel Bent", "Tips": "Quad 3.5 inch Burnt Flame Titanium", "Weight Savings": "58% lighter than OEM exhaust", "Valves": "Electronic Vacuum Dual Servo with Key Fob"}',
1, 'in_stock', '2026-08-11 10:40:00'),

-- 12. Suspension
(12, 12, 'TrackPro 32-Way Adjustable Monotube Coilover Kit', 'trackpro-32-way-monotube-coilovers',
'Independent ride height and 32-step combined rebound and compression damping adjustments. Comes with front pillowball camber plates for exact alignment setups.',
980.00, 9, 4.80, 47, 'images/products/trackpro-monotube-coilovers.jpg',
'{"Damping Adjustment": "32-Click Precise Needle Valve", "Damper Construction": "Monotube 52mm Steel Body", "Spring Rates": "Front 10k / Rear 8k SAE9254 High-Tensile", "Top Mounts": "Front Pillowball Camber Plates", "Drop Range": "1.0 - 3.5 inches"}',
1, 'in_stock', '2026-08-12 14:00:00'),

-- 13. Brakes
(13, 13, 'Brembo TrackMaster 6-Piston Big Brake Kit 380mm Rotors', 'brembo-trackmaster-6-piston-bbk-380mm',
'Forged monoblock 6-piston aluminum front calipers matched with floating two-piece cross-drilled and slotted 380mm rotors. Zero brake fade even under repeated track braking.',
2350.00, 5, 4.95, 26, 'images/products/brembo-6-piston-bbk.jpg',
'{"Caliper Type": "Forged Monoblock 6-Piston Aluminum", "Rotor Size": "380mm x 34mm Two-Piece Floating", "Brake Pads": "Ceramic-Carbon Track/Street Compound", "Lines": "DOT Stainless Steel Braided Lines Included", "Finish": "High-Heat Red Powdercoat"}',
1, 'in_stock', '2026-08-13 16:15:00'),

-- 14. Body Kits
(14, 14, 'ApexWide Aggressive 8-Piece Widebody Aero Conversion', 'apexwide-8-piece-widebody-aero-kit',
'Handcrafted FRP and carbon reinforced widebody fenders (+55mm front, +75mm rear), low-profile side splitters, aggressive rear diffuser, and integrated front lip extension.',
2890.00, 3, 4.85, 11, 'images/products/apexwide-widebody-kit.jpg',
'{"Components": "Front Overfenders, Rear Quarter Panels, Side Skirts, Front Lip", "Width Increase": "+55mm Front / +75mm Rear per side", "Material": "Flexible FRP with Carbon Reinforcements", "Mounting": "Exposed Stainless Rivets or Mold-in Ready", "Primer": "Smooth Black Gelcoat"}',
1, 'in_stock', '2026-08-14 09:50:00'),

-- 15. Interior
(15, 15, 'Recaro Style Apex Carbon-Kevlar Reclinable Sport Seat', 'recaro-style-apex-carbon-seat',
'Ergonomically contoured sport reclining bucket seat trimmed in authentic perforated Alcantara and black Nappa leather with exposed gloss carbon-kevlar rear shell.',
720.00, 11, 4.80, 34, 'images/products/recaro-apex-carbon-seat.jpg',
'{"Shell": "Hand-Laid Carbon-Kevlar Composite", "Upholstery": "Perforated Alcantara & Black Nappa Leather", "Harness Holes": "4, 5, or 6-Point Harness Compatible", "Mechanism": "Dual Micro-Adjust Reclining Dial", "Weight": "11.5 kg with sliders"}',
0, 'in_stock', '2026-08-15 11:25:00'),

-- 16. Exterior Accessories
(16, 16, 'Vented Carbon Fiber Aero Hood with Functional Heat Extractors', 'vented-carbon-fiber-aero-hood',
'Lightweight double-sided carbon fiber hood with wind-tunnel sculpted louvered extractors to evacuate under-hood heat and reduce front-end aerodynamic lift.',
899.00, 7, 4.70, 21, 'images/products/vented-carbon-aero-hood.jpg',
'{"Construction": "Double-Sided Grade A Carbon Fiber", "Weight": "6.8 kg (45% lighter than steel OEM)", "Vents": "Integrated Aluminum Mesh Heat Extractors", "Latch": "OEM Latch Compatible & Aerocatch Pin Ready", "Coating": "Anti-Yellowing Marine Grade Clear UV Coat"}',
0, 'in_stock', '2026-08-16 13:40:00'),

-- 17. Alloy Wheels (Second Wheel Option)
(17, 1, 'Volk FlowForged TE37-Style 18x8.5 Matte Bronze Wheels (Set of 4)', 'volk-flowforged-te37-bronze-wheels',
'Classic motorsport 6-spoke concave design engineered using state-of-the-art flow-forming technology for superior impact resistance and timeless aesthetic appeal.',
1250.00, 12, 4.85, 41, 'images/products/flowforged-bronze-wheels.jpg',
'{"Bolt Pattern": "5x100 / 5x114.3", "Diameter": "18 inch", "Width": "8.5J", "Offset": "ET38", "Finish": "Anodized Matte Bronze", "Weight": "8.2 kg", "Load Rating": "690 kg per corner"}',
0, 'in_stock', '2026-08-17 15:10:00'),

-- 18. Tyres (Second Tyre Option)
(18, 2, 'Michelin Pilot Sport 4S 235/40R18 Maximum Performance (Set of 4)', 'michelin-pilot-sport-4s-235-40r18',
'The benchmark ultra-high-performance summer tyre offering exceptional wet and dry braking distances, crisp steering accuracy, and extended tread longevity.',
920.00, 16, 4.95, 84, 'images/products/michelin-pilot-sport-4s.jpg',
'{"Size": "235/40ZR18 (95Y) XL", "Treadwear": "300 AA A", "Compound": "Bi-Compound 2.0 Dynamic Response", "Wet Braking": "Class A Rated", "Warranty": "30,000 Mile Manufacturer Guarantee"}',
0, 'in_stock', '2026-08-18 09:15:00'),

-- 19. Performance (Second Performance Option)
(19, 10, 'RaceMap OBD2 Multi-Map Flash Tuner with Live Gauges', 'racemap-obd2-multi-map-flash-tuner',
'Touchscreen handheld programmer delivering custom Stage 1 (91 Octane) and Stage 2 (93/E85) tunes, fault code scanning, 0-60 timer, and live sensor telemetry logging.',
649.00, 20, 4.75, 59, 'images/products/racemap-flash-tuner.jpg',
'{"Display": "4.3 inch High-Resolution Capacitive Touchscreen", "Maps Included": "Stock, Valet, Stage 1 (91 Oct), Stage 2 (93 Oct), E85 Flex", "Features": "Launch Control, Flat Foot Shift, Burble On-Demand", "Connection": "OBD-II Direct CAN Bus & Wi-Fi Updates"}',
1, 'in_stock', '2026-08-19 14:50:00'),

-- 20. Exhaust (Second Exhaust Option)
(20, 11, 'TurboBack 3.5-inch Stainless Downpipe with 200-Cell Sport Cat', 'turboback-downpipe-200-cell-cat',
'T304 mandrel-bent stainless steel downpipe with smooth cast bellmouth and euro-spec 200-cell high-flow metallic substrate catalytic converter. No check engine lights.',
530.00, 13, 4.65, 33, 'images/products/stainless-downpipe-sport-cat.jpg',
'{"Material": "TIG-Welded T304 Stainless Steel", "Diameter": "3.5 inch reducing to 3.0 inch slip-fit", "Catalytic Converter": "200-Cell High Flow Metallic Core", "Bungs": "Dual O2 Sensor Bungs with Defouler Option", "Gasket": "Multi-Layer Steel Included"}',
0, 'in_stock', '2026-08-20 16:30:00'),

-- 21. Suspension (Second Suspension Option)
(21, 12, 'ProBillet Adjustable Heavy-Duty Front & Rear Sway Bar Kit', 'probillet-sway-bar-endlink-kit',
'Solid chromoly spring steel anti-roll bars with 3-hole rate adjustment and CNC machined billet aluminum spherical bearing endlinks to completely eliminate body roll.',
360.00, 18, 4.70, 28, 'images/products/probillet-sway-bar-kit.jpg',
'{"Front Bar": "26mm Solid Cold-Drawn Chromoly (3-Way Adj)", "Rear Bar": "22mm Solid Cold-Drawn Chromoly (3-Way Adj)", "Bushings": "Self-Lubricating 90A Polyurethane with Greasable Brackets", "Endlinks": "Billet 6061-T6 with Teflon Spherical Bearings"}',
0, 'in_stock', '2026-08-21 11:45:00'),

-- 22. Interior (Second Interior Option)
(22, 15, 'Formula Carbon Fiber LED Display Flat-Bottom Steering Wheel', 'formula-carbon-led-steering-wheel',
'Custom ergonomic flat-bottom steering wheel built from authentic forged carbon fiber and perforated leather. Built-in OLED shift light bar displaying RPM, speed, and temp.',
680.00, 8, 4.90, 36, 'images/products/carbon-led-steering-wheel.jpg',
'{"Upper & Lower Section": "Gloss Forged Carbon Fiber", "Grips": "Perforated Italian Nappa Leather with Red Stitching", "Display": "Top OLED Screen with 16 RGB Sequential Shift LEDs", "Functions": "RPM, Speed, Battery Voltage, Oil Temp, 0-100 kph Timer", "Connection": "Wireless OBD2 Module Included"}',
1, 'in_stock', '2026-08-22 13:10:00'),

-- 23. LED Lights (Second LED Option)
(23, 7, 'RallySpec 3-inch Amber & White Dual-Function LED Fog Pods', 'rallyspec-3-inch-dual-led-fog-pods',
'High-intensity 40W Cree LED auxiliary lighting pods with selectable amber fog penetrating beam and hyper-white driving spot beam. Heavy-duty die-cast aluminum housing.',
175.00, 22, 4.65, 45, 'images/products/rallyspec-fog-pods.jpg',
'{"Power": "40W per Pod / 8,000 Lumens Combined", "Modes": "Selective Amber 3000K & Pure White 6500K", "Housing": "Die-Cast A360 Aluminum with Oversized Heat Sinks", "Mounting": "304 Stainless 360-Degree Bracket", "IP Rating": "IP69K Waterproof & Dustproof"}',
0, 'in_stock', '2026-08-23 10:20:00'),

-- 24. Spoilers (Second Spoiler Option)
(24, 3, 'AeroBlade 3-Piece Universal Track Front Splitter & Tie Rods', 'aeroblade-track-front-splitter',
'High-density composite thermoplastic aerodynamic front splitter with beveled edges and adjustable stainless steel chassis-mounted support tie rods.',
239.00, 20, 4.55, 30, 'images/products/aeroblade-front-splitter.jpg',
'{"Material": "10mm High-Density Aerospace Polyethylene Composite", "Finish": "Satin Textured Black", "Tie Rods": "Pair of 200mm Heavy-Duty Adjustable Turnbuckles", "Impact Resistance": "Curbs & Skid Surface Resilient", "Width": "Universal 68 inch Trim-to-Fit Profile"}',
0, 'in_stock', '2026-08-24 12:00:00');


-- ==============================================================================
-- SEED DATA: USERS (Admin and Test Customer with Bcrypt hashed passwords)
-- Default Password for both: admin123 and customer123
-- ==============================================================================
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `phone`, `role`, `status`) VALUES
(1, 'admin', 'admin@dasautomodz.com', '$2y$10$g8V5LU.74M.ha4jbhmstKO7E3EX.AXpSVHLENxvYBAeVGPMSVCITu', 'DAS Auto Modz Admin', '+1 (555) 019-2834', 'admin', 'active'),
(2, 'johndoe', 'john.doe@example.com', '$2y$10$.CeG./0KIsuKYG3neG0hUuz9mNn96yZS1FWj/k.OxNvPU9LQLNq8S', 'Johnathan Doe', '+1 (555) 392-8172', 'customer', 'active');


-- ==============================================================================
-- SEED DATA: NEWSLETTER SUBSCRIBERS
-- ==============================================================================
INSERT INTO `newsletter_subscribers` (`email`, `is_active`) VALUES
('trackday_enthusiast@gmail.com', 1),
('apex_tuner@yahoo.com', 1),
('speeddemon99@outlook.com', 1);


-- ==============================================================================
-- SEED DATA: CONTACT MESSAGES
-- ==============================================================================
INSERT INTO `contact_messages` (`name`, `email`, `phone`, `subject`, `message`, `status`) VALUES
('Michael Vance', 'mvance@fastmail.com', '+1 (555) 438-9921', 'Fitment question for Apex Monoblock GT Wheels', 'Hi team, do the Apex Monoblock 19x9.5 wheels clear Brembo 6-piston calipers on a 2022 Golf R without spacers? Thanks!', 'unread'),
('Sarah Connor', 'sconnor@cybercars.net', '+1 (555) 902-1144', 'Bulk order inquiry for car wraps', 'Looking to wrap 3 team vehicles with the KPMF Midnight Purple wrap. Do you offer bulk discounts for automotive shops?', 'read');


-- ==============================================================================
-- SEED DATA: SAMPLE ORDER & ORDER ITEMS (Verification of Relational Integrity)
-- ==============================================================================
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `tax_amount`, `shipping_cost`, `status`, `payment_method`, `payment_status`, `shipping_full_name`, `shipping_email`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_postal_code`, `notes`) VALUES
(1, 'DAM-2026-0001', 2, 1925.00, 75.00, 0.00, 'processing', 'credit_card', 'paid', 'Johnathan Doe', 'john.doe@example.com', '+1 (555) 392-8172', '742 Evergreen Terrace, Suite 4B', 'Springfield', '97477', 'Please deliver after 5 PM if possible.');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `subtotal`) VALUES
(1, 1, 'Apex Monoblock GT 19x9.5 ET35 Wheels (Set of 4)', 1850.00, 1, 1850.00);

-- Sample Wishlist Item
INSERT INTO `wishlist` (`user_id`, `product_id`) VALUES
(2, 4),
(2, 11);
