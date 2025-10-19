<?php
/**
 * Student Model
 * Handles student-related database operations
 */

require_once __DIR__ . '/../../config/database.php';

class Student {
    
    public static function create($data) {
        $db = getDB();
        $sql = "INSERT INTO students (student_id, first_name, last_name, email, class_id, 
                user_id, grade_level, guardian_name, guardian_phone, medical_notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->execute($sql, [
            $data['student_id'],
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['class_id'] ?? null,
            $data['user_id'] ?? null,
            $data['grade_level'] ?? null,
            $data['guardian_name'] ?? null,
            $data['guardian_phone'] ?? null,
            $data['medical_notes'] ?? null
        ]);
        
        return $db->lastInsertId();
    }
    
    public static function getAll() {
        $db = getDB();
        $sql = "SELECT s.*, c.class_name, c.class_code, 
                       e.zone_name as evacuation_zone
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                ORDER BY s.last_name, s.first_name";
        return $db->fetchAll($sql);
    }
    
    public static function findById($id) {
        $db = getDB();
        $sql = "SELECT s.*, c.class_name, c.class_code, c.teacher_id,
                       e.zone_name as evacuation_zone, e.zone_code, e.description as zone_description
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                WHERE s.id = ?";
        return $db->fetchOne($sql, [$id]);
    }
    
    public static function findByStudentId($student_id) {
        $db = getDB();
        $sql = "SELECT * FROM students WHERE student_id = ?";
        return $db->fetchOne($sql, [$student_id]);
    }
    
    public static function findByUserId($user_id) {
        $db = getDB();
        $sql = "SELECT s.*, c.class_name, c.class_code,
                       e.zone_name as evacuation_zone, e.zone_code, e.description as zone_description
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN evacuation_zones e ON c.evacuation_zone_id = e.id
                WHERE s.user_id = ?";
        return $db->fetchOne($sql, [$user_id]);
    }
    
    public static function getByClassId($class_id) {
        $db = getDB();
        $sql = "SELECT * FROM students WHERE class_id = ? ORDER BY last_name, first_name";
        return $db->fetchAll($sql, [$class_id]);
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
        
        $sql = "UPDATE students SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $db->execute($sql, $values);
    }
    
    public static function delete($id) {
        $db = getDB();
        $sql = "DELETE FROM students WHERE id = ?";
        return $db->execute($sql, [$id]);
    }
    
    public static function getCount() {
        $db = getDB();
        $sql = "SELECT COUNT(*) as count FROM students";
        $result = $db->fetchOne($sql);
        return $result['count'];
    }
    
    public static function importFromCSV($file_path) {
        $results = ['success' => 0, 'errors' => []];
        
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            $header = fgetcsv($handle);
            $row_num = 1;
            
            while (($data = fgetcsv($handle)) !== FALSE) {
                $row_num++;
                try {
                    $student_data = [
                        'student_id' => $data[0],
                        'first_name' => $data[1],
                        'last_name' => $data[2],
                        'email' => $data[3] ?? null,
                        'grade_level' => $data[4] ?? null,
                        'guardian_name' => $data[5] ?? null,
                        'guardian_phone' => $data[6] ?? null,
                        'medical_notes' => $data[7] ?? null,
                        'class_id' => !empty($data[8]) ? $data[8] : null
                    ];
                    
                    self::create($student_data);
                    $results['success']++;
                } catch (Exception $e) {
                    $results['errors'][] = "Row $row_num: " . $e->getMessage();
                }
            }
            fclose($handle);
        }
        
        return $results;
    }
}
