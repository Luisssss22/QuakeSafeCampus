<?php
/**
 * User Model
 * Handles all user-related database operations
 */

require_once __DIR__ . '/../../config/database.php';

class User {
    
    public static function create($username, $email, $password, $role, $full_name) {
        $db = getDB();
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, email, password_hash, role, full_name) 
                VALUES (?, ?, ?, ?, ?)";
        $db->execute($sql, [$username, $email, $password_hash, $role, $full_name]);
        
        return $db->lastInsertId();
    }
    
    public static function findByUsername($username) {
        $db = getDB();
        $sql = "SELECT * FROM users WHERE username = ?";
        return $db->fetchOne($sql, [$username]);
    }
    
    public static function findByEmail($email) {
        $db = getDB();
        $sql = "SELECT * FROM users WHERE email = ?";
        return $db->fetchOne($sql, [$email]);
    }
    
    public static function findById($id) {
        $db = getDB();
        $sql = "SELECT * FROM users WHERE id = ?";
        return $db->fetchOne($sql, [$id]);
    }
    
    public static function getAll($role = null) {
        $db = getDB();
        if ($role) {
            $sql = "SELECT * FROM users WHERE role = ? ORDER BY created_at DESC";
            return $db->fetchAll($sql, [$role]);
        } else {
            $sql = "SELECT * FROM users ORDER BY created_at DESC";
            return $db->fetchAll();
        }
    }
    
    public static function update($id, $data) {
        $db = getDB();
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $db->execute($sql, $values);
    }
    
    public static function delete($id) {
        $db = getDB();
        $sql = "DELETE FROM users WHERE id = ?";
        return $db->execute($sql, [$id]);
    }
    
    public static function verifyPassword($user, $password) {
        return password_verify($password, $user['password_hash']);
    }
    
    public static function updatePassword($id, $new_password) {
        $db = getDB();
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $db->execute($sql, [$password_hash, $id]);
    }
}
