<?php
/**
 * FindIt - Lost & Found Portal
 * Student Registration
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Student Registration';
require_once __DIR__ . '/includes/header.php';

// If already logged in, redirect
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh and try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $roll_no = trim($_POST['roll_no'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($name) || strlen($name) < 2) {
            $errors[] = 'Please provide your full legal name.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid college email address is required.';
        }
        if (empty($roll_no)) {
            $errors[] = 'Your student roll number / ID is required.';
        }
        if (empty($department)) {
            $errors[] = 'Please select your academic department.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must contain at least 6 characters.';
        }
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $reg_result = register_user($name, $email, $roll_no, $department, $password, $phone);
            if ($reg_result['success']) {
                set_flash('success', 'Registration successful! You can now log in with your credentials.');
                header('Location: login.php');
                exit;
            } else {
                $errors[] = $reg_result['error'];
            }
        }
    }
}
?>

<div class="section" style="padding-top: 2.5rem; padding-bottom: 4rem;">
  <div class="container auth-wrapper">

    <div class="auth-card">
      <div class="auth-header">
        <h1 class="auth-title">Create Student Account</h1>
        <p class="auth-subtitle">Join FindIt to report lost belongings and claim found items</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" style="margin-bottom: 1.25rem;">
          <div>
            <strong>Registration errors:</strong>
            <ul style="margin: 4px 0 0 1.25rem; font-size: 0.88rem;">
              <?php foreach ($errors as $err): ?>
                <li><?php echo sanitize($err); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <button class="alert-close">&times;</button>
        </div>
      <?php endif; ?>

      <form action="register.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

        <div class="form-group" style="margin-bottom: 1.15rem;">
          <label class="form-label" for="regName">Full Legal Name <span style="color:#dc2626;">*</span></label>
          <input type="text" id="regName" name="name" class="form-control" 
                 placeholder="e.g. Rahul Sharma" 
                 value="<?php echo isset($_POST['name']) ? sanitize($_POST['name']) : ''; ?>" required>
        </div>

        <div class="form-group" style="margin-bottom: 1.15rem;">
          <label class="form-label" for="regEmail">College Email Address <span style="color:#dc2626;">*</span></label>
          <input type="email" id="regEmail" name="email" class="form-control" 
                 placeholder="e.g. rahul.sharma@campus.edu" 
                 value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.15rem;">
          <div class="form-group">
            <label class="form-label" for="regRoll">Student Roll No <span style="color:#dc2626;">*</span></label>
            <input type="text" id="regRoll" name="roll_no" class="form-control" 
                   placeholder="e.g. MCA2024-042" 
                   value="<?php echo isset($_POST['roll_no']) ? sanitize($_POST['roll_no']) : ''; ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="regDept">Department <span style="color:#dc2626;">*</span></label>
            <select id="regDept" name="department" class="form-control" required>
              <option value="">-- Select --</option>
              <option value="MCA" <?php echo (isset($_POST['department']) && $_POST['department'] === 'MCA') ? 'selected' : ''; ?>>MCA</option>
              <option value="Computer Science & Engg" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Computer Science & Engg') ? 'selected' : ''; ?>>B.Tech CSE</option>
              <option value="Information Technology" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Information Technology') ? 'selected' : ''; ?>>B.Tech IT</option>
              <option value="Electronics & Comm" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Electronics & Comm') ? 'selected' : ''; ?>>B.Tech ECE</option>
              <option value="Mechanical Engg" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Mechanical Engg') ? 'selected' : ''; ?>>B.Tech ME</option>
              <option value="Civil Engg" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Civil Engg') ? 'selected' : ''; ?>>B.Tech CE</option>
              <option value="MBA / Management" <?php echo (isset($_POST['department']) && $_POST['department'] === 'MBA / Management') ? 'selected' : ''; ?>>MBA</option>
              <option value="Other Department" <?php echo (isset($_POST['department']) && $_POST['department'] === 'Other Department') ? 'selected' : ''; ?>>Other</option>
            </select>
          </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.15rem;">
          <label class="form-label" for="regPhone">Contact Phone Number (Optional)</label>
          <input type="tel" id="regPhone" name="phone" class="form-control" 
                 placeholder="e.g. +91 98765 43210" 
                 value="<?php echo isset($_POST['phone']) ? sanitize($_POST['phone']) : ''; ?>">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
          <div class="form-group">
            <label class="form-label" for="regPass">Password <span style="color:#dc2626;">*</span></label>
            <input type="password" id="regPass" name="password" class="form-control" 
                   placeholder="Min 6 characters" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="regConfirmPass">Confirm Password <span style="color:#dc2626;">*</span></label>
            <input type="password" id="regConfirmPass" name="confirm_password" class="form-control" 
                   placeholder="Re-type password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight:700;">
          Complete Registration
        </button>
      </form>

      <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
        Already have an account? 
        <a href="login.php" style="font-weight:600;">Sign In here</a>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
