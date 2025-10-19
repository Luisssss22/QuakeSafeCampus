<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/ClassModel.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('teacher');

$page_title = 'Teacher Dashboard';

$teacher_id = $_SESSION['user_id'];
$classes = ClassModel::getByTeacherId($teacher_id);
$active_drills = Drill::getActive();
$upcoming_drills = Drill::getUpcoming();

$unaccounted_students = [];
foreach ($active_drills as $drill) {
    $unaccounted = AttendanceRecord::getUnaccounted($drill['id']);
    foreach ($unaccounted as $student) {
        if ($student['teacher_id'] == $teacher_id) {
            $unaccounted_students[] = array_merge($student, ['drill_name' => $drill['drill_name']]);
        }
    }
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li class="active"><a href="/teacher/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/teacher/classes.php">📚 My Classes</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Teacher Dashboard</h1>
            <p>Welcome, <?php echo escapeOutput($_SESSION['full_name']); ?></p>
        </div>
        
        <?php if (!empty($unaccounted_students)): ?>
        <div class="alert alert-warning">
            <h3>⚠️ Unaccounted Students in Active Drills</h3>
            <ul>
                <?php foreach ($unaccounted_students as $student): ?>
                <li>
                    <?php echo escapeOutput($student['first_name'] . ' ' . $student['last_name']); ?>
                    (<?php echo escapeOutput($student['class_name']); ?>) -
                    <em><?php echo escapeOutput($student['drill_name']); ?></em>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h2>My Classes</h2>
            </div>
            <div class="card-body">
                <?php if (empty($classes)): ?>
                    <p>No classes assigned yet.</p>
                <?php else: ?>
                <div class="class-grid">
                    <?php foreach ($classes as $class): ?>
                    <div class="class-card">
                        <h3><?php echo escapeOutput($class['class_name']); ?></h3>
                        <p>Code: <?php echo escapeOutput($class['class_code']); ?></p>
                        <p>Students: <?php echo $class['student_count']; ?></p>
                        <p>Evacuation Zone: <?php echo escapeOutput($class['evacuation_zone'] ?? 'Not assigned'); ?></p>
                        <?php if (!empty($active_drills)): ?>
                        <a href="/teacher/attendance.php?class_id=<?php echo $class['id']; ?>&drill_id=<?php echo $active_drills[0]['id']; ?>" 
                           class="btn btn-primary btn-block">📝 Take Attendance</a>
                        <?php else: ?>
                        <a href="/teacher/class_students.php?id=<?php echo $class['id']; ?>" 
                           class="btn btn-secondary btn-block">👥 View Students</a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($active_drills)): ?>
        <div class="card">
            <div class="card-header">
                <h2>🚨 Active Drills</h2>
            </div>
            <div class="card-body">
                <?php foreach ($active_drills as $drill): ?>
                <div class="drill-alert">
                    <h3><?php echo escapeOutput($drill['drill_name']); ?></h3>
                    <p><?php echo escapeOutput(ucfirst($drill['drill_type'])); ?> - <?php echo formatDate($drill['scheduled_date'], 'M d, Y h:i A'); ?></p>
                    <p><strong>Action Required:</strong> Mark attendance for your classes</p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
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
                            <th>Scheduled Date</th>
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
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
