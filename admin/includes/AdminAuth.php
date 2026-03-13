<?php
require_once '../../config/database.php';

class AdminAuth {
    private $db;
    private $maxLoginAttempts = 5;
    private $lockoutTime = 900; // 15 minutes
    
    public function __construct() {
        $this->db = new Database();
        $this->startSecureSession();
    }
    
    private function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure session configuration
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_samesite', 'Strict');
            session_start();
        }
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    
    public function login($username, $password, $rememberMe = false) {
        // Input validation
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }
        
        if (strlen($username) > 50 || strlen($password) > 255) {
            return ['success' => false, 'message' => 'Invalid input length'];
        }
        
        // Check for suspicious patterns
        if (preg_match('/[<>"\'\/\\]/', $username)) {
            $this->logLoginAttempt(null, 'blocked', 'Suspicious username pattern');
            return ['success' => false, 'message' => 'Invalid characters in username'];
        }
        
        // Check if user is locked
        if ($this->isUserLocked($username)) {
            $this->logLoginAttempt(null, 'blocked', 'Account locked');
            return ['success' => false, 'message' => 'Account is temporarily locked'];
        }
        
        // Rate limiting by IP
        if ($this->isIPBlocked()) {
            $this->logLoginAttempt(null, 'blocked', 'IP rate limited');
            return ['success' => false, 'message' => 'Too many attempts from this IP'];
        }
        
        // Get user
        $this->db->query("SELECT * FROM admin_users WHERE username = :username AND status = 'active'");
        $this->db->bind(':username', $username);
        $user = $this->db->single();
        
        if (!$user) {
            $this->incrementLoginAttempts($username);
            $this->logLoginAttempt(null, 'failed', 'Invalid username');
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        // Verify password
        if (!password_verify($password, $user['password'])) {
            $this->incrementLoginAttempts($username);
            $this->logLoginAttempt($user['id'], 'failed', 'Invalid password');
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        // Check 2FA if enabled
        if ($user['two_factor_enabled']) {
            $_SESSION['temp_admin_id'] = $user['id'];
            $_SESSION['temp_admin_time'] = time();
            return ['success' => false, 'message' => '2FA required', 'require_2fa' => true];
        }
        
        // Check password age (force change after 90 days)
        if ($user['password_changed_at'] && strtotime($user['password_changed_at']) < strtotime('-90 days')) {
            return ['success' => false, 'message' => 'Password expired. Please contact administrator.'];
        }
        
        // Successful login
        $this->resetLoginAttempts($user['id']);
        $this->updateLastLogin($user['id']);
        $this->createSession($user, $rememberMe);
        $this->logLoginAttempt($user['id'], 'success', null);
        
        // Send login notification to other admins
        $this->sendLoginNotification($user);
        
        return ['success' => true, 'user' => $user];
    }
    
    public function verify2FA($code) {
        if (!isset($_SESSION['temp_admin_id']) || !isset($_SESSION['temp_admin_time'])) {
            return ['success' => false, 'message' => 'Invalid session'];
        }
        
        // Check 2FA timeout (5 minutes)
        if (time() - $_SESSION['temp_admin_time'] > 300) {
            unset($_SESSION['temp_admin_id'], $_SESSION['temp_admin_time']);
            return ['success' => false, 'message' => '2FA session expired'];
        }
        
        $this->db->query("SELECT * FROM admin_users WHERE id = :id");
        $this->db->bind(':id', $_SESSION['temp_admin_id']);
        $user = $this->db->single();
        
        if (!$user || !$this->verifyTOTP($code, $user['two_factor_secret'])) {
            return ['success' => false, 'message' => 'Invalid 2FA code'];
        }
        
        unset($_SESSION['temp_admin_id'], $_SESSION['temp_admin_time']);
        $this->createSession($user);
        return ['success' => true, 'user' => $user];
    }
    
    private function createSession($user, $rememberMe = false) {
        // Generate cryptographically secure session token
        $sessionToken = bin2hex(random_bytes(64));
        $expires = $rememberMe ? date('Y-m-d H:i:s', strtotime('+30 days')) : date('Y-m-d H:i:s', strtotime('+8 hours'));
        
        // Generate CSRF token
        $csrfToken = bin2hex(random_bytes(32));
        
        // Update session in database
        $this->db->query("UPDATE admin_users SET session_token = :token, session_expires = :expires WHERE id = :id");
        $this->db->bind(':token', hash('sha256', $sessionToken));
        $this->db->bind(':expires', $expires);
        $this->db->bind(':id', $user['id']);
        $this->db->execute();
        
        // Set session variables with additional security
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_role'] = $user['role'];
        $_SESSION['admin_token'] = $sessionToken;
        $_SESSION['admin_csrf_token'] = $csrfToken;
        $_SESSION['admin_login_time'] = time();
        $_SESSION['admin_ip'] = $this->getClientIP();
        $_SESSION['admin_user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        // Set secure cookie if remember me
        if ($rememberMe) {
            setcookie('admin_token', $sessionToken, strtotime('+30 days'), '/', '', true, true);
        }
    }
    
    public function isLoggedIn() {
        if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_token'])) {
            // Check remember me cookie
            if (isset($_COOKIE['admin_token'])) {
                return $this->validateCookieSession($_COOKIE['admin_token']);
            }
            return false;
        }
        
        return $this->validateSession($_SESSION['admin_id'], $_SESSION['admin_token']);
    }
    
    private function validateSession($adminId, $token) {
        // Check session timeout (8 hours for regular, 30 days for remember me)
        if (isset($_SESSION['admin_login_time'])) {
            $maxAge = isset($_COOKIE['admin_token']) ? 30 * 24 * 3600 : 8 * 3600;
            if (time() - $_SESSION['admin_login_time'] > $maxAge) {
                $this->logout();
                return false;
            }
        }
        
        // Validate IP consistency (optional, can be disabled for mobile users)
        if (isset($_SESSION['admin_ip']) && $_SESSION['admin_ip'] !== $this->getClientIP()) {
            // Log suspicious activity but don't logout (IP can change legitimately)
            $this->logSecurityEvent($adminId, 'ip_change', 'IP changed during session');
        }
        
        $this->db->query("SELECT * FROM admin_users WHERE id = :id AND session_token = :token AND session_expires > NOW() AND status = 'active'");
        $this->db->bind(':id', $adminId);
        $this->db->bind(':token', hash('sha256', $token));
        $user = $this->db->single();
        
        if (!$user) {
            $this->logout();
            return false;
        }
        
        return true;
    }
    
    private function validateCookieSession($token) {
        $this->db->query("SELECT * FROM admin_users WHERE session_token = :token AND session_expires > NOW() AND status = 'active'");
        $this->db->bind(':token', hash('sha256', $token));
        $user = $this->db->single();
        
        if ($user) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_token'] = $token;
            return true;
        }
        
        return false;
    }
    
    public function hasPermission($permission) {
        if (!$this->isLoggedIn()) return false;
        
        $this->db->query("
            SELECT COUNT(*) as count 
            FROM admin_role_permissions arp 
            JOIN admin_permissions ap ON arp.permission_id = ap.id 
            WHERE arp.role = :role AND ap.name = :permission
        ");
        $this->db->bind(':role', $_SESSION['admin_role']);
        $this->db->bind(':permission', $permission);
        $result = $this->db->single();
        
        return $result['count'] > 0;
    }
    
    public function logout() {
        if (isset($_SESSION['admin_id'], $_SESSION['admin_token'])) {
            // Log logout
            $this->logLoginAttempt($_SESSION['admin_id'], 'logout', 'User logout');
            
            // Clear session from database
            $this->db->query("UPDATE admin_users SET session_token = NULL, session_expires = NULL WHERE id = :id");
            $this->db->bind(':id', $_SESSION['admin_id']);
            $this->db->execute();
        }
        
        // Clear session and cookies securely
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        setcookie('admin_token', '', time() - 3600, '/', '', true, true);
    }
    
    private function isUserLocked($username) {
        $this->db->query("SELECT locked_until FROM admin_users WHERE username = :username");
        $this->db->bind(':username', $username);
        $user = $this->db->single();
        
        if ($user && $user['locked_until'] && strtotime($user['locked_until']) > time()) {
            return true;
        }
        
        return false;
    }
    
    private function incrementLoginAttempts($username) {
        $this->db->query("UPDATE admin_users SET login_attempts = login_attempts + 1 WHERE username = :username");
        $this->db->bind(':username', $username);
        $this->db->execute();
        
        // Check if should lock account
        $this->db->query("SELECT login_attempts FROM admin_users WHERE username = :username");
        $this->db->bind(':username', $username);
        $user = $this->db->single();
        
        if ($user && $user['login_attempts'] >= $this->maxLoginAttempts) {
            $lockUntil = date('Y-m-d H:i:s', time() + $this->lockoutTime);
            $this->db->query("UPDATE admin_users SET locked_until = :locked_until WHERE username = :username");
            $this->db->bind(':locked_until', $lockUntil);
            $this->db->bind(':username', $username);
            $this->db->execute();
        }
    }
    
    private function resetLoginAttempts($adminId) {
        $this->db->query("UPDATE admin_users SET login_attempts = 0, locked_until = NULL WHERE id = :id");
        $this->db->bind(':id', $adminId);
        $this->db->execute();
    }
    
    private function updateLastLogin($adminId) {
        $this->db->query("UPDATE admin_users SET last_login = NOW(), last_login_ip = :ip WHERE id = :id");
        $this->db->bind(':ip', $this->getClientIP());
        $this->db->bind(':id', $adminId);
        $this->db->execute();
    }
    
    private function logLoginAttempt($adminId, $status, $reason = null) {
        $this->db->query("INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status, failure_reason) VALUES (:admin_id, :ip, :user_agent, :status, :reason)");
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':ip', $this->getClientIP());
        $this->db->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $this->db->bind(':status', $status);
        $this->db->bind(':reason', $reason);
        $this->db->execute();
    }
    
    private function getClientIP() {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ips = explode(',', $_SERVER[$key]);
                $ip = trim($ips[0]);
                // Validate IP format
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    private function isIPBlocked() {
        $ip = $this->getClientIP();
        $this->db->query("SELECT COUNT(*) as attempts FROM admin_login_logs WHERE ip_address = :ip AND login_status = 'failed' AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $this->db->bind(':ip', $ip);
        $result = $this->db->single();
        
        return $result['attempts'] >= 10; // Block IP after 10 failed attempts in 15 minutes
    }
    
    private function logSecurityEvent($adminId, $eventType, $description) {
        $this->db->query("INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status, failure_reason) VALUES (:admin_id, :ip, :user_agent, :status, :reason)");
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':ip', $this->getClientIP());
        $this->db->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $this->db->bind(':status', $eventType);
        $this->db->bind(':reason', $description);
        $this->db->execute();
    }
    
    public function generateCSRFToken() {
        if (!isset($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['admin_csrf_token'];
    }
    
    public function validateCSRFToken($token) {
        return isset($_SESSION['admin_csrf_token']) && hash_equals($_SESSION['admin_csrf_token'], $token);
    }
    
    public function getCurrentAdmin() {
        if (!$this->isLoggedIn()) return null;
        
        $this->db->query("SELECT id, username, email, full_name, role, last_login FROM admin_users WHERE id = :id");
        $this->db->bind(':id', $_SESSION['admin_id']);
        return $this->db->single();
    }
    
    private function verifyTOTP($code, $secret) {
        // Simple TOTP verification (you may want to use a library like GoogleAuthenticator)
        $timeSlice = floor(time() / 30);
        for ($i = -1; $i <= 1; $i++) {
            if ($this->generateTOTP($secret, $timeSlice + $i) === $code) {
                return true;
            }
        }
        return false;
    }
    
    private function generateTOTP($secret, $timeSlice) {
        $key = base32_decode($secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        $hm = hash_hmac('sha1', $time, $key, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashpart = substr($hm, $offset, 4);
        $value = unpack('N', $hashpart);
        $value = $value[1];
        $value = $value & 0x7FFFFFFF;
        $modulo = pow(10, 6);
        return str_pad($value % $modulo, 6, '0', STR_PAD_LEFT);
    }
    
    public function getLoginAttempts($username) {
        $this->db->query("SELECT login_attempts, locked_until FROM admin_users WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }
    
    public function getRecentLoginLogs($adminId, $limit = 10) {
        $this->db->query("SELECT * FROM admin_login_logs WHERE admin_id = :admin_id ORDER BY created_at DESC LIMIT :limit");
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }
    
    private function sendLoginNotification($user) {
        try {
            require_once __DIR__ . '/PushNotificationManager.php';
            $pushManager = new PushNotificationManager($this->db);
            
            $title = 'Admin Login Alert';
            $message = $user['full_name'] . ' (' . $user['username'] . ') just logged in from ' . $this->getClientIP();
            
            // Send to all other admins except the one logging in
            $this->db->query('SELECT id FROM admin_users WHERE id != :current_id AND status = "active"');
            $this->db->bind(':current_id', $user['id']);
            $otherAdmins = $this->db->resultSet();
            
            foreach ($otherAdmins as $admin) {
                $pushManager->sendNotificationToAdmin($admin['id'], $title, $message, 'login_alert');
            }
        } catch (Exception $e) {
            // Silently fail if push notifications aren't set up yet
            error_log('Push notification error: ' . $e->getMessage());
        }
    }
}

function base32_decode($input) {
    if (empty($input)) return '';
    
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $output = '';
    $v = 0;
    $vbits = 0;
    
    $input = strtoupper($input);
    for ($i = 0, $j = strlen($input); $i < $j; $i++) {
        $char = $input[$i];
        $pos = strpos($alphabet, $char);
        if ($pos === false) continue; // Skip invalid characters
        
        $v <<= 5;
        $v += $pos;
        $vbits += 5;
        if ($vbits >= 8) {
            $output .= chr($v >> ($vbits - 8));
            $vbits -= 8;
        }
    }
    return $output;
}

// Security helper functions
function sanitizeInput($input, $maxLength = 255) {
    return substr(trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8')), 0, $maxLength);
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generateSecurePassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    return substr(str_shuffle(str_repeat($chars, ceil($length / strlen($chars)))), 0, $length);
}
?>