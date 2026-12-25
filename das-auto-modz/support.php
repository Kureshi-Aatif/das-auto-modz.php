<?php
/**
 * DAS AUTO MODZ - Technical Support & Fitment Center
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Technical Support & Fitment | DAS AUTO MODZ';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Engineering Support &amp; Fitment Advisory</h1>
            <p class="section-subtitle">Technical guidelines for performance part installations and clearance verification</p>
        </div>
        <a href="contact.php" class="btn btn-primary btn-sm">Contact Engineer</a>
    </div>

    <!-- Technical Support Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; margin-bottom: 3.5rem;">
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #fff;">1. Wheel Fitment &amp; Offset Math</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 1rem;">
                Wheel offset (ET) determines clearance against suspension struts and fender lips. Lower positive offsets push wheels outward for an aggressive stance, while higher offsets keep the rim tucked inside the fender well.
            </p>
            <div style="background: var(--bg-surface); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-amber);">
                Recommendation: Verify caliper barrel clearance for Big Brake Kits (BBK) before ordering.
            </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #fff;">2. Turbocharger Sizing &amp; A/R</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 1rem;">
                Turbine housing Area-to-Radius (A/R) ratio governs exhaust gas velocity. A smaller A/R (e.g. 0.63) yields instant spool-up for autocross, whereas a larger A/R (0.82+) optimizes top-end flow at peak RPM.
            </p>
            <div style="background: var(--bg-surface); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-amber);">
                Recommendation: Always install upgraded high-flow oil feed and return lines.
            </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #fff;">3. Suspension Damping Setup</h3>
            <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 1rem;">
                Our 32-way coilovers feature synchronized compression and rebound valving. For daily street comfort, set between clicks 8-12 from full soft; for dry track sessions, set between clicks 24-28 from soft.
            </p>
            <div style="background: var(--bg-surface); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-amber);">
                Recommendation: Perform full 4-wheel laser corner balance and alignment after lowering.
            </div>
        </div>
    </div>

    <!-- FAQ Accordion List -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
        <h3 style="margin-bottom: 1.5rem;">Frequently Asked Technical Questions</h3>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <h4 style="color: #fff; margin-bottom: 0.5rem; font-size: 1.05rem;">Do DAS AUTO MODZ titanium cat-back systems trigger Check Engine Lights (CEL)?</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    No. Our cat-back systems install downstream of the secondary catalytic converter and do not tamper with oxygen sensor feedback loops. For downpipes with sport cats, ECU calibration is recommended.
                </p>
            </div>

            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <h4 style="color: #fff; margin-bottom: 0.5rem; font-size: 1.05rem;">Are the carbon fiber wings UV protected against sun discoloration?</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    Yes. All aerodynamic components feature autoclave 3K pre-preg carbon fiber shielded with a marine-grade anti-yellowing high-gloss clear coat with 99% UV radiation absorption.
                </p>
            </div>

            <div>
                <h4 style="color: #fff; margin-bottom: 0.5rem; font-size: 1.05rem;">How is technical fitment verified for custom builds?</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    You can submit your vehicle's make, model, year, and chassis code through our <a href="contact.php" style="color: var(--color-red);">Contact Engineering Portal</a> for a guaranteed clearance analysis.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
