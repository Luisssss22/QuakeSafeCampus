<?php
/**
 * Class Model
 * Handles class-related database operations
 */

require_once __DIR__ . '/../../config/database.php';

class ClassModel {
    
    public static function create($data) {
        $db = getDB();
        $sql = "INSERT INTO classes (class_name, class_code, teacher_id, evacuation_zone_id, 
                grade_level, room_number) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $db->execute($sql, [
            $data['class_name'],
            $data['class_code'],
            $data['teacher_id'] ?? null,
            $data['evacuation_zone_id'] ?? null,
            $data['grade_level'] ?? null,
            $data['room_number'] ?? null
        ]);
        
        return $db->lastInsertId();
    }
    
    public static function getAll() {
        $db = getDB();
        $sql = "SELECT c.*, u.full_name as teacher_name, 
                       e.zone_name as evacuation_zone,
                       (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count
                FROM classes c
                LEFT JOIN users u ON c.teacher_id = u.id
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                ORDER BY c.grade_level, c.class_name";
        return $db->fetchAll($sql);
    }
    
    public static function findById($id) {
        $db = getDB();
        $sql = "SELECT c.*, u.full_name as teacher_name, u.email as teacher_email,
                       e.zone_name as evacuation_zone, e.zone_code, e.description as zone_description
                FROM classes c
                LEFT JOIN users u ON c.teacher_id = u.id
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                WHERE c.id = ?";
        return $db->fetchOne($sql, [$id]);
    }
    
    public static function getByTeacherId($teacher_id) {
        $db = getDB();
        $sql = "SELECT c.*, e.zone_name as evacuation_zone,
                       (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count
                FROM classes c
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                WHERE c.teacher_id = ?
                ORDER BY c.class_name";
        return $db->fetchAll($sql, [$teacher_id]);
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
        
        $sql = "UPDATE classes SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $db->execute($sql, $values);
    }
    
    public static function delete($id) {
        $db = getDB();
        $sql = "DELETE FROM classes WHERE id = ?";
        return $db->execute($sql, [$id]);
    }
}
