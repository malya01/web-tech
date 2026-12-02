<?php
/**
 * FindIt - Lost & Found Portal
 * Reusable Global Header Component
 * 
 * Developed for MCA Major Project
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

init_auth_session();
$is_auth = is_logged_in();
$is_administrator = is_admin();
$current_user = get_logged_in_user();
$current_page = basename($_SERVER['PHP_SELF']);

if (!isset($page_title)) {
    $page_title = 'FindIt – College Lost & Found Portal';
} else {
    $page_title = $page_title . ' | FindIt Portal';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo sanitize($page_title); ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <meta name="description" content="FindIt is a smart college campus portal to report lost belongings, report found items, browse campus listings, and recover your lost belongings.">
</head>
<body>

  <!-- Navigation Bar -->
  <header class="navbar">
    <div class="container nav-container">
      <a href="index.php" class="brand-logo" aria-label="FindIt Home">
        <!-- Modern Compass/Search SVG Icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          <circle cx="11" cy="11" r="3" fill="#60A5FA"></circle>
        </svg>
        <span>FindIt<span class="brand-badge">Campus</span></span>
      </a>

      <!-- Mobile Hamburger Button -->
      <button class="nav-toggle" id="navToggle" aria-label="Toggle Navigation Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <!-- Main Navigation Links -->
      <nav class="nav-links" id="navLinks">
        <a href="index.php" class="<?php echo ($current_page === 'index.php') ? 'active' : ''; ?>">Home</a>
        <a href="browse.php" class="<?php echo ($current_page === 'browse.php' || $current_page === 'item-details.php') ? 'active' : ''; ?>">Browse Items</a>
        <a href="report.php" class="<?php echo ($current_page === 'report.php') ? 'active' : ''; ?>">Report Item</a>

        <?php if ($is_auth): ?>
          <a href="dashboard.php" class="<?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">My Dashboard</a>
          <?php if ($is_administrator): ?>
            <a href="admin.php" class="<?php echo ($current_page === 'admin.php') ? 'active' : ''; ?>">
              <span style="background:#dc2626; color:white; font-size:10px; padding:2px 6px; border-radius:4px; font-weight:700;">ADMIN</span>
              Admin Panel
            </a>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Auth Section in Nav -->
        <div class="nav-auth">
          <?php if ($is_auth): ?>
            <div class="user-tag" title="<?php echo sanitize($current_user['email']); ?>">
              <span class="avatar-circle"><?php echo strtoupper(substr($current_user['name'], 0, 1)); ?></span>
              <span><?php echo sanitize($current_user['name']); ?></span>
            </div>
            <a href="logout.php" class="btn btn-secondary btn-sm" style="color:#ef4444; border-color:#fca5a5;">Logout</a>
          <?php else: ?>
            <a href="login.php" class="btn btn-secondary btn-sm">Login</a>
            <a href="register.php" class="btn btn-primary btn-sm">Register</a>
          <?php endif; ?>
        </div>
      </nav>
    </div>
  </header>

  <!-- Global Flash Messages Notification Banner -->
  <?php 
  $flash_messages = get_flashes();
  if (!empty($flash_messages)): 
  ?>
    <div class="container flash-container">
      <?php foreach ($flash_messages as $msg): ?>
        <div class="alert alert-<?php echo sanitize($msg['type']); ?>">
          <div style="display:flex; align-items:center; gap:8px;">
            <?php if ($msg['type'] === 'success'): ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <?php elseif ($msg['type'] === 'danger'): ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            <?php else: ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <?php endif; ?>
            <span><?php echo sanitize($msg['message']); ?></span>
          </div>
          <button class="alert-close" aria-label="Close Notification">&times;</button>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <main>
