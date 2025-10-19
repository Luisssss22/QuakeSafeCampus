<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Student.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('student');

$page_title = 'Student Dashboard';

$student = Student::findByUserId($_SESSION['user_id']);

if (!$student) {
    die('Student profile not found. Please contact your administrator.');
}

$attendance_history = AttendanceRecord::getByStudentId($student['id']);
$upcoming_drills = Drill::getUpcoming();

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li class="active"><a href="/student/dashboard.php">📊 Dashboard</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Student Dashboard</h1>
            <p>Welcome, <?php echo escapeOutput($student['first_name']); ?>!</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>My Profile</h2>
            </div>
            <div class="card-body">
                <div class="profile-info">
                    <div class="info-row">
                        <span class="label">Student ID:</span>
                        <span class="value"><?php echo escapeOutput($student['student_id']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span class="value"><?php echo escapeOutput($student['first_name'] . ' ' . $student['last_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Grade Level:</span>
                        <span class="value"><?php echo escapeOutput($student['grade_level'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Class:</span>
                        <span class="value"><?php echo escapeOutput($student['class_name'] ?? 'Not assigned'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>📍 My Evacuation Zone</h2>
            </div>
            <div class="card-body">
                <?php if ($student['evacuation_zone']): ?>
                <div class="evacuation-info">
                    <h3><?php echo escapeOutput($student['evacuation_zone']); ?></h3>
                    <p><strong>Zone Code:</strong> <?php echo escapeOutput($student['zone_code']); ?></p>
                    <p><?php echo escapeOutput($student['zone_description'] ?? ''); ?></p>
                    <div class="instructions">
                        <h4>Emergency Instructions:</h4>
                        <ol>
                            <li>Stay calm and follow your teacher's instructions</li>
                            <li>Proceed to <?php echo escapeOutput($student['evacuation_zone']); ?> using the designated route</li>
                            <li>Stay with your class and wait for attendance to be taken</li>
                            <li>Do not leave the evacuation zone until instructed</li>
                        </ol>
                    </div>
                </div>
                <?php else: ?>
                    <p>No evacuation zone assigned yet. Please contact your teacher.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>📅 Upcoming Drills</h2>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_drills)): ?>
                    <p>No upcoming drills scheduled.</p>
                <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Drill Name</th>
                            <th>Type</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcoming_drills as $drill): ?>
                        <tr>
                            <td><?php echo escapeOutput($drill['drill_name']); ?></td>
                            <td><?php echo escapeOutput(ucfirst($drill['drill_type'])); ?></td>
                            <td><?php echo formatDate($drill['scheduled_date'], 'M d, Y h:i A'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>📊 My Attendance History</h2>
            </div>
            <div class="card-body">
                <?php if (empty($attendance_history)): ?>
                    <p>No attendance records yet.</p>
                <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Drill Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_history as $record): ?>
                        <tr>
                            <td><?php echo escapeOutput($record['drill_name']); ?></td>
                            <td><?php echo formatDate($record['scheduled_date'], 'M d, Y'); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($record['status']); ?>">
                                <?php echo ucfirst($record['status']); ?>
                            </span></td>
                            <td><?php echo escapeOutput($record['location'] ?? 'N/A'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
