<?php
/**
 * FindIt - Lost & Found Portal
 * User Dashboard (Page 4)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'My Student Dashboard';
require_once __DIR__ . '/includes/header.php';

// Route protection: requires authentication
require_login();
$user = get_logged_in_user();

// Handle Item Deletion (only owner can delete their own item)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_item') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Security check failed. Please refresh and try again.');
        header('Location: dashboard.php');
        exit;
    }

    $item_id = $_POST['item_id'] ?? '';
    $item = get_item_by_id($item_id);

    if ($item && (($item['user_id'] ?? '') === $user['id'] || is_admin())) {
        if (delete_item($item_id)) {
            set_flash('success', 'Your item report was successfully deleted.');
        } else {
            set_flash('danger', 'Failed to delete the report. Please try again.');
        }
    } else {
        set_flash('danger', 'Unauthorized action: You can only delete your own listings.');
    }
    header('Location: dashboard.php');
    exit;
}

// Fetch user's submitted items
$my_items = get_items_by_user($user['id']);
$total_reports = count($my_items);
$active_reports = 0;
$returned_reports = 0;

foreach ($my_items as $itm) {
    if (($itm['status'] ?? '') === 'returned') {
        $returned_reports++;
    } else {
        $active_reports++;
    }
}

// Fetch user's filed claims
$my_claims = get_claims_by_claimant($user['id']);
$total_claims = count($my_claims);
?>

<div class="section" style="padding-top: 2rem;">
  <div class="container">

    <!-- User Profile Header Banner -->
    <div class="dashboard-header">
      <div class="dashboard-user-info">
        <div class="dashboard-avatar">
          <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
        </div>
        <div>
          <h1 class="user-name-title"><?php echo sanitize($user['name']); ?></h1>
          <div class="user-meta-sub">
            <span><?php echo sanitize($user['email']); ?></span>
            <?php if (!empty($user['roll_no'])): ?>
              &bull; <span>Roll No: <?php echo sanitize($user['roll_no']); ?></span>
            <?php endif; ?>
            <?php if (!empty($user['department'])): ?>
              &bull; <span><?php echo sanitize($user['department']); ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div style="display:flex; gap:10px;">
        <a href="report.php?type=lost" class="btn btn-danger btn-sm">+ Report Lost</a>
        <a href="report.php?type=found" class="btn btn-primary btn-sm">+ Report Found</a>
      </div>
    </div>

    <!-- Personal Metrics Grid -->
    <div class="stats-grid" style="margin-bottom: 2rem; background:white; padding:1.25rem; border-radius:var(--radius-lg); border:1px solid var(--border-light);">
      <div class="stat-item">
        <div class="stat-number"><?php echo $total_reports; ?></div>
        <div class="stat-label">Total Reports Submitted</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:var(--blue-primary);"><?php echo $active_reports; ?></div>
        <div class="stat-label">Active Listings</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#16a34a;"><?php echo $returned_reports; ?></div>
        <div class="stat-label">Reunited / Returned</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#92400e;"><?php echo $total_claims; ?></div>
        <div class="stat-label">Claims Filed</div>
      </div>
    </div>

    <!-- Tabbed Content: My Reports & My Claims -->
    <div class="tabs-wrapper">
      <div class="tabs-nav">
        <button type="button" class="tab-btn active" data-tab="tab-reports">
          My Reported Items (<?php echo $total_reports; ?>)
        </button>
        <button type="button" class="tab-btn" data-tab="tab-claims">
          My Submitted Claims (<?php echo $total_claims; ?>)
        </button>
      </div>

      <!-- Tab 1: My Reported Items -->
      <div class="tab-pane" id="tab-reports" style="display: block;">
        <?php if (empty($my_items)): ?>
          <div class="empty-state">
            <h2 class="empty-title">You haven't reported any items yet</h2>
            <p class="empty-desc">Have you misplaced something or discovered an item on campus? Submit a report now.</p>
            <div style="display:flex; gap:12px; justify-content:center;">
              <a href="report.php?type=lost" class="btn btn-danger btn-sm">Report Lost</a>
              <a href="report.php?type=found" class="btn btn-primary btn-sm">Report Found</a>
            </div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Item</th>
                  <th>Type</th>
                  <th>Category</th>
                  <th>Campus Location</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($my_items as $itm): ?>
                  <tr>
                    <td>
                      <div style="display:flex; align-items:center; gap:10px;">
                        <img src="<?php echo sanitize($itm['image'] ?? 'uploads/placeholder.svg'); ?>" 
                             alt="<?php echo sanitize($itm['title']); ?>" 
                             style="width:44px; height:44px; object-fit:cover; border-radius:6px; border:1px solid var(--border-light);">
                        <div>
                          <strong><?php echo sanitize($itm['title']); ?></strong>
                          <div style="font-size:0.75rem; color:var(--text-muted);">ID: <?php echo sanitize($itm['id']); ?></div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="item-type-badge <?php echo ($itm['type'] === 'lost') ? 'badge-lost' : 'badge-found'; ?>" style="position:static;">
                        <?php echo strtoupper(sanitize($itm['type'])); ?>
                      </span>
                    </td>
                    <td><?php echo sanitize($itm['category']); ?></td>
                    <td><?php echo sanitize($itm['location']); ?></td>
                    <td><?php echo format_date($itm['date']); ?></td>
                    <td>
                      <?php if (($itm['status'] ?? '') === 'returned'): ?>
                        <span class="item-status-badge status-returned" style="position:static;">Returned</span>
                      <?php else: ?>
                        <span class="item-status-badge status-active" style="position:static;">Active</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="table-actions">
                        <a href="item-details.php?id=<?php echo urlencode($itm['id']); ?>" class="btn btn-secondary btn-sm" title="View details">
                          View
                        </a>

                        <!-- Delete Button (Only creator can delete) -->
                        <form action="dashboard.php" method="POST" class="form-delete-confirm" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                          <input type="hidden" name="action" value="delete_item">
                          <input type="hidden" name="item_id" value="<?php echo sanitize($itm['id']); ?>">
                          <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete listing">
                            Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Tab 2: My Submitted Claims -->
      <div class="tab-pane" id="tab-claims" style="display: none;">
        <?php if (empty($my_claims)): ?>
          <div class="empty-state">
            <h2 class="empty-title">No claims submitted yet</h2>
            <p class="empty-desc">When you spot your missing belonging in the Found Items catalog, submit a claim to recover it.</p>
            <a href="browse.php?type=found" class="btn btn-primary btn-sm">Browse Found Items</a>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Target Item</th>
                  <th>Identifying Proof Provided</th>
                  <th>Submitted Date</th>
                  <th>Review Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($my_claims as $clm): ?>
                  <tr>
                    <td>
                      <strong><?php echo sanitize($clm['item_title'] ?? 'Item'); ?></strong>
                      <div style="font-size:0.75rem; color:var(--text-muted);">Claim ID: <?php echo sanitize($clm['id']); ?></div>
                    </td>
                    <td style="max-width:320px;">
                      <div style="font-size:0.85rem; color:var(--text-secondary); background:#f8fafc; padding:6px 10px; border-radius:6px; border:1px solid var(--border-light);">
                        <?php echo nl2br(sanitize($clm['proof_description'])); ?>
                      </div>
                    </td>
                    <td><?php echo format_date($clm['created_at']); ?></td>
                    <td>
                      <?php if ($clm['status'] === 'approved'): ?>
                        <span class="item-status-badge status-returned" style="position:static;">Approved &check;</span>
                      <?php elseif ($clm['status'] === 'rejected'): ?>
                        <span class="item-status-badge" style="position:static; background:#fee2e2; color:#991b1b; border:1px solid #fca5a5;">Declined</span>
                      <?php else: ?>
                        <span class="item-status-badge status-pending" style="position:static;">Pending Review</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a href="item-details.php?id=<?php echo urlencode($clm['item_id']); ?>" class="btn btn-secondary btn-sm">
                        View Item &rarr;
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
