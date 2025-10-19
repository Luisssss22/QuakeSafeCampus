-- USAT Smart School Earthquake Preparedness System
-- Seed Data - Sample data for testing
-- Run this after schema.sql

-- Insert default admin user
-- Password: admin123 (hashed using PHP password_hash)
INSERT INTO users (username, email, password_hash, role, full_name) VALUES
('admin', 'admin@usat.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator'),
('teacher1', 'teacher1@usat.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'Maria Santos'),
('teacher2', 'teacher2@usat.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'Juan Dela Cruz'),
('student1', 'student1@usat.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Ana Reyes');

-- Insert evacuation zones
INSERT INTO evacuation_zones (zone_name, zone_code, description, capacity, map_image) VALUES
('Front Field', 'ZONE-A', 'Main assembly area at the front field near the flagpole', 200, 'zone_a.png'),
('Basketball Court', 'ZONE-B', 'Covered basketball court area', 150, 'zone_b.png'),
('Parking Lot', 'ZONE-C', 'Open parking lot on the west side', 180, 'zone_c.png'),
('Back Garden', 'ZONE-D', 'Garden area behind the cafeteria', 100, 'zone_d.png');

-- Insert classes
INSERT INTO classes (class_name, class_code, teacher_id, evacuation_zone_id, grade_level, room_number) VALUES
('Grade 7 - Rizal', 'G7-RIZ', 2, 1, '7', 'Room 101'),
('Grade 8 - Bonifacio', 'G8-BON', 3, 2, '8', 'Room 201'),
('Grade 9 - Aguinaldo', 'G9-AGU', 2, 3, '9', 'Room 301'),
('Grade 10 - Mabini', 'G10-MAB', 3, 4, '10', 'Room 401');

-- Insert students
INSERT INTO students (student_id, first_name, last_name, email, class_id, user_id, grade_level, guardian_name, guardian_phone, medical_notes) VALUES
('2024-001', 'Ana', 'Reyes', 'ana.reyes@usat.edu', 1, 4, '7', 'Rosa Reyes', '09171234567', NULL),
('2024-002', 'Pedro', 'Santos', 'pedro.santos@usat.edu', 1, NULL, '7', 'Linda Santos', '09181234567', NULL),
('2024-003', 'Lisa', 'Garcia', 'lisa.garcia@usat.edu', 1, NULL, '7', 'Mario Garcia', '09191234567', 'Asthma - needs inhaler'),
('2024-004', 'Miguel', 'Cruz', 'miguel.cruz@usat.edu', 2, NULL, '8', 'Carmen Cruz', '09201234567', NULL),
('2024-005', 'Sofia', 'Torres', 'sofia.torres@usat.edu', 2, NULL, '8', 'Roberto Torres', '09211234567', NULL),
('2024-006', 'Carlos', 'Mendoza', 'carlos.mendoza@usat.edu', 3, NULL, '9', 'Elena Mendoza', '09221234567', NULL),
('2024-007', 'Isabel', 'Ramos', 'isabel.ramos@usat.edu', 3, NULL, '9', 'Diego Ramos', '09231234567', NULL),
('2024-008', 'Ramon', 'Flores', 'ramon.flores@usat.edu', 4, NULL, '10', 'Gloria Flores', '09241234567', NULL),
('2024-009', 'Maria', 'Lopez', 'maria.lopez@usat.edu', 4, NULL, '10', 'Jose Lopez', '09251234567', NULL),
('2024-010', 'Antonio', 'Diaz', 'antonio.diaz@usat.edu', 1, NULL, '7', 'Teresa Diaz', '09261234567', 'Hearing impaired');

-- Insert sample drills
INSERT INTO drills (drill_name, drill_type, scheduled_date, status, duration_minutes, notes, created_by) VALUES
('Monthly Earthquake Drill - January', 'earthquake', '2025-01-15 10:00:00', 'completed', 15, 'All students accounted for within 12 minutes', 1),
('Fire Drill - January', 'fire', '2025-01-22 14:00:00', 'completed', 10, 'Good response time', 1),
('Earthquake Drill - February', 'earthquake', '2025-02-12 10:00:00', 'scheduled', NULL, 'Monthly scheduled drill', 1),
('Emergency Drill - March', 'earthquake', '2025-03-15 10:00:00', 'scheduled', NULL, 'Quarterly comprehensive drill', 1);

-- Insert sample attendance records for completed drill
INSERT INTO attendance_records (drill_id, student_id, status, marked_by, location, notes) VALUES
(1, 1, 'safe', 2, 'Front Field - Zone A', 'Present and accounted'),
(1, 2, 'safe', 2, 'Front Field - Zone A', 'Present and accounted'),
(1, 3, 'safe', 2, 'Front Field - Zone A', 'Used inhaler, doing well'),
(1, 4, 'safe', 3, 'Basketball Court - Zone B', 'Present and accounted'),
(1, 5, 'safe', 3, 'Basketball Court - Zone B', 'Present and accounted'),
(1, 6, 'safe', 2, 'Parking Lot - Zone C', 'Present and accounted'),
(1, 7, 'safe', 2, 'Parking Lot - Zone C', 'Present and accounted'),
(1, 8, 'safe', 3, 'Back Garden - Zone D', 'Present and accounted'),
(1, 9, 'safe', 3, 'Back Garden - Zone D', 'Present and accounted'),
(1, 10, 'safe', 2, 'Front Field - Zone A', 'Present and accounted');

-- Insert sample logs
INSERT INTO logs (user_id, action, entity_type, entity_id, details) VALUES
(1, 'LOGIN', 'user', 1, 'Admin logged in'),
(2, 'LOGIN', 'user', 2, 'Teacher logged in'),
(1, 'CREATE_DRILL', 'drill', 3, 'Created drill: Earthquake Drill - February'),
(2, 'MARK_ATTENDANCE', 'attendance', 1, 'Marked student as safe during drill'),
(1, 'CREATE_USER', 'user', 2, 'Created teacher account: Maria Santos');
