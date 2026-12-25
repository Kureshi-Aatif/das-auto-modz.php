<?php
/**
 * DAS AUTO MODZ - User Logout Handler
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logoutUser();
setFlashMessage('info', 'You have been safely signed out of DAS AUTO MODZ.');
header('Location: login.php');
exit;
