<?php
/**
 * FindIt - Lost & Found Portal
 * User & Administrator Login
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Account Login';
require_once __DIR__ . '/includes/header.php';

// If already logged in, redirect to dashboard or admin
if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'dashboard.php'));
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security session expired. Please refresh the page and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please enter both your email address and password.';
        } else {
            $auth_result = login_user($email, $password);
            if ($auth_result['success']) {
                $user = $auth_result['user'];
                set_flash('success', 'Welcome back, ' . sanitize($user['name']) . '!');
                
                if (($user['role'] ?? '') === 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit;
            } else {
                $error = $auth_result['error'];
            }
        }
    }
}
?>

<div class="section" style="padding-top: 3rem; padding-bottom: 4rem;">
  <div class="container auth-wrapper">

    <div class="auth-card">
      <div class="auth-header">
        <h1 class="auth-title">Welcome to FindIt</h1>
        <p class="auth-subtitle">Sign in to report, track, or claim campus belongings</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" style="margin-bottom: 1.25rem;">
          <span><?php echo sanitize($error); ?></span>
          <button class="alert-close">&times;</button>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label" for="loginEmail">College Email Address</label>
          <input type="email" id="loginEmail" name="email" class="form-control" 
                 placeholder="e.g. student@campus.edu or admin@findit.college" 
                 value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>" required autofocus>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
          <label class="form-label" for="loginPassword">Password</label>
          <input type="password" id="loginPassword" name="password" class="form-control" 
                 placeholder="Enter your account password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight:700;">
          Sign In
        </button>
      </form>

      <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
        Don't have an account yet? 
        <a href="register.php" style="font-weight:600;">Register as Student</a>
      </div>

      <!-- Quick Viva Demo Credentials Panel -->
      <div class="demo-account-box">
        <strong>Demo Viva Credentials (Click to fill):</strong>
        <div class="demo-credentials-grid">
          <button type="button" class="demo-btn" onclick="fillDemoAccount('student@campus.edu', 'student123')">
            Student: <code>student123</code>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemoAccount('admin@findit.college', 'admin123')">
            Admin: <code>admin123</code>
          </button>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
