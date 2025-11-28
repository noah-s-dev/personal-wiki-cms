<?php
/**
 * Authentication Functions
 * Personal Wiki CMS
 */

require_once dirname(__DIR__) . '/config/config.php';

/**
 * Register a new user
 * @param string $username
 * @param string $email
 * @param string $password
 * @return array Result with success status and message
 */
function registerUser($username, $email, $password) {
    // Validate input
    $errors = validateUserInput($username, $email, $password);
    if (!empty($errors)) {
        return ['success' => false, 'message' => implode(', ', $errors)];
    }
    
    // Check if username or email already exists
    $existingUser = fetchOne(
        "SELECT id FROM users WHERE username = ? OR email = ?",
        [$username, $email]
    );
    
    if ($existingUser) {
        return ['success' => false, 'message' => 'Username or email already exists'];
    }
    
    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        // Insert new user
        executeQuery(
            "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)",
            [$username, $email, $passwordHash]
        );
        
        return ['success' => true, 'message' => 'User registered successfully'];
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Authenticate user login
 * @param string $username
 * @param string $password
 * @return array Result with success status and user data
 */
function loginUser($username, $password) {
    if (empty($username) || empty($password)) {
        return ['success' => false, 'message' => 'Username and password are required'];
    }
    
    // Get user from database
    $user = fetchOne(
        "SELECT id, username, email, password_hash FROM users WHERE username = ? OR email = ?",
        [$username, $username]
    );
    
    if (!$user || !password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['login_time'] = time();
    
    return ['success' => true, 'message' => 'Login successful', 'user' => $user];
}

/**
 * Logout user
 */
function logoutUser() {
    // Clear all session variables
    $_SESSION = [];
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
}

/**
 * Validate user input for registration
 * @param string $username
 * @param string $email
 * @param string $password
 * @return array Array of validation errors
 */
function validateUserInput($username, $email, $password) {
    $errors = [];
    
    // Username validation
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters long';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username must be less than 50 characters';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username can only contain letters, numbers, and underscores';
    }
    
    // Email validation
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email must be less than 100 characters';
    }
    
    // Password validation
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    } elseif (strlen($password) > 255) {
        $errors[] = 'Password must be less than 255 characters';
    }
    
    return $errors;
}

/**
 * Check if session is valid and not expired
 * @return bool
 */
function isSessionValid() {
    if (!isLoggedIn()) {
        return false;
    }
    
    // Check session timeout
    if (isset($_SESSION['login_time']) && 
        (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
        logoutUser();
        return false;
    }
    
    return true;
}

/**
 * Update user's last activity time
 */
function updateLastActivity() {
    if (isLoggedIn()) {
        $_SESSION['last_activity'] = time();
    }
}
?>

