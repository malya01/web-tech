<?php
/**
 * FindIt - Lost & Found Portal
 * User Authentication, Session Security & Access Control
 * 
 * Developed for MCA Major Project
 */

require_once __DIR__ . '/functions.php';

/**
 * Start and secure the PHP session.
 */
function init_auth_session() {
    if (session_status() === PHP_SESSION_NONE) {
        // Enforce cookie security parameters
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }

    // Initialize CSRF token if not set
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/**
 * Return the current session CSRF token.
 */
function get_csrf_token() {
    init_auth_session();
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token from POST requests.
 */
function verify_csrf_token($token) {
    init_auth_session();
    if (empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

/**
 * Check if a user is currently logged in.
 */
function is_logged_in() {
    init_auth_session();
    return !empty($_SESSION['user_id']);
}

/**
 * Check if the currently logged in user has admin role.
 */
function is_admin() {
    init_auth_session();
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get the currently logged-in user array or null.
 */
function get_logged_in_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role'],
        'roll_no' => $_SESSION['user_roll_no'] ?? '',
        'department' => $_SESSION['user_department'] ?? '',
        'phone' => $_SESSION['user_phone'] ?? ''
    ];
}

/**
 * Enforce that the user must be logged in to view the page.
 */
function require_login($redirect_to = 'login.php') {
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to access this page.');
        header('Location: ' . $redirect_to);
        exit;
    }
}

/**
 * Enforce that only administrators can access this page.
 */
function require_admin($redirect_to = 'login.php') {
    if (!is_logged_in()) {
        set_flash('warning', 'Administrator login required.');
        header('Location: ' . $redirect_to);
        exit;
    }
    if (!is_admin()) {
        set_flash('danger', 'Access denied. You do not have administrator privileges.');
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Log in a user with email and plain password.
 * Uses password_verify() to check against hashed password in users.json.
 */
function login_user($email, $password) {
    init_auth_session();
    $email = strtolower(trim($email));
    $users = read_json('users.json');

    foreach ($users as $user) {
        if (strtolower($user['email']) === $email) {
            // Verify password using PHP password_verify()
            if (password_verify($password, $user['password'])) {
                // Prevent session fixation
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'] ?? 'student';
                $_SESSION['user_roll_no'] = $user['roll_no'] ?? '';
                $_SESSION['user_department'] = $user['department'] ?? '';
                $_SESSION['user_phone'] = $user['phone'] ?? '';

                return ['success' => true, 'user' => $user];
            } else {
                return ['success' => false, 'error' => 'Incorrect password. Please try again.'];
            }
        }
    }

    return ['success' => false, 'error' => 'No account found with this email address.'];
}

/**
 * Register a new student account.
 * Uses password_hash() with PASSWORD_DEFAULT.
 */
function register_user($name, $email, $roll_no, $department, $password, $phone = '') {
    init_auth_session();
    $name = trim($name);
    $email = strtolower(trim($email));
    $roll_no = strtoupper(trim($roll_no));
    $department = trim($department);

    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'error' => 'Please fill in all required fields.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Please provide a valid email address.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'error' => 'Password must be at least 6 characters long.'];
    }

    $users = read_json('users.json');

    // Check for existing email or roll number
    foreach ($users as $u) {
        if (strtolower($u['email']) === $email) {
            return ['success' => false, 'error' => 'An account with this email address already exists.'];
        }
        if (!empty($roll_no) && strtoupper($u['roll_no'] ?? '') === $roll_no) {
            return ['success' => false, 'error' => 'An account with this Student Roll No already exists.'];
        }
    }

    // Securely hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $new_user = [
        'id' => generate_id('usr'),
        'name' => $name,
        'email' => $email,
        'roll_no' => $roll_no,
        'department' => $department,
        'phone' => trim($phone),
        'password' => $password_hash,
        'role' => 'student',
        'created_at' => date('Y-m-d H:i:s')
    ];

    $users[] = $new_user;
    if (write_json('users.json', $users)) {
        return ['success' => true, 'user' => $new_user];
    }

    return ['success' => false, 'error' => 'Unable to save user record. Please try again.'];
}

/**
 * Log out user and destroy session.
 */
function logout_user() {
    init_auth_session();
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
