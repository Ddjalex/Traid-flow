<?php
function getDbConnection() {
    $database_url = getenv('DATABASE_URL');
    
    if (!$database_url) {
        return null;
    }
    
    try {
        $parsed = parse_url($database_url);
        $host = $parsed['host'] ?? 'localhost';
        $port = $parsed['port'] ?? 5432;
        $dbname = ltrim($parsed['path'] ?? '', '/');
        $user = $parsed['user'] ?? '';
        $pass = $parsed['pass'] ?? '';
        
        $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
        
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

function initDatabase() {
    $pdo = getDbConnection();
    if (!$pdo) return false;
    
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id SERIAL PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                is_verified BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS verification_codes (
                id SERIAL PRIMARY KEY,
                user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
                code VARCHAR(6) NOT NULL,
                expires_at TIMESTAMP NOT NULL,
                used BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS password_resets (
                id SERIAL PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at TIMESTAMP NOT NULL,
                used BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        return true;
    } catch (PDOException $e) {
        error_log("Database initialization failed: " . $e->getMessage());
        return false;
    }
}

function createUser($name, $email, $password) {
    $pdo = getDbConnection();
    if (!$pdo) return false;
    
    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?) RETURNING id");
        $stmt->execute([$name, $email, $hashedPassword]);
        $result = $stmt->fetch();
        return $result['id'];
    } catch (PDOException $e) {
        error_log("Create user failed: " . $e->getMessage());
        return false;
    }
}

function getUserByEmail($email) {
    $pdo = getDbConnection();
    if (!$pdo) return null;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user failed: " . $e->getMessage());
        return null;
    }
}

function getUserById($id) {
    $pdo = getDbConnection();
    if (!$pdo) return null;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user by ID failed: " . $e->getMessage());
        return null;
    }
}

function createVerificationCode($userId) {
    $pdo = getDbConnection();
    if (!$pdo) return null;
    
    try {
        $pdo->prepare("UPDATE verification_codes SET used = TRUE WHERE user_id = ? AND used = FALSE")->execute([$userId]);
        
        $code = sprintf('%06d', random_int(0, 999999));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        
        $stmt = $pdo->prepare("INSERT INTO verification_codes (user_id, code, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $code, $expiresAt]);
        
        return $code;
    } catch (PDOException $e) {
        error_log("Create verification code failed: " . $e->getMessage());
        return null;
    }
}

function verifyCode($userId, $code) {
    $pdo = getDbConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM verification_codes 
            WHERE user_id = ? AND code = ? AND used = FALSE AND expires_at > NOW()
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$userId, $code]);
        $verification = $stmt->fetch();
        
        if ($verification) {
            $pdo->prepare("UPDATE verification_codes SET used = TRUE WHERE id = ?")->execute([$verification['id']]);
            $pdo->prepare("UPDATE users SET is_verified = TRUE WHERE id = ?")->execute([$userId]);
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Verify code failed: " . $e->getMessage());
        return false;
    }
}

function verifyLogin($email, $password) {
    $user = getUserByEmail($email);
    if (!$user) return false;
    
    if (password_verify($password, $user['password'])) {
        return $user;
    }
    
    return false;
}
