<?php
/**
 * DAS AUTO MODZ - Database Configuration & PDO Connection
 * Stage 1: Foundation & Project Structure
 * 
 * Provides robust PDO connection configured for PHP 8+ and MySQL.
 * Prepared statements are strictly enforced via PDO::ATTR_EMULATE_PREPARES => false.
 */

declare(strict_types=1);

// Prevent direct execution if required, or allow direct test
define('DB_HOST', 'sql312.infinityfree.com');
define('DB_PORT', '3306');
define('DB_NAME', 'if0_42924537_das_auto_modz');
define('DB_USER', 'if0_42924537');
define('DB_PASS', 'IG4V3R15AM');
define('DB_CHARSET', 'utf8mb4'); // Use utf8mb4 for full Unicode support

/**
 * Returns a configured PDO database connection instance.
 *
 * @return PDO
 * @throws PDOException if connection fails
 */
function getDBConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Enforce native prepared statements
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log connection error for system administrator
            error_log('Database Connection Error: ' . $e->getMessage());

            // In production, display friendly message; in development, show actionable feedback
            $errorMessage = '<div style="font-family: Arial, sans-serif; padding: 20px; background: #fff3f3; color: #a94442; border: 1px solid #ebccd1; border-radius: 6px; margin: 20px;">'
                . '<h3 style="margin-top:0;">Database Connection Failed</h3>'
                . '<p>Could not connect to database <strong>' . htmlspecialchars(DB_NAME) . '</strong> on <strong>' . htmlspecialchars(DB_HOST) . '</strong>.</p>'
                . '<p><small>Error Details: ' . htmlspecialchars($e->getMessage()) . '</small></p>'
                . '<p>Please ensure MySQL is running in Laragon and <code>database/das_auto_modz_db.sql</code> has been imported.</p>'
                . '</div>';

            die($errorMessage);
        }
    }

    return $pdo;
}

// Instantiate global $pdo for procedural scripts across the project
$pdo = getDBConnection();
