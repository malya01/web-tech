<?php
/**
 * FindIt - Lost & Found Portal
 * Home Page (Page 1)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'FindIt – College Lost & Found Portal';
require_once __DIR__ . '/includes/header.php';

// Fetch portal statistics
$stats = get_portal_stats();

// Fetch 4 most recent items
$all_items = get_all_items();
$recent_items = array_slice($all_items, 0, 4);

// Categories definitions
$categories = [
    [
        'name' => 'Electronics',
        'icon' => '<svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>',
        'desc' => 'Laptops, chargers, calculators, earphones'
    ],
    [
        'name' => 'Documents',
        'icon' => '<svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
        'desc' => 'College ID cards, licenses, certificates'
    ],
    [
        'name' => 'Books',
        'icon' => '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
        'desc' => 'Textbooks, lab manuals, notebooks'
    ],
    [
        'name' => 'Accessories',
        'icon' => '<svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
        'desc' => 'Wallets, keys, watches, backpacks'
    ],
    [
        'name' => 'Others',
        'icon' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>',
        'desc' => 'Umbrellas, sports gear, clothing'
    ]
];
?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container hero-content">
    <div class="hero-badge">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
      Official Campus Lost &amp; Found System
    </div>
    
    <h1 class="hero-title">
      Lost Something? <span>Let's Find It.</span>
    </h1>
    
    <p class="hero-desc">
      A fast, secure, and centralized portal for students, faculty, and campus staff to report missing items, register found belongings, and claim what is rightfully theirs.
    </p>

    <!-- Search Bar -->
    <form action="browse.php" method="GET" class="hero-search-box">
      <input type="text" name="search" placeholder="Search by item name, category, or location (e.g. 'ID Card', 'Library')..." required>
      <button type="submit" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        Search
      </button>
    </form>

    <!-- Prominent Action Buttons -->
    <div class="hero-actions">
      <a href="report.php?type=lost" class="btn btn-danger btn-lg" style="box-shadow: 0 4px 14px rgba(220, 38, 38, 0.4);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        Report Lost Item
      </a>
      <a href="report.php?type=found" class="btn btn-primary btn-lg" style="background:#0284c7; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.4);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        Report Found Item
      </a>
      <a href="browse.php" class="btn btn-secondary btn-lg">
        Browse All Listings
      </a>
    </div>
  </div>
</section>

<!-- Live Campus Statistics Counter Strip -->
<div class="stats-strip">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-number"><?php echo (int)$stats['total_items']; ?></div>
        <div class="stat-label">Total Items Reported</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#dc2626;"><?php echo (int)$stats['total_lost']; ?></div>
        <div class="stat-label">Lost Items</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#0284c7;"><?php echo (int)$stats['total_found']; ?></div>
        <div class="stat-label">Found Items</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" style="color:#16a34a;"><?php echo (int)$stats['total_returned']; ?></div>
        <div class="stat-label">Reunited with Owners</div>
      </div>
    </div>
  </div>
</div>

<!-- Category Quick Filter Section -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Explore by Category</h2>
        <p class="section-subtitle">Quickly filter campus listings by common item types</p>
      </div>
      <a href="browse.php" class="btn btn-secondary btn-sm">View All Categories &rarr;</a>
    </div>

    <div class="category-grid">
      <?php foreach ($categories as $cat): ?>
        <a href="browse.php?category=<?php echo urlencode($cat['name']); ?>" class="category-card">
          <div class="category-icon">
            <?php echo $cat['icon']; ?>
          </div>
          <div class="category-name"><?php echo sanitize($cat['name']); ?></div>
          <span style="font-size:0.75rem; color:var(--text-muted);"><?php echo sanitize($cat['desc']); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Recently Reported Items Section -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Recently Reported Items</h2>
        <p class="section-subtitle">Latest lost and found notices submitted by students &amp; staff</p>
      </div>
      <a href="browse.php" class="btn btn-secondary btn-sm">Browse All (<?php echo (int)$stats['total_items']; ?>) &rarr;</a>
    </div>

    <?php if (empty($recent_items)): ?>
      <div class="empty-state">
        <div class="empty-title">No Items Reported Yet</div>
        <p class="empty-desc">Be the first to report a lost or found item on campus.</p>
        <a href="report.php" class="btn btn-primary">Report an Item</a>
      </div>
    <?php else: ?>
      <div class="items-grid">
        <?php foreach ($recent_items as $item): ?>
          <div class="item-card">
            <div class="item-img-container">
              <?php 
              $img_src = !empty($item['image']) ? $item['image'] : 'uploads/placeholder.svg';
              ?>
              <img src="<?php echo sanitize($img_src); ?>" alt="<?php echo sanitize($item['title']); ?>" loading="lazy">
              
              <!-- Lost or Found Badge -->
              <span class="item-type-badge <?php echo ($item['type'] === 'lost') ? 'badge-lost' : 'badge-found'; ?>">
                <?php echo strtoupper(sanitize($item['type'])); ?>
              </span>

              <!-- Status Badge -->
              <?php if (($item['status'] ?? '') === 'returned'): ?>
                <span class="item-status-badge status-returned">Returned</span>
              <?php else: ?>
                <span class="item-status-badge status-active">Active</span>
              <?php endif; ?>
            </div>

            <div class="item-body">
              <span class="item-category-tag"><?php echo sanitize($item['category'] ?? 'General'); ?></span>
              <h3 class="item-title"><?php echo sanitize($item['title']); ?></h3>
              <p class="item-desc-snippet"><?php echo sanitize($item['description']); ?></p>

              <div class="item-meta">
                <div class="meta-row">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                  <span><?php echo sanitize($item['location']); ?></span>
                </div>
                <div class="meta-row">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  <span><?php echo format_date($item['date']); ?></span>
                </div>
              </div>

              <div class="item-card-footer">
                <a href="item-details.php?id=<?php echo urlencode($item['id']); ?>" class="btn btn-secondary btn-sm btn-block">
                  View Details &rarr;
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- How It Works Section -->
<section class="section">
  <div class="container">
    <div style="text-align:center; max-width:650px; margin:0 auto 2.5rem;">
      <h2 class="section-title">How FindIt Works</h2>
      <p class="section-subtitle">Three easy steps to recover your lost belongings or help a fellow student.</p>
    </div>

    <div class="steps-grid">
      <div class="step-card">
        <div class="step-num">1</div>
        <h3 class="step-title">Report the Item</h3>
        <p class="step-desc">
          Fill in our simple form specifying whether you lost or found something, provide location and date, and upload a photo.
        </p>
      </div>

      <div class="step-card">
        <div class="step-num">2</div>
        <h3 class="step-title">Verify Ownership</h3>
        <p class="step-desc">
          If you spot your found item, submit a verified claim with confidential identifying details known only to the real owner.
        </p>
      </div>

      <div class="step-card">
        <div class="step-num">3</div>
        <h3 class="step-title">Safely Recover</h3>
        <p class="step-desc">
          Once the finder or campus administrator approves the claim, coordinate the handover and the item is marked as Returned!
        </p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
