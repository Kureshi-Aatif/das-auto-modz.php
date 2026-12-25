<?php
/**
 * DAS AUTO MODZ - About Project & Architecture
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'About Project & Architecture | DAS AUTO MODZ';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
    <!-- Main Intro -->
    <div style="max-width: 850px; margin-bottom: 3.5rem;">
        <div class="hero-tag">&#127891; Academic College Project</div>
        <h1 style="font-size: 2.8rem; margin-bottom: 1rem;">DAS AUTO MODZ</h1>
        <p style="font-size: 1.15rem; color: var(--text-secondary); line-height: 1.8;">
            DAS AUTO MODZ is a custom-engineered automotive aftermarket platform designed for car enthusiasts, track day drivers, and tuning garages seeking uncompromising modification parts and telemetry specs.
        </p>
    </div>

    <!-- Stage 1 Architecture Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; margin-bottom: 3.5rem;">
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <div style="color: var(--color-red); font-size: 2rem; margin-bottom: 0.5rem;">&#9881;</div>
            <h3 style="font-size: 1.3rem; margin-bottom: 0.75rem;">Stage 1 Foundation Scope</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">
                Focused strictly on database foundation and resilient project structure. Contains normalized relational schemas, verified seed data for 16 categories and 24 products, and core session management.
            </p>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <div style="color: var(--color-amber); font-size: 2rem; margin-bottom: 0.5rem;">&#128274;</div>
            <h3 style="font-size: 1.3rem; margin-bottom: 0.75rem;">Pure Vanilla Technology Stack</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">
                Built strictly with <strong>PHP 8+</strong>, <strong>MySQL</strong>, <strong>Apache</strong>, <strong>HTML5</strong>, <strong>CSS3</strong>, and <strong>Vanilla JavaScript</strong>. Zero dependencies on external JavaScript frameworks or heavy PHP monoliths.
            </p>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <div style="color: var(--color-green); font-size: 2rem; margin-bottom: 0.5rem;">&#128451;</div>
            <h3 style="font-size: 1.3rem; margin-bottom: 0.75rem;">PDO &amp; Prepared Statements</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">
                All queries utilize PHP Data Objects (PDO) with prepared statements, strict parameter binding, SQL injection prevention, and native transactions.
            </p>
        </div>
    </div>

    <!-- Technology Compliance Matrix -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; margin-bottom: 3.5rem;">
        <h3 style="margin-bottom: 1.25rem;">Project Specification Compliance</h3>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Requirement</th>
                        <th>Standard</th>
                        <th>Implementation in DAS AUTO MODZ</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Server Backend</strong></td>
                        <td>PHP 8+ &amp; Apache</td>
                        <td>PHP 8.3 via Laragon with native session handler</td>
                        <td><span class="badge badge-in_stock">&#10003; Compliant</span></td>
                    </tr>
                    <tr>
                        <td><strong>Relational Database</strong></td>
                        <td>MySQL</td>
                        <td>MySQL 8.4 database <code>das_auto_modz_db</code> with 9 tables</td>
                        <td><span class="badge badge-in_stock">&#10003; Compliant</span></td>
                    </tr>
                    <tr>
                        <td><strong>Database Access</strong></td>
                        <td>PDO Prepared Statements</td>
                        <td><code>config/database.php</code> enforcing native prepared statements</td>
                        <td><span class="badge badge-in_stock">&#10003; Compliant</span></td>
                    </tr>
                    <tr>
                        <td><strong>Frontend Architecture</strong></td>
                        <td>HTML5, CSS3, Vanilla JS</td>
                        <td>No React, Vue, Next.js, Node.js, Angular, or external libraries</td>
                        <td><span class="badge badge-in_stock">&#10003; Compliant</span></td>
                    </tr>
                    <tr>
                        <td><strong>Product Catalog</strong></td>
                        <td>&ge; 20 Products, 16 Categories</td>
                        <td>24 products seeded with detailed JSON engineering specs</td>
                        <td><span class="badge badge-in_stock">&#10003; Compliant</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
