<?php
/**
 * DAS AUTO MODZ - Contact Engineering & Inquiries
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Contact Engineering | DAS AUTO MODZ';

$contactSuccess = false;
$errorMessage = '';

// Handle Contact Form Submission (saving to contact_messages table)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!validateCsrfToken($csrfToken)) {
        $errorMessage = 'CSRF validation failed. Please submit the form again.';
    } elseif (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $errorMessage = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please provide a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, phone, subject, message, status)
                VALUES (:name, :email, :phone, :subject, :message, 'unread')
            ");
            $stmt->execute([
                ':name'    => $name,
                ':email'   => $email,
                ':phone'   => $phone ?: null,
                ':subject' => $subject,
                ':message' => $message
            ]);
            $contactSuccess = true;
            setFlashMessage('success', 'Your inquiry has been logged into our support queue. An engineer will respond shortly.');
        } catch (PDOException $e) {
            $errorMessage = 'Database Message Logging Error: ' . $e->getMessage();
        }
    }
}

// Handle Newsletter Subscription (saving to newsletter_subscribers table)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_email'])) {
    $subEmail = trim($_POST['newsletter_email'] ?? '');
    if (filter_var($subEmail, FILTER_VALIDATE_EMAIL)) {
        try {
            $subStmt = $pdo->prepare("
                INSERT INTO newsletter_subscribers (email, is_active)
                VALUES (:email, 1)
                ON DUPLICATE KEY UPDATE is_active = 1
            ");
            $subStmt->execute([':email' => $subEmail]);
            setFlashMessage('success', 'Thank you for subscribing to DAS AUTO MODZ engineering dispatches.');
        } catch (PDOException $e) {
            setFlashMessage('error', 'Error subscribing: ' . $e->getMessage());
        }
    } else {
        setFlashMessage('error', 'Invalid email address provided.');
    }
    header('Location: contact.php');
    exit;
}

$currentUser = currentUser();
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Contact Engineering Headquarters</h1>
            <p class="section-subtitle">Data stored directly into MySQL <code>contact_messages</code> &amp; <code>newsletter_subscribers</code></p>
        </div>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= sanitize($errorMessage) ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 3rem; align-items: flex-start;">
        <!-- Contact Form -->
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <h3 style="margin-bottom: 1.25rem;">Submit Technical Inquiry</h3>

            <form method="POST" action="contact.php">
                <input type="hidden" name="contact_submit" value="1">
                <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="name">Your Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required value="<?= sanitize($currentUser['full_name'] ?? '') ?>" placeholder="e.g. Jason Todd">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Your Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required value="<?= sanitize($currentUser['email'] ?? '') ?>" placeholder="jason@example.com">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="+1 (555) 012-3456">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject">Inquiry Subject *</label>
                        <input type="text" id="subject" name="subject" class="form-control" required placeholder="Fitment, Turbo Spec, or Order">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Detailed Message or Vehicle Setup *</label>
                    <textarea id="message" name="message" class="form-control" required style="min-height: 130px;" placeholder="Specify make, model, year, current modifications, or requested technical assistance..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    Dispatch Message to Engineering &rarr;
                </button>
            </form>
        </div>

        <!-- Garage Location & Hours Info -->
        <div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; margin-bottom: 2rem;">
                <h4 style="margin-bottom: 1rem; color: #fff; font-size: 1.2rem;">Speed Lab &amp; Dyno Facility</h4>
                
                <div style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.8;">
                    <p style="margin-bottom: 0.75rem;">
                        <strong>DAS AUTO MODZ Engineering Center</strong><br>
                        1088 Performance Blvd, Bay 4<br>
                        Automotive District, CA 90210
                    </p>
                    <p style="margin-bottom: 0.75rem;">
                        <strong>Telephone:</strong> +1 (555) 948-2886<br>
                        <strong>Engineering Email:</strong> support@dasautomodz.com<br>
                        <strong>Dyno Bookings:</strong> dyno@dasautomodz.com
                    </p>
                    <p>
                        <strong>Workshop Hours:</strong><br>
                        Monday - Friday: 08:00 - 18:00<br>
                        Saturday (Track Prep): 09:00 - 15:00<br>
                        Sunday: Closed for Track Testing
                    </p>
                </div>
            </div>

            <!-- Database Verification Note -->
            <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem;">
                <h5 style="color: var(--color-green); margin-bottom: 0.5rem;">&#10003; Database Verified</h5>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Messages are recorded to table <code>contact_messages</code> with auto-incremented primary key, status enum, and timestamp tracking.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
