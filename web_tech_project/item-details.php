<?php
/**
 * FindIt - Lost & Found Portal
 * Item Details & Claim Verification (Page 4)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Item Details';
require_once __DIR__ . '/includes/header.php';

$item_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$item = get_item_by_id($item_id);

if (!$item) {
    set_flash('danger', 'The requested item could not be found.');
    header('Location: browse.php');
    exit;
}

$current_user = get_logged_in_user();
$is_reporter = $current_user && (($item['user_id'] ?? '') === $current_user['id'] || (strtolower($item['reporter_email'] ?? '') === strtolower($current_user['email'])));
$can_manage_claims = $is_reporter || is_admin();

// Fetch claims for this item
$item_claims = get_claims_by_item($item['id']);

// Check if current user has already submitted a claim on this item
$user_has_claimed = false;
if ($current_user) {
    foreach ($item_claims as $c) {
        if (($c['claimant_id'] ?? '') === $current_user['id']) {
            $user_has_claimed = true;
            break;
        }
    }
}

// Handle Form Submissions (Claim submission OR Claim approval/rejection)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Security verification failed. Please try again.');
        header('Location: item-details.php?id=' . urlencode($item_id));
        exit;
    }

    $action = $_POST['action'] ?? '';

    // Action 1: Submit Claim
    if ($action === 'submit_claim') {
        require_login();
        $proof_desc = trim($_POST['proof_description'] ?? '');
        $claimant_phone = trim($_POST['claimant_phone'] ?? '');

        if (strlen($proof_desc) < 15) {
            set_flash('danger', 'Please provide detailed identifying proof (at least 15 characters) so your ownership can be verified.');
            header('Location: item-details.php?id=' . urlencode($item_id));
            exit;
        }

        $new_claim = [
            'id' => generate_id('clm'),
            'item_id' => $item['id'],
            'item_title' => $item['title'],
            'claimant_id' => $current_user['id'],
            'claimant_name' => $current_user['name'],
            'claimant_email' => $current_user['email'],
            'claimant_phone' => $claimant_phone,
            'proof_description' => $proof_desc,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'reviewed_at' => null
        ];

        if (save_claim($new_claim)) {
            set_flash('success', 'Your claim request has been submitted successfully! The finder and administrator have been notified for review.');
            header('Location: item-details.php?id=' . urlencode($item_id));
            exit;
        } else {
            set_flash('danger', 'Failed to save claim request. Please try again.');
        }
    }

    // Action 2: Review Claim (Reporter or Admin)
    if ($action === 'review_claim' && $can_manage_claims) {
        $claim_id = $_POST['claim_id'] ?? '';
        $decision = $_POST['decision'] ?? '';

        if (in_array($decision, ['approved', 'rejected'])) {
            if (update_claim_status($claim_id, $decision)) {
                if ($decision === 'approved') {
                    set_flash('success', 'Claim approved! The item has been marked as RETURNED to the claimant.');
                } else {
                    set_flash('info', 'Claim has been marked as rejected.');
                }
                header('Location: item-details.php?id=' . urlencode($item_id));
                exit;
            } else {
                set_flash('danger', 'Failed to update claim status.');
            }
        }
    }
}
?>

<div class="section" style="padding-top: 2rem;">
  <div class="container">

    <!-- Breadcrumb -->
    <div style="margin-bottom: 1.25rem; font-size: 0.88rem; color: var(--text-muted);">
      <a href="index.php">Home</a> &rsaquo; 
      <a href="browse.php">Browse</a> &rsaquo; 
      <a href="browse.php?category=<?php echo urlencode($item['category'] ?? ''); ?>"><?php echo sanitize($item['category'] ?? 'Item'); ?></a> &rsaquo; 
      <span><?php echo sanitize($item['title']); ?></span>
    </div>

    <!-- Main Item Layout -->
    <div class="item-detail-layout">
      
      <!-- Left: Item Photo -->
      <div class="detail-img-box">
        <?php 
        $img_src = !empty($item['image']) ? $item['image'] : 'uploads/placeholder.svg';
        ?>
        <img src="<?php echo sanitize($img_src); ?>" alt="<?php echo sanitize($item['title']); ?>">
      </div>

      <!-- Right: Item Metadata & Actions -->
      <div class="detail-info">
        <div class="detail-badges">
          <!-- Type Badge -->
          <span class="item-type-badge <?php echo ($item['type'] === 'lost') ? 'badge-lost' : 'badge-found'; ?>" style="position:static;">
            <?php echo strtoupper(sanitize($item['type'])); ?> ITEM
          </span>

          <!-- Status Badge -->
          <?php if (($item['status'] ?? '') === 'returned'): ?>
            <span class="item-status-badge status-returned" style="position:static;">Item Returned</span>
          <?php else: ?>
            <span class="item-status-badge status-active" style="position:static;">Active Listing</span>
          <?php endif; ?>
        </div>

        <h1 class="detail-title"><?php echo sanitize($item['title']); ?></h1>

        <!-- Metadata Grid -->
        <div class="detail-meta-list">
          <div class="meta-entry">
            <span class="meta-label">Category</span>
            <span class="meta-val"><?php echo sanitize($item['category'] ?? 'General'); ?></span>
          </div>
          <div class="meta-entry">
            <span class="meta-label">Campus Location</span>
            <span class="meta-val"><?php echo sanitize($item['location']); ?></span>
          </div>
          <div class="meta-entry">
            <span class="meta-label">Date (Lost/Found)</span>
            <span class="meta-val"><?php echo format_date($item['date']); ?></span>
          </div>
          <div class="meta-entry">
            <span class="meta-label">Reported On</span>
            <span class="meta-val"><?php echo format_date($item['created_at'] ?? $item['date']); ?></span>
          </div>
        </div>

        <!-- Description Box -->
        <div class="detail-desc-box">
          <h3>Item Description</h3>
          <p><?php echo nl2br(sanitize($item['description'])); ?></p>
        </div>

        <!-- Privacy & Claim Guidance Notice -->
        <?php if ($item['type'] === 'found' && ($item['status'] ?? '') !== 'returned'): ?>
          <div class="notice-box">
            <strong>Claiming Ownership:</strong>
            To protect students from false claims, the finder will verify unique identifying marks (such as scratch marks, specific stickers, or private contents) before releasing this item.
          </div>
        <?php elseif (($item['status'] ?? '') === 'returned'): ?>
          <div class="alert alert-success" style="margin-bottom: 1.5rem;">
            <strong>Reunited!</strong> This item has been successfully verified and returned to its owner.
          </div>
        <?php endif; ?>

        <!-- Reporter Contact Information -->
        <div style="background: var(--bg-muted); padding: 1rem 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.9rem;">
          <h4 style="font-size: 0.95rem; margin-bottom: 6px; color: var(--navy-primary);">Reported By</h4>
          <div><strong><?php echo sanitize($item['reporter_name']); ?></strong></div>
          <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 2px;">
            Email: <a href="mailto:<?php echo sanitize($item['reporter_email']); ?>"><?php echo sanitize($item['reporter_email']); ?></a>
            <?php if (!empty($item['reporter_phone'])): ?>
              &bull; Phone: <?php echo sanitize($item['reporter_phone']); ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Action Panel -->
        <div class="claim-actions-panel">
          <?php if (($item['status'] ?? '') === 'returned'): ?>
            <button class="btn btn-secondary" disabled>Item Already Returned</button>
          
          <?php elseif ($item['type'] === 'found'): ?>
            <?php if (!$is_auth): ?>
              <a href="login.php" class="btn btn-primary btn-lg">
                Log In to Claim This Item
              </a>
            <?php elseif ($is_reporter): ?>
              <div style="font-size: 0.88rem; color: var(--text-muted); font-style: italic;">
                You reported this found item. See claimant submissions below.
              </div>
            <?php elseif ($user_has_claimed): ?>
              <button class="btn btn-secondary btn-lg" disabled style="background:#fef3c7; color:#92400e; border-color:#fcd34d;">
                &check; Claim Submitted (Pending Review)
              </button>
            <?php else: ?>
              <button class="btn btn-primary btn-lg" id="openClaimBtn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Claim This Item
              </button>
            <?php endif; ?>

          <?php else: /* Lost Item */ ?>
            <?php if (!$is_reporter && $is_auth): ?>
              <a href="mailto:<?php echo sanitize($item['reporter_email']); ?>?subject=Regarding your lost item: <?php echo rawurlencode($item['title']); ?>" class="btn btn-navy btn-lg">
                Contact Owner
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <a href="browse.php" class="btn btn-secondary btn-lg">
            &larr; Back to Listings
          </a>
        </div>

      </div>
    </div>

    <!-- Claim Submissions Management Section (Visible to Reporter & Admin) -->
    <?php if ($can_manage_claims && $item['type'] === 'found'): ?>
      <div style="margin-top: 3rem;">
        <div class="section-header">
          <div>
            <h2 class="section-title">Submitted Claim Requests (<?php echo count($item_claims); ?>)</h2>
            <p class="section-subtitle">Review verification proofs submitted by students claiming this item</p>
          </div>
        </div>

        <?php if (empty($item_claims)): ?>
          <div class="empty-state" style="padding: 2.5rem 1rem;">
            <p class="empty-desc">No claim requests have been filed for this item yet.</p>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Claimant Name</th>
                  <th>Contact Info</th>
                  <th>Identifying Proof / Description</th>
                  <th>Submitted At</th>
                  <th>Status</th>
                  <th>Verification Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($item_claims as $claim): ?>
                  <tr>
                    <td>
                      <strong><?php echo sanitize($claim['claimant_name']); ?></strong>
                    </td>
                    <td>
                      <div><?php echo sanitize($claim['claimant_email']); ?></div>
                      <div style="font-size:0.8rem; color:var(--text-muted);"><?php echo sanitize($claim['claimant_phone'] ?? 'No phone'); ?></div>
                    </td>
                    <td style="max-width: 300px;">
                      <div style="background:#f8fafc; padding:8px 12px; border-radius:6px; border:1px solid var(--border-light); font-size:0.88rem;">
                        <?php echo nl2br(sanitize($claim['proof_description'])); ?>
                      </div>
                    </td>
                    <td>
                      <?php echo format_date($claim['created_at']); ?>
                    </td>
                    <td>
                      <?php if ($claim['status'] === 'approved'): ?>
                        <span class="item-status-badge status-returned" style="position:static;">Approved</span>
                      <?php elseif ($claim['status'] === 'rejected'): ?>
                        <span class="item-status-badge" style="position:static; background:#fee2e2; color:#991b1b; border:1px solid #fca5a5;">Declined</span>
                      <?php else: ?>
                        <span class="item-status-badge status-pending" style="position:static;">Pending Review</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($claim['status'] === 'pending' && ($item['status'] ?? '') !== 'returned'): ?>
                        <form action="item-details.php?id=<?php echo urlencode($item['id']); ?>" method="POST" style="display:inline-flex; gap:6px;">
                          <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                          <input type="hidden" name="action" value="review_claim">
                          <input type="hidden" name="claim_id" value="<?php echo sanitize($claim['id']); ?>">
                          
                          <button type="submit" name="decision" value="approved" class="btn btn-success btn-sm" onclick="return confirm('Approve this claim and mark item as RETURNED?');">
                            &check; Accept
                          </button>
                          <button type="submit" name="decision" value="rejected" class="btn btn-outline-danger btn-sm" onclick="return confirm('Decline this claim?');">
                            &times; Decline
                          </button>
                        </form>
                      <?php else: ?>
                        <span style="font-size:0.85rem; color:var(--text-muted);">Reviewed</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

  </div>
</div>

<!-- Modal: Claim Verification Form -->
<?php if ($item['type'] === 'found' && ($item['status'] ?? '') !== 'returned' && $is_auth && !$is_reporter): ?>
  <div class="modal-backdrop" id="claimModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">Claim This Item</h3>
        <button class="modal-close close-claim-modal">&times;</button>
      </div>

      <form action="item-details.php?id=<?php echo urlencode($item['id']); ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
        <input type="hidden" name="action" value="submit_claim">

        <div class="modal-body">
          <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
            You are claiming: <strong><?php echo sanitize($item['title']); ?></strong>. 
            To prevent fraud, please provide specific private details that confirm you are the true owner.
          </p>

          <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="proofDescription">
              Detailed Identifying Proof <span style="color:#dc2626;">*</span>
            </label>
            <textarea id="proofDescription" name="proof_description" class="form-control" rows="4" 
                      placeholder="e.g. Serial number, specific wallpaper on phone, contents inside wallet, scratches or markings..." required></textarea>
            <span style="font-size:0.75rem; color:var(--text-muted);">This proof will only be visible to the finder and campus security admin.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="claimantPhone">Your Contact Phone / WhatsApp <span style="color:#dc2626;">*</span></label>
            <input type="text" id="claimantPhone" name="claimant_phone" class="form-control" 
                   placeholder="e.g. +91 98765 43210" 
                   value="<?php echo sanitize($current_user['phone'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary close-claim-modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Submit Claim Request</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
