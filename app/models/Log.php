<?php
/**
 * Log Model
 * Handles audit logging
 */

require_once __DIR__ . '/../../config/database.php';

class Log {
    
    public static function create($user_id, $action, $entity_type = null, $entity_id = null, $details = null) {
        $db = getDB();
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        
        $sql = "INSERT INTO logs (user_id, action, entity_type, entity_id, details, ip_address) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $db->execute($sql, [$user_id, $action, $entity_type, $entity_id, $details, $ip_address]);
        return $db->lastInsertId();
    }
    
    public static function getRecent($limit = 50) {
        $db = getDB();
        $sql = "SELECT l.*, u.username, u.full_name
                FROM logs l
                LEFT JOIN users u ON l.user_id = u.id
                ORDER BY l.created_at DESC
                LIMIT ?";
        return $db->fetchAll($sql, [$limit]);
    }
    
    public static function getByUser($user_id, $limit = 50) {
        $db = getDB();
        $sql = "SELECT * FROM logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        return $db->fetchAll($sql, [$user_id, $limit]);
    }
}
