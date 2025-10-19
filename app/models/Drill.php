<?php
/**
 * Drill Model
 * Handles drill-related database operations
 */

require_once __DIR__ . '/../../config/database.php';

class Drill {
    
    public static function create($data) {
        $db = getDB();
        $sql = "INSERT INTO drills (drill_name, drill_type, scheduled_date, status, 
                duration_minutes, notes, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $db->execute($sql, [
            $data['drill_name'],
            $data['drill_type'] ?? 'earthquake',
            $data['scheduled_date'],
            $data['status'] ?? 'scheduled',
            $data['duration_minutes'] ?? null,
            $data['notes'] ?? null,
            $data['created_by']
        ]);
        
        return $db->lastInsertId();
    }
    
    public static function getAll() {
        $db = getDB();
        $sql = "SELECT d.*, u.full_name as created_by_name,
                       (SELECT COUNT(*) FROM attendance_records WHERE drill_id = d.id) as total_marked,
                       (SELECT COUNT(*) FROM attendance_records WHERE drill_id = d.id AND status = 'safe') as safe_count,
                       (SELECT COUNT(*) FROM attendance_records WHERE drill_id = d.id AND status = 'unaccounted') as unaccounted_count
                FROM drills d
                LEFT JOIN users u ON d.created_by = u.id
                ORDER BY d.scheduled_date DESC";
        return $db->fetchAll($sql);
    }
    
    public static function findById($id) {
        $db = getDB();
        $sql = "SELECT d.*, u.full_name as created_by_name
                FROM drills d
                LEFT JOIN users u ON d.created_by = u.id
                WHERE d.id = ?";
        return $db->fetchOne($sql, [$id]);
    }
    
    public static function getActive() {
        $db = getDB();
        $sql = "SELECT * FROM drills WHERE status = 'active' ORDER BY scheduled_date DESC";
        return $db->fetchAll($sql);
    }
    
    public static function getUpcoming() {
        $db = getDB();
        $sql = "SELECT * FROM drills WHERE status = 'scheduled' AND scheduled_date > NOW() 
                ORDER BY scheduled_date ASC LIMIT 5";
        return $db->fetchAll($sql);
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
        
        $sql = "UPDATE drills SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $db->execute($sql, $values);
    }
    
    public static function delete($id) {
        $db = getDB();
        $sql = "DELETE FROM drills WHERE id = ?";
        return $db->execute($sql, [$id]);
    }
    
    public static function getStats() {
        $db = getDB();
        $sql = "SELECT 
                    COUNT(*) as total_drills,
                    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_drills,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_drills,
                    COUNT(CASE WHEN status = 'scheduled' THEN 1 END) as scheduled_drills
                FROM drills";
        return $db->fetchOne($sql);
    }
}
