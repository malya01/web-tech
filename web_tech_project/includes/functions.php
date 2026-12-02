<?php
/**
 * FindIt - Lost & Found Portal
 * Core Utility & JSON Data Helper Functions
 * 
 * Developed for MCA Major Project
 */

// Define absolute data directory path
define('DATA_DIR', __DIR__ . '/../data');
define('UPLOADS_DIR', __DIR__ . '/../uploads');

/**
 * Safely read a JSON file with shared file locking.
 * Returns array of data or empty array on failure.
 */
function read_json($filename) {
    $filepath = DATA_DIR . '/' . $filename;
    if (!file_exists($filepath)) {
        return [];
    }

    $fp = fopen($filepath, 'r');
    if (!$fp) {
        return [];
    }

    flock($fp, LOCK_SH);
    $content = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if (empty($content)) {
        return [];
    }

    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

/**
 * Safely write data to a JSON file with exclusive file locking.
 * Prevents race conditions and corrupt writes.
 */
function write_json($filename, $data) {
    $filepath = DATA_DIR . '/' . $filename;
    
    // Ensure data directory exists
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    $fp = fopen($filepath, 'c+');
    if (!$fp) {
        return false;
    }

    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        fwrite($fp, $encoded);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        return true;
    }

    fclose($fp);
    return false;
}

/**
 * Sanitize a string or recursive array to prevent XSS attacks.
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a unique ID with a readable prefix.
 * e.g., itm_65fa8912, clm_65fa8913, usr_65fa8914
 */
function generate_id($prefix = 'id') {
    return $prefix . '_' . substr(bin2hex(random_bytes(6)), 0, 8);
}

/**
 * Set a user feedback flash message in the active session.
 * Types: 'success', 'danger', 'info', 'warning'
 */
function set_flash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Retrieve and clear flash messages for display.
 */
function get_flashes() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Validate and securely handle uploaded item images.
 * Restricts extensions, validates MIME types, checks size, generates safe unique filename.
 */
function handle_image_upload($file_input_name) {
    if (!isset($_FILES[$file_input_name]) || $_FILES[$file_input_name]['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // Image is optional
    }

    $file = $_FILES[$file_input_name];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error occurred. Please try again.');
    }

    // Limit maximum file size to 5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Uploaded image exceeds the 5MB size limit.');
    }

    // Allowed file types
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions)) {
        throw new Exception('Only JPG, JPEG, PNG, and WebP images are allowed.');
    }

    // Verify actual image MIME type using getimagesize
    $image_info = @getimagesize($file['tmp_name']);
    if ($image_info === false || !in_array($image_info['mime'], $allowed_mimes)) {
        throw new Exception('The uploaded file is not a valid image.');
    }

    if (!is_dir(UPLOADS_DIR)) {
        mkdir(UPLOADS_DIR, 0755, true);
    }

    // Generate safe, collision-resistant filename
    $new_filename = 'item_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = UPLOADS_DIR . '/' . $new_filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception('Failed to save uploaded image. Check directory permissions.');
    }

    return 'uploads/' . $new_filename;
}

// ==========================================
// ITEM DATA ACCESS FUNCTIONS
// ==========================================

function get_all_items() {
    $items = read_json('items.json');
    // Sort descending by created_at
    usort($items, function($a, $b) {
        return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
    });
    return $items;
}

function get_item_by_id($id) {
    $items = read_json('items.json');
    foreach ($items as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

function save_item($item_data) {
    $items = read_json('items.json');
    $items[] = $item_data;
    return write_json('items.json', $items);
}

function update_item($item_id, $updated_fields) {
    $items = read_json('items.json');
    $found = false;
    foreach ($items as &$item) {
        if ($item['id'] === $item_id) {
            $item = array_merge($item, $updated_fields);
            $item['updated_at'] = date('Y-m-d H:i:s');
            $found = true;
            break;
        }
    }
    if ($found) {
        return write_json('items.json', $items);
    }
    return false;
}

function delete_item($item_id) {
    $items = read_json('items.json');
    $filtered = [];
    $image_to_delete = null;
    $deleted = false;

    foreach ($items as $item) {
        if ($item['id'] === $item_id) {
            $image_to_delete = $item['image'] ?? null;
            $deleted = true;
        } else {
            $filtered[] = $item;
        }
    }

    if ($deleted) {
        write_json('items.json', $filtered);

        // Optional: Remove image if it is an uploaded file (not sample)
        if ($image_to_delete && strpos($image_to_delete, 'uploads/item_') === 0) {
            $file_path = __DIR__ . '/../' . $image_to_delete;
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        return true;
    }
    return false;
}

function get_items_by_user($user_id) {
    $items = get_all_items();
    return array_values(array_filter($items, function($item) use ($user_id) {
        return ($item['user_id'] ?? '') === $user_id;
    }));
}

/**
 * Filter items by query, type, category, status
 */
function filter_items($search = '', $type = '', $category = '', $status = '') {
    $items = get_all_items();

    return array_values(array_filter($items, function($item) use ($search, $type, $category, $status) {
        // Match Search Query
        if (!empty($search)) {
            $q = mb_strtolower($search);
            $title = mb_strtolower($item['title'] ?? '');
            $desc = mb_strtolower($item['description'] ?? '');
            $loc = mb_strtolower($item['location'] ?? '');
            if (strpos($title, $q) === false && strpos($desc, $q) === false && strpos($loc, $q) === false) {
                return false;
            }
        }

        // Match Type (lost / found)
        if (!empty($type) && $type !== 'all') {
            if (($item['type'] ?? '') !== $type) {
                return false;
            }
        }

        // Match Category
        if (!empty($category) && $category !== 'all') {
            if (strcasecmp($item['category'] ?? '', $category) !== 0) {
                return false;
            }
        }

        // Match Status (active / returned)
        if (!empty($status) && $status !== 'all') {
            if (($item['status'] ?? '') !== $status) {
                return false;
            }
        }

        return true;
    }));
}

// ==========================================
// CLAIM DATA ACCESS FUNCTIONS
// ==========================================

function get_all_claims() {
    $claims = read_json('claims.json');
    usort($claims, function($a, $b) {
        return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
    });
    return $claims;
}

function get_claim_by_id($id) {
    $claims = read_json('claims.json');
    foreach ($claims as $claim) {
        if ($claim['id'] === $id) {
            return $claim;
        }
    }
    return null;
}

function get_claims_by_item($item_id) {
    $claims = get_all_claims();
    return array_values(array_filter($claims, function($c) use ($item_id) {
        return ($c['item_id'] ?? '') === $item_id;
    }));
}

function get_claims_by_claimant($user_id) {
    $claims = get_all_claims();
    return array_values(array_filter($claims, function($c) use ($user_id) {
        return ($c['claimant_id'] ?? '') === $user_id;
    }));
}

function save_claim($claim_data) {
    $claims = read_json('claims.json');
    $claims[] = $claim_data;
    return write_json('claims.json', $claims);
}

function update_claim_status($claim_id, $new_status) {
    $claims = read_json('claims.json');
    $found = false;
    $target_item_id = null;

    foreach ($claims as &$claim) {
        if ($claim['id'] === $claim_id) {
            $claim['status'] = $new_status;
            $claim['reviewed_at'] = date('Y-m-d H:i:s');
            $target_item_id = $claim['item_id'] ?? null;
            $found = true;
            break;
        }
    }

    if ($found) {
        write_json('claims.json', $claims);

        // If approved, mark the item as returned
        if ($new_status === 'approved' && $target_item_id) {
            update_item($target_item_id, ['status' => 'returned']);
        }
        return true;
    }
    return false;
}

// ==========================================
// PORTAL STATISTICS HELPER
// ==========================================

function get_portal_stats() {
    $items = read_json('items.json');
    $claims = read_json('claims.json');
    $users = read_json('users.json');

    $total_items = count($items);
    $total_lost = 0;
    $total_found = 0;
    $total_returned = 0;
    $active_items = 0;

    foreach ($items as $item) {
        if (($item['type'] ?? '') === 'lost') {
            $total_lost++;
        }
        if (($item['type'] ?? '') === 'found') {
            $total_found++;
        }
        if (($item['status'] ?? '') === 'returned') {
            $total_returned++;
        } else {
            $active_items++;
        }
    }

    return [
        'total_items' => $total_items,
        'total_lost' => $total_lost,
        'total_found' => $total_found,
        'total_returned' => $total_returned,
        'active_items' => $active_items,
        'total_claims' => count($claims),
        'total_users' => count($users)
    ];
}

/**
 * Format date for friendly human display
 */
function format_date($date_str) {
    if (empty($date_str)) return 'N/A';
    $time = strtotime($date_str);
    return date('M d, Y', $time);
}
