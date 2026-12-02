<?php
/**
 * FindIt - Lost & Found Portal
 * Report Lost or Found Item (Page 3)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Report an Item';
require_once __DIR__ . '/includes/header.php';

$errors = [];
$preselected_type = isset($_GET['type']) && in_array($_GET['type'], ['lost', 'found']) ? $_GET['type'] : 'lost';

// Prefill user data if logged in
$logged_user = get_logged_in_user();
$default_name = $logged_user ? $logged_user['name'] : '';
$default_email = $logged_user ? $logged_user['email'] : '';
$default_phone = $logged_user ? ($logged_user['phone'] ?? '') : '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    }

    $type = trim($_POST['type'] ?? 'lost');
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $reporter_name = trim($_POST['reporter_name'] ?? $default_name);
    $reporter_email = trim($_POST['reporter_email'] ?? $default_email);
    $reporter_phone = trim($_POST['reporter_phone'] ?? '');

    // Validation rules
    if (!in_array($type, ['lost', 'found'])) {
        $errors[] = 'Invalid item type selected.';
    }
    if (strlen($title) < 3) {
        $errors[] = 'Item name must be at least 3 characters long.';
    }
    if (empty($category)) {
        $errors[] = 'Please select an item category.';
    }
    if (empty($date)) {
        $errors[] = 'Please select the date the item was lost or found.';
    }
    if (strlen($location) < 3) {
        $errors[] = 'Please specify the exact campus location (at least 3 characters).';
    }
    if (strlen($description) < 10) {
        $errors[] = 'Please provide a detailed description (at least 10 characters).';
    }
    if (empty($reporter_name)) {
        $errors[] = 'Your name is required for contact purposes.';
    }
    if (empty($reporter_email) || !filter_var($reporter_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid contact email is required.';
    }

    // Handle Image Upload
    $image_path = null;
    if (empty($errors)) {
        try {
            $image_path = handle_image_upload('item_image');
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    // Save item if no errors
    if (empty($errors)) {
        $new_item_id = generate_id('itm');
        $item_data = [
            'id' => $new_item_id,
            'title' => $title,
            'type' => $type,
            'category' => $category,
            'description' => $description,
            'location' => $location,
            'date' => $date,
            'image' => $image_path ? $image_path : 'uploads/placeholder.svg',
            'user_id' => $logged_user ? $logged_user['id'] : 'guest',
            'reporter_name' => $reporter_name,
            'reporter_email' => $reporter_email,
            'reporter_phone' => $reporter_phone,
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (save_item($item_data)) {
            set_flash('success', 'Your ' . strtoupper($type) . ' item report has been successfully submitted!');
            header('Location: item-details.php?id=' . urlencode($new_item_id));
            exit;
        } else {
            $errors[] = 'Failed to save item data to file storage. Please try again.';
        }
    }
}
?>

<div class="section" style="padding-top: 2rem;">
  <div class="container container-narrow">

    <!-- Page Title & Guidance -->
    <div style="text-align:center; margin-bottom: 2rem;">
      <h1 class="section-title">Submit a Campus Report</h1>
      <p class="section-subtitle">
        Report an item you misplaced or register an item you found on campus to help return it to its owner.
      </p>
    </div>

    <?php if (!$is_auth): ?>
      <div class="notice-box" style="margin-bottom: 1.5rem;">
        <strong>Campus Tip:</strong> 
        You are submitting as a guest. <a href="login.php" style="text-decoration:underline; font-weight:600;">Log in or Register</a> 
        to view, edit, or delete your reported items anytime from your personal Student Dashboard!
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <div>
          <strong>Please correct the following:</strong>
          <ul style="margin: 6px 0 0 1.25rem; font-size: 0.88rem;">
            <?php foreach ($errors as $err): ?>
              <li><?php echo sanitize($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <button class="alert-close">&times;</button>
      </div>
    <?php endif; ?>

    <!-- Report Form Card -->
    <div class="auth-card" style="box-shadow: var(--shadow-lg);">
      <form action="report.php" method="POST" enctype="multipart/form-data" id="reportItemForm">
        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

        <!-- Select Report Type (Lost vs Found) -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
          <label class="form-label" style="font-size: 0.95rem;">What would you like to report?</label>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 4px;">
            <label style="border: 2px solid var(--border-light); border-radius: var(--radius-md); padding: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer; transition: all 0.2s;" id="labelTypeLost">
              <input type="radio" name="type" value="lost" <?php echo ($preselected_type === 'lost') ? 'checked' : ''; ?> style="accent-color: #dc2626;">
              <div>
                <strong style="color: #dc2626; display: block;">Lost Item</strong>
                <span style="font-size: 0.78rem; color: var(--text-muted);">I lost my own belonging</span>
              </div>
            </label>

            <label style="border: 2px solid var(--border-light); border-radius: var(--radius-md); padding: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer; transition: all 0.2s;" id="labelTypeFound">
              <input type="radio" name="type" value="found" <?php echo ($preselected_type === 'found') ? 'checked' : ''; ?> style="accent-color: #0284c7;">
              <div>
                <strong style="color: #0284c7; display: block;">Found Item</strong>
                <span style="font-size: 0.78rem; color: var(--text-muted);">I discovered an unattended item</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Item Name -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label" for="itemName">Item Name / Title <span style="color:#dc2626;">*</span></label>
          <input type="text" id="itemName" name="title" class="form-control" 
                 placeholder="e.g. Casio Scientific Calculator, Dell Laptop Charger, Blue Titan Watch" 
                 value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ''; ?>" required>
          <span style="font-size:0.75rem; color:var(--text-muted);">Be clear and specific so others can recognize it quickly.</span>
        </div>

        <!-- Category & Date (2 columns) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
          <div class="form-group">
            <label class="form-label" for="itemCategory">Category <span style="color:#dc2626;">*</span></label>
            <select id="itemCategory" name="category" class="form-control" required>
              <option value="">-- Choose Category --</option>
              <option value="Electronics" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Electronics') ? 'selected' : ''; ?>>Electronics & Gadgets</option>
              <option value="Documents" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Documents') ? 'selected' : ''; ?>>Documents & IDs</option>
              <option value="Books" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Books') ? 'selected' : ''; ?>>Books & Courseware</option>
              <option value="Accessories" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Accessories') ? 'selected' : ''; ?>>Accessories, Bags & Keys</option>
              <option value="Others" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Others') ? 'selected' : ''; ?>>Other Campus Items</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="itemDate">Date (Lost/Found) <span style="color:#dc2626;">*</span></label>
            <input type="date" id="itemDate" name="date" class="form-control" 
                   max="<?php echo date('Y-m-d'); ?>"
                   value="<?php echo isset($_POST['date']) ? sanitize($_POST['date']) : date('Y-m-d'); ?>" required>
          </div>
        </div>

        <!-- Campus Location -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label" for="itemLocation">Campus Location <span style="color:#dc2626;">*</span></label>
          <input type="text" id="itemLocation" name="location" class="form-control" 
                 placeholder="e.g. Central Library 2nd Floor, Room 302, Cafeteria Table 5, Sports Ground" 
                 value="<?php echo isset($_POST['location']) ? sanitize($_POST['location']) : ''; ?>" required>
        </div>

        <!-- Item Description -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label" for="itemDescription">Detailed Description <span style="color:#dc2626;">*</span></label>
          <textarea id="itemDescription" name="description" class="form-control" rows="4" 
                    placeholder="Describe brand, color, approximate condition, and identifying features..." required><?php echo isset($_POST['description']) ? sanitize($_POST['description']) : ''; ?></textarea>
          <span style="font-size:0.75rem; color:var(--text-muted);">
            Tip: For found items, hold back private identifying secrets (like secret codes or exact contents) so the owner can prove ownership.
          </span>
        </div>

        <!-- Photo Upload & Preview -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
          <label class="form-label" for="itemImageInput">Item Photo (Optional)</label>
          <input type="file" id="itemImageInput" name="item_image" class="form-control" accept="image/jpeg,image/png,image/webp">
          <span style="font-size:0.75rem; color:var(--text-muted);">Supported formats: JPG, PNG, WebP (Max 5MB).</span>

          <!-- Image Preview Container -->
          <div id="imagePreviewContainer" style="display:none; margin-top:12px; position:relative; width:160px; height:120px; border-radius:8px; overflow:hidden; border:1px solid var(--border-light);">
            <img id="imagePreview" src="" alt="Upload Preview" style="width:100%; height:100%; object-fit:cover;">
            <button type="button" id="removeImageBtn" style="position:absolute; top:4px; right:4px; background:rgba(220,38,38,0.85); color:white; border:none; border-radius:50%; width:22px; height:22px; cursor:pointer; font-weight:bold; font-size:12px;">&times;</button>
          </div>
        </div>

        <!-- Contact Information Section -->
        <div style="background-color: var(--bg-muted); padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.75rem;">
          <h4 style="font-size: 0.95rem; margin-bottom: 0.75rem; color: var(--text-primary); display: flex; align-items: center; gap: 6px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            Reporter Contact Details
          </h4>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
              <label class="form-label" for="reporterName">Your Name <span style="color:#dc2626;">*</span></label>
              <input type="text" id="reporterName" name="reporter_name" class="form-control" 
                     value="<?php echo isset($_POST['reporter_name']) ? sanitize($_POST['reporter_name']) : sanitize($default_name); ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="reporterEmail">Contact Email <span style="color:#dc2626;">*</span></label>
              <input type="email" id="reporterEmail" name="reporter_email" class="form-control" 
                     value="<?php echo isset($_POST['reporter_email']) ? sanitize($_POST['reporter_email']) : sanitize($default_email); ?>" required>
            </div>
          </div>

          <div class="form-group" style="margin-top: 0.75rem;">
            <label class="form-label" for="reporterPhone">Phone / WhatsApp Number (Optional)</label>
            <input type="text" id="reporterPhone" name="reporter_phone" class="form-control" 
                   placeholder="e.g. +91 98765 43210"
                   value="<?php echo isset($_POST['reporter_phone']) ? sanitize($_POST['reporter_phone']) : sanitize($default_phone); ?>">
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight:700;">
          Submit Report
        </button>
      </form>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
