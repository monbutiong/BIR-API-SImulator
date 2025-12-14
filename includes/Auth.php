<?php
// Don't include db.php here to avoid circular dependency
// The file that uses Auth should include db.php first

class Auth {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    // Register new user
    public function register($username, $password, $email) {
        if (empty($username) || empty($password) || empty($email)) {
            return array('success' => false, 'message' => 'All fields are required');
        }

        // Check if user exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            return array('success' => false, 'message' => 'Username already exists');
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert user
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $username, $hashed_password, $email);

        if ($stmt->execute()) {
            return array('success' => true, 'message' => 'User registered successfully');
        }

        return array('success' => false, 'message' => 'Registration failed');
    }

    // Login user
    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return array('success' => false, 'message' => 'Username and password are required');
        }

        $stmt = $this->conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return array('success' => false, 'message' => 'Invalid credentials');
        }

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return array('success' => true, 'message' => 'Login successful');
        }

        return array('success' => false, 'message' => 'Invalid credentials');
    }

    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Check if user is admin
    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    // Logout
    public static function logout() {
        session_destroy();
        return array('success' => true, 'message' => 'Logged out successfully');
    }

    // Get current user
    public static function getCurrentUser() {
        if (self::isLoggedIn()) {
            return array(
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'role' => $_SESSION['role']
            );
        }
        return null;
    }
}
