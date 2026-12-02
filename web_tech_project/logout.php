<?php
/**
 * FindIt - Lost & Found Portal
 * User Logout Script
 * 
 * Developed for MCA Major Project
 */

require_once __DIR__ . '/includes/auth.php';

logout_user();
set_flash('info', 'You have been logged out successfully.');
header('Location: index.php');
exit;
