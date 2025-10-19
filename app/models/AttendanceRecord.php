<?php
/**
 * Attendance Record Model
 * Handles attendance recording during drills
 */

require_once __DIR__ . '/../../config/database.php';

class AttendanceRecord {
    
    public static function markAttendance($drill_id, $student_id, $status, $marked_by, $location = null, $notes = null) {
        $db = getDB();
        
        $existing = $db->fetchOne(
            "SELECT id FROM attendance_records WHERE drill_id = ? AND student_id = ?",
            [$drill_id, $student_id]
        );
        
        if ($existing) {
            $sql = "UPDATE attendance_records 
                    SET status = ?, marked_by = ?, location = ?, notes = ?, 
                        marked_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP
                    WHERE drill_id = ? AND student_id = ?";
            return $db->execute($sql, [$status, $marked_by, $location, $notes, $drill_id, $student_id]);
        } else {
            $sql = "INSERT INTO attendance_records (drill_id, student_id, status, marked_by, location, notes)
                    VALUES (?, ?, ?, ?, ?, ?)";
            return $db->execute($sql, [$drill_id, $student_id, $status, $marked_by, $location, $notes]);
        }
    }
    
    public static function getByDrillId($drill_id) {
        $db = getDB();
        $sql = "SELECT ar.*, s.student_id, s.first_name, s.last_name, s.medical_notes,
                       c.class_name, u.full_name as marked_by_name
                FROM attendance_records ar
                JOIN students s ON ar.student_id = s.id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN users u ON ar.marked_by = u.id
                WHERE ar.drill_id = ?
                ORDER BY ar.status DESC, s.last_name, s.first_name";
        return $db->fetchAll($sql, [$drill_id]);
    }
    
    public static function getByStudentId($student_id) {
        $db = getDB();
        $sql = "SELECT ar.*, d.drill_name, d.scheduled_date, d.drill_type,
                       u.full_name as marked_by_name
                FROM attendance_records ar
                JOIN drills d ON ar.drill_id = d.id
                LEFT JOIN users u ON ar.marked_by = u.id
                WHERE ar.student_id = ?
                ORDER BY d.scheduled_date DESC";
        return $db->fetchAll($sql, [$student_id]);
    }
    
    public static function getUnaccounted($drill_id) {
        $db = getDB();
        $sql = "SELECT ar.*, s.student_id, s.first_name, s.last_name, s.medical_notes,
                       c.class_name, c.teacher_id
                FROM attendance_records ar
                JOIN students s ON ar.student_id = s.id
                LEFT JOIN classes c ON s.class_id = c.id
                WHERE ar.drill_id = ? AND ar.status = 'unaccounted'
                ORDER BY s.last_name, s.first_name";
        return $db->fetchAll($sql, [$drill_id]);
    }
    
    public static function getDrillStats($drill_id) {
        $db = getDB();
        $sql = "SELECT 
                    COUNT(*) as total_students,
                    COUNT(CASE WHEN status = 'safe' THEN 1 END) as safe,
                    COUNT(CASE WHEN status = 'unaccounted' THEN 1 END) as unaccounted,
                    COUNT(CASE WHEN status = 'injured' THEN 1 END) as injured,
                    COUNT(CASE WHEN status = 'missing' THEN 1 END) as missing
                FROM attendance_records
                WHERE drill_id = ?";
        return $db->fetchOne($sql, [$drill_id]);
    }
    
    public static function initializeDrillAttendance($drill_id) {
        $db = getDB();
        
        $sql = "INSERT INTO attendance_records (drill_id, student_id, status)
                SELECT ?, id, 'unaccounted'
                FROM students
                WHERE id NOT IN (
                    SELECT student_id FROM attendance_records WHERE drill_id = ?
                )";
        
        return $db->execute($sql, [$drill_id, $drill_id]);
    }
}
