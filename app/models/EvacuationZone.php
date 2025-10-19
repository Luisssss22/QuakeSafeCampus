<?php
/**
 * Evacuation Zone Model
 * Handles evacuation zone database operations
 */

require_once __DIR__ . '/../../config/database.php';

class EvacuationZone {
    
    public static function create($data) {
        $db = getDB();
        $sql = "INSERT INTO evacuation_zones (zone_name, zone_code, description, capacity, map_image) 
                VALUES (?, ?, ?, ?, ?)";
        
        $db->execute($sql, [
            $data['zone_name'],
            $data['zone_code'],
            $data['description'] ?? null,
            $data['capacity'] ?? 0,
            $data['map_image'] ?? null
        ]);
        
        return $db->lastInsertId();
    }
    
    public static function getAll() {
        $db = getDB();
        $sql = "SELECT e.*,
                       (SELECT COUNT(*) FROM classes WHERE evacuation_zone_id = e.id) as class_count
                FROM evacuation_zones e
                ORDER BY e.zone_code";
        return $db->fetchAll($sql);
    }
    
    public static function findById($id) {
        $db = getDB();
        $sql = "SELECT * FROM evacuation_zones WHERE id = ?";
        return $db->fetchOne($sql, [$id]);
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
        
        $sql = "UPDATE evacuation_zones SET " . implode(', ', $fields) . " WHERE id = ?";
        return $db->execute($sql, $values);
    }
    
    public static function delete($id) {
        $db = getDB();
        $sql = "DELETE FROM evacuation_zones WHERE id = ?";
        return $db->execute($sql, [$id]);
    }
}
