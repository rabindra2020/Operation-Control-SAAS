<?php
/**
 * Authentication and User Management Helper
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Auth
{
    public static function login($username, $password)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT u.*, r.name as restaurant_name FROM users u 
                              LEFT JOIN restaurants r ON u.restaurant_id = r.id 
                              WHERE u.username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regeneration for security
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['restaurant_id'] = $user['restaurant_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['restaurant_name'] = $user['restaurant_name'];

            // Update last login
            $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

            return $user;
        }

        return false;
    }

    public static function logout()
    {
        session_unset();
        session_destroy();
    }

    public static function register($data)
    {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO users (restaurant_id, name, username, password, role) VALUES (?, ?, ?, ?, ?)";
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $data['restaurant_id'],
            $data['name'],
            $data['username'],
            $hashedPassword,
            $data['role']
        ]);
    }
}
?>