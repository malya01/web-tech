<?php
/**
 * FindIt - Lost & Found Portal
 * Browse & Search Items (Page 2)
 * 
 * Developed for MCA Major Project
 */

$page_title = 'Browse Campus Items';
require_once __DIR__ . '/includes/header.php';

// Get and sanitize query parameters
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$type_filter = isset($_GET['type']) ? trim($_GET['type']) : 'all';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : 'all';

// Fetch filtered items
$filtered_items = filter_items($search_query, $type_filter, $category_filter, $status_filter);
$total_matching = count($filtered_items);

// Category options
$categories_list = ['Electronics', 'Documents', 'Books', 'Accessories', 'Others'];
?>

<div class="section" style="padding-top: 2rem;">
  <div class="container">
    
    <!-- Page Header -->
    <div style="margin-bottom: 1.75rem;">
      <h1 class="section-title">Browse Campus Items</h1>
      <p class="section-subtitle">Search and filter reported lost and found belongings across the university campus.</p>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="filter-panel">
      <form action="browse.php" method="GET" class="filter-form-grid">
        
        <!-- Search Keyword -->
        <div class="form-group">
          <label class="form-label" for="search">Search Keywords</label>
          <input type="text" id="search" name="search" class="form-control" 
                 placeholder="Search by title, location, or notes..." 
                 value="<?php echo sanitize($search_query); ?>">
        </div>

        <!-- Type Filter (Lost / Found) -->
        <div class="form-group">
          <label class="form-label" for="type">Listing Type</label>
          <select id="type" name="type" class="form-control">
            <option value="all" <?php echo ($type_filter === 'all') ? 'selected' : ''; ?>>All Types</option>
            <option value="lost" <?php echo ($type_filter === 'lost') ? 'selected' : ''; ?>>Lost Items</option>
            <option value="found" <?php echo ($type_filter === 'found') ? 'selected' : ''; ?>>Found Items</option>
          </select>
        </div>

        <!-- Category Filter -->
        <div class="form-group">
          <label class="form-label" for="category">Category</label>
          <select id="category" name="category" class="form-control">
            <option value="all" <?php echo ($category_filter === 'all') ? 'selected' : ''; ?>>All Categories</option>
            <?php foreach ($categories_list as $cat): ?>
              <option value="<?php echo sanitize($cat); ?>" <?php echo (strcasecmp($category_filter, $cat) === 0) ? 'selected' : ''; ?>>
                <?php echo sanitize($cat); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Status Filter -->
        <div class="form-group">
          <label class="form-label" for="status">Status</label>
          <select id="status" name="status" class="form-control">
            <option value="all" <?php echo ($status_filter === 'all') ? 'selected' : ''; ?>>All Statuses</option>
            <option value="active" <?php echo ($status_filter === 'active') ? 'selected' : ''; ?>>Active / Open</option>
            <option value="returned" <?php echo ($status_filter === 'returned') ? 'selected' : ''; ?>>Returned</option>
          </select>
        </div>

        <!-- Filter Action Buttons -->
        <div style="display: flex; gap: 8px;">
          <button type="submit" class="btn btn-primary" style="height: 42px;">
            Filter
          </button>
          <a href="browse.php" class="btn btn-secondary" style="height: 42px;" title="Reset All Filters">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Results Count & Active Filter Tags -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 1.5rem; flex-wrap:wrap; gap:10px;">
      <div style="font-size:0.95rem; color:var(--text-secondary); font-weight:500;">
        Showing <strong><?php echo $total_matching; ?></strong> item<?php echo ($total_matching === 1) ? '' : 's'; ?>
        <?php if (!empty($search_query)): ?>
          matching "<em><?php echo sanitize($search_query); ?></em>"
        <?php endif; ?>
      </div>

      <div style="display:flex; gap:10px;">
        <a href="report.php?type=lost" class="btn btn-danger btn-sm">+ Report Lost</a>
        <a href="report.php?type=found" class="btn btn-primary btn-sm">+ Report Found</a>
      </div>
    </div>

    <!-- Items Grid or Empty State -->
    <?php if (empty($filtered_items)): ?>
      <div class="empty-state">
        <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          <line x1="8" y1="11" x2="14" y2="11"></line>
        </svg>
        <h2 class="empty-title">No matching campus items found</h2>
        <p class="empty-desc">
          We couldn't find any listings matching your active filters. Try adjusting your search keywords or resetting the filters.
        </p>
        <a href="browse.php" class="btn btn-secondary">Clear All Filters</a>
      </div>
    <?php else: ?>
      <div class="items-grid">
        <?php foreach ($filtered_items as $item): ?>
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
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
