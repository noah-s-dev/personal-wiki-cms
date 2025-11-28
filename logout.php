<?php
/**
 * User Logout Page
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';

// Logout user
logoutUser();

// Redirect to login page with message
redirectWithMessage('login.php', 'You have been logged out successfully', 'success');
?>

