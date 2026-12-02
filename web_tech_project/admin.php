<?php
/**
 * FindIt - Lost & Found Portal
 * Admin Moderation Dashboard (Page 5)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Administration & Moderation';
require_once __DIR__ . '/includes/header.php';

// Route protection: requires admin role
require_admin();

// Fetch metrics & data
$stats = get_portal_stats();
$all_items = get_all_items();
$all_claims = get_all_claims();
$all_users = read_json('users.json');

// Handle Admin Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Security check failed. Please try again.');
        header('Location: admin.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    // Action 1: Delete Item (Admin moderation)
    if ($action === 'admin_delete_item') {
        $item_id = $_POST['item_id'] ?? '';
        if (delete_item($item_id)) {
            set_flash('success', 'Listing [' . sanitize($item_id) . '] was permanently removed by administrator.');
        } else {
            set_flash('danger', 'Failed to remove listing.');
        }
        header('Location: admin.php');
        exit;
    }

    // Action 2: Mark Item as Returned directly
    if ($action === 'mark_returned') {
        $item_id = $_POST['item_id'] ?? '';
        if (update_item($item_id, ['status' => 'returned'])) {
            set_flash('success', 'Item [' . sanitize($item_id) . '] has been marked as RETURNED.');
        } else {
            set_flash('danger', 'Failed to update item status.');
        }
        header('Location: admin.php');
        exit;
    }

    // Action 3: Review Claim
    if ($action === 'admin_review_claim') {
        $claim_id = $_POST['claim_id'] ?? '';
        $decision = $_POST['decision'] ?? '';
        if (in_array($decision, ['approved', 'rejected'])) {
            if (update_claim_status($claim_id, $decision)) {
                set_flash('success', 'Claim status updated to ' . strtoupper($decision) . '.');
            } else {
                set_flash('danger', 'Failed to update claim status.');
            }
        }
        header('Location: admin.php');
        exit;
    }
}
?>

<div class="section" style="padding-top: 2rem;">
  <div class="container container-wide">

    <!-- Admin Header -->
    <div class="dashboard-header" style="border-left: 5px solid #dc2626;">
      <div>
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
          <span style="background:#dc2626; color:white; font-size:11px; padding:3px 8px; border-radius:4px; font-weight:800; letter-spacing:0.5px;">ADMIN CONSOLE</span>
          <h1 class="user-name-title" style="margin:0;">Campus Security &amp; Portal Moderation</h1>
        </div>
        <p class="user-meta-sub">
          Manage campus lost &amp; found listings, moderate student claims, and audit platform activity.
        </p>
      </div>

      <div>
        <a href="report.php" class="btn btn-primary btn-sm">+ Add Official Notice</a>
      </div>
    </div>

    <!-- Campus-Wide Stat Cards -->
    <div class="stats-grid" style="margin-bottom: 2rem; background:white; padding:1.5rem; border-radius:var(--radius-lg); border:1px solid var(--border-light);">
      <div class="stat-item">
        <div class="stat-number"><?php echo (int)$stats['total_items']; ?></div>
        <div class="stat-label">Total Listings</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#0284c7;"><?php echo (int)$stats['total_found']; ?></div>
        <div class="stat-label">Found Belongings</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#dc2626;"><?php echo (int)$stats['total_lost']; ?></div>
        <div class="stat-label">Lost Reports</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#16a34a;"><?php echo (int)$stats['total_returned']; ?></div>
        <div class="stat-label">Returned Items</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#92400e;"><?php echo (int)$stats['total_claims']; ?></div>
        <div class="stat-label">Total Claims</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:var(--navy-primary);"><?php echo (int)$stats['total_users']; ?></div>
        <div class="stat-label">Registered Accounts</div>
      </div>
    </div>

    <!-- Admin Tabs -->
    <div class="tabs-wrapper">
      <div class="tabs-nav">
        <button type="button" class="tab-btn active" data-tab="tab-all-items">
          All Reported Items (<?php echo count($all_items); ?>)
        </button>
        <button type="button" class="tab-btn" data-tab="tab-all-claims">
          All Claim Requests (<?php echo count($all_claims); ?>)
        </button>
        <button type="button" class="tab-btn" data-tab="tab-all-users">
          Registered Users (<?php echo count($all_users); ?>)
        </button>
      </div>

      <!-- Tab 1: All Items Moderation -->
      <div class="tab-pane" id="tab-all-items" style="display: block;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Item Details</th>
                <th>Type</th>
                <th>Category</th>
                <th>Location</th>
                <th>Date</th>
                <th>Reporter</th>
                <th>Status</th>
                <th>Moderation Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($all_items as $itm): ?>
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
                  <td><?php echo sanitize($itm['category'] ?? 'General'); ?></td>
                  <td><?php echo sanitize($itm['location']); ?></td>
                  <td><?php echo format_date($itm['date']); ?></td>
                  <td>
                    <div style="font-size:0.88rem;"><?php echo sanitize($itm['reporter_name']); ?></div>
                    <div style="font-size:0.75rem; color:var(--text-muted);"><?php echo sanitize($itm['reporter_email']); ?></div>
                  </td>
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

                      <?php if (($itm['status'] ?? '') !== 'returned'): ?>
                        <form action="admin.php" method="POST" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                          <input type="hidden" name="action" value="mark_returned">
                          <input type="hidden" name="item_id" value="<?php echo sanitize($itm['id']); ?>">
                          <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Mark this item as RETURNED?');" title="Mark Returned">
                            &check; Returned
                          </button>
                        </form>
                      <?php endif; ?>

                      <!-- Delete Listing -->
                      <form action="admin.php" method="POST" class="form-delete-confirm" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                        <input type="hidden" name="action" value="admin_delete_item">
                        <input type="hidden" name="item_id" value="<?php echo sanitize($itm['id']); ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Permanently delete item">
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
      </div>

      <!-- Tab 2: All Claim Requests -->
      <div class="tab-pane" id="tab-all-claims" style="display: none;">
        <?php if (empty($all_claims)): ?>
          <div class="empty-state">
            <h2 class="empty-title">No claims found in system</h2>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Claim ID</th>
                  <th>Target Item</th>
                  <th>Claimant Name &amp; Contact</th>
                  <th>Proof Description</th>
                  <th>Submitted At</th>
                  <th>Current Status</th>
                  <th>Admin Decision</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($all_claims as $clm): ?>
                  <tr>
                    <td><code><?php echo sanitize($clm['id']); ?></code></td>
                    <td>
                      <a href="item-details.php?id=<?php echo urlencode($clm['item_id']); ?>" style="font-weight:600;">
                        <?php echo sanitize($clm['item_title'] ?? $clm['item_id']); ?>
                      </a>
                    </td>
                    <td>
                      <strong><?php echo sanitize($clm['claimant_name']); ?></strong>
                      <div style="font-size:0.8rem; color:var(--text-muted);"><?php echo sanitize($clm['claimant_email']); ?></div>
                      <div style="font-size:0.8rem; color:var(--text-muted);"><?php echo sanitize($clm['claimant_phone'] ?? ''); ?></div>
                    </td>
                    <td style="max-width:320px;">
                      <div style="background:#f8fafc; padding:8px 10px; border-radius:6px; font-size:0.85rem; border:1px solid var(--border-light);">
                        <?php echo nl2br(sanitize($clm['proof_description'])); ?>
                      </div>
                    </td>
                    <td><?php echo format_date($clm['created_at']); ?></td>
                    <td>
                      <?php if ($clm['status'] === 'approved'): ?>
                        <span class="item-status-badge status-returned" style="position:static;">Approved</span>
                      <?php elseif ($clm['status'] === 'rejected'): ?>
                        <span class="item-status-badge" style="position:static; background:#fee2e2; color:#991b1b; border:1px solid #fca5a5;">Declined</span>
                      <?php else: ?>
                        <span class="item-status-badge status-pending" style="position:static;">Pending</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <form action="admin.php" method="POST" style="display:inline-flex; gap:6px;">
                        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                        <input type="hidden" name="action" value="admin_review_claim">
                        <input type="hidden" name="claim_id" value="<?php echo sanitize($clm['id']); ?>">
                        
                        <?php if ($clm['status'] !== 'approved'): ?>
                          <button type="submit" name="decision" value="approved" class="btn btn-success btn-sm" onclick="return confirm('Approve claim and mark item as Returned?');">
                            &check; Approve
                          </button>
                        <?php endif; ?>

                        <?php if ($clm['status'] !== 'rejected'): ?>
                          <button type="submit" name="decision" value="rejected" class="btn btn-outline-danger btn-sm" onclick="return confirm('Decline this claim?');">
                            &times; Decline
                          </button>
                        <?php endif; ?>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Tab 3: Registered Users Directory -->
      <div class="tab-pane" id="tab-all-users" style="display: none;">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Roll No</th>
                <th>Department</th>
                <th>Account Role</th>
                <th>Joined Date</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($all_users as $u): ?>
                <tr>
                  <td><code><?php echo sanitize($u['id']); ?></code></td>
                  <td><strong><?php echo sanitize($u['name']); ?></strong></td>
                  <td><?php echo sanitize($u['email']); ?></td>
                  <td><?php echo sanitize($u['roll_no'] ?? 'N/A'); ?></td>
                  <td><?php echo sanitize($u['department'] ?? 'General'); ?></td>
                  <td>
                    <?php if (($u['role'] ?? '') === 'admin'): ?>
                      <span style="background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 8px; border-radius:4px; font-weight:700;">ADMIN</span>
                    <?php else: ?>
                      <span style="background:#e0f2fe; color:#075985; font-size:11px; padding:3px 8px; border-radius:4px; font-weight:700;">STUDENT</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo format_date($u['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
