<?php
/**
 * DAS AUTO MODZ - Footer Template
 * Tagline: MOD YOUR RIDE.
 */

declare(strict_types=1);
?>
    </main>
    <!-- Main Page Content Container Ends -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="container footer-grid">
                <!-- Col 1: Brand & Philosophy -->
                <div class="footer-col brand-info">
                    <div class="footer-brand">
                        <span class="logo-red">DAS</span>
                        <span class="logo-white">AUTO</span>
                        <span class="logo-red">MODZ</span>
                    </div>
                    <div class="footer-tagline">MOD YOUR RIDE.</div>
                    <p class="brand-desc">
                        Performance parts. Aggressive styling. Built around your car. Engineering-grade aftermarket components, high-flow forced induction, aerodynamic carbon fiber, and track-proven chassis setups.
                    </p>
                    <div class="project-badge">
                        <span>&#9881; College Engineering Project &bull; PHP 8+ &amp; MySQL</span>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Platform Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Shop Mods</a></li>
                        <li><a href="cars.php">Cars &amp; Compatibility</a></li>
                        <li><a href="garage.php">My Virtual Garage</a></li>
                        <li><a href="about.php">About DAS AUTO MODZ</a></li>
                        <li><a href="support.php">Support &amp; Fitment</a></li>
                        <li><a href="wishlist.php">Saved Wishlist</a></li>
                        <li><a href="cart.php">Build Cart</a></li>
                    </ul>
                </div>

                <!-- Col 3: Popular Modification Categories -->
                <div class="footer-col">
                    <h4 class="footer-title">Popular Modifications</h4>
                    <ul class="footer-links">
                        <li><a href="products.php?category=wheels">Forged Alloy Wheels</a></li>
                        <li><a href="products.php?category=spoilers">Aerodynamic Spoilers</a></li>
                        <li><a href="products.php?category=exhaust">Titanium Valved Exhausts</a></li>
                        <li><a href="products.php?category=lighting">Bi-LED &amp; OLED Lighting</a></li>
                        <li><a href="products.php?category=turbo">Turbo &amp; Forced Induction</a></li>
                        <li><a href="products.php?category=body-kits">Widebody Aero Kits</a></li>
                        <li><a href="products.php?category=suspension">Track Monotube Coilovers</a></li>
                        <li><a href="products.php?category=brakes">Multi-Piston Big Brake Kits</a></li>
                    </ul>
                </div>

                <!-- Col 4: Newsletter & Pit Crew -->
                <div class="footer-col">
                    <h4 class="footer-title">Join The Pit Crew</h4>
                    <p class="newsletter-sub">Subscribe to receive dyno charts, track updates, and new modification releases.</p>
                    <form class="newsletter-form" action="contact.php" method="POST">
                        <div class="input-group">
                            <input type="email" name="newsletter_email" placeholder="Enter your email..." required>
                            <button type="submit" class="btn btn-primary btn-icon">Join</button>
                        </div>
                    </form>
                    <div class="system-status-indicator">
                        <span class="status-dot"></span>
                        <span class="status-text">Engine: PHP 8.3 | MySQL | PDO Prepared</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?= date('Y') ?> DAS AUTO MODZ. MOD YOUR RIDE. All Rights Reserved.</p>
                <div class="footer-legal">
                    <span>Dark Automotive Aesthetic</span>
                    <span class="divider">|</span>
                    <span>No Third-Party Frameworks</span>
                    <span class="divider">|</span>
                    <span>Native Prepared SQL</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Main JavaScript File -->
    <script src="js/script.js"></script>
</body>
</html>
