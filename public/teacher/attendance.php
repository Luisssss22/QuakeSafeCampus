<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Student.php';
require_once __DIR__ . '/../../app/models/ClassModel.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('teacher');

$class_id = $_GET['class_id'] ?? null;
$drill_id = $_GET['drill_id'] ?? null;

if (!$class_id || !$drill_id) {
    die('Class ID and Drill ID required');
}

$class = ClassModel::findById($class_id);
if (!$class || $class['teacher_id'] != $_SESSION['user_id']) {
    die('Access denied. You are not authorized to access this class.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'mark') {
    header('Content-Type: application/json');
    
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit();
    }
    
    $student_id = $_POST['student_id'] ?? null;
    $status = $_POST['status'] ?? 'unaccounted';
    $location = $_POST['location'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    try {
        $student = Student::findById($student_id);
        if (!$student || $student['class_id'] != $class_id) {
            throw new Exception('Student does not belong to this class');
        }
        
        $class = ClassModel::findById($class_id);
        if (!$class || $class['teacher_id'] != $_SESSION['user_id']) {
            throw new Exception('You are not authorized to mark attendance for this class');
        }
        
        AttendanceRecord::markAttendance(
            $drill_id,
            $student_id,
            $status,
            $_SESSION['user_id'],
            $location,
            $notes
        );
        
        Log::create($_SESSION['user_id'], 'MARK_ATTENDANCE', 'attendance', $student_id, 
                   "Marked student as $status during drill $drill_id");
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit();
}

$students = Student::getByClassId($class_id);
$drill = Drill::findById($drill_id);
$csrf_token = generateCSRFToken();

$page_title = 'Mark Attendance';

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="main-content full-width">
        <div class="page-header">
            <h1>Mark Attendance</h1>
            <p>Drill: <?php echo escapeOutput($drill['drill_name']); ?></p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Students</h2>
                <span id="status-indicator" class="status-indicator">Ready</span>
            </div>
            <div class="card-body">
                <div class="attendance-grid">
                    <?php foreach ($students as $student): ?>
                    <div class="attendance-card" id="student-<?php echo $student['id']; ?>" data-student-id="<?php echo $student['id']; ?>">
                        <div class="student-info">
                            <h3><?php echo escapeOutput($student['first_name'] . ' ' . $student['last_name']); ?></h3>
                            <p>ID: <?php echo escapeOutput($student['student_id']); ?></p>
                            <?php if ($student['medical_notes']): ?>
                            <p class="medical-note">🏥 <?php echo escapeOutput($student['medical_notes']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="attendance-buttons">
                            <button class="btn btn-success mark-btn" data-status="safe">✅ Safe</button>
                            <button class="btn btn-warning mark-btn" data-status="unaccounted">⚠️ Unaccounted</button>
                            <button class="btn btn-danger mark-btn" data-status="injured">🏥 Injured</button>
                        </div>
                        <div class="attendance-status" style="display:none;">
                            <span class="status-badge"></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.mark-btn').forEach(button => {
    button.addEventListener('click', function() {
        const card = this.closest('.attendance-card');
        const studentId = card.dataset.studentId;
        const status = this.dataset.status;
        
        const formData = new FormData();
        formData.append('action', 'mark');
        formData.append('student_id', studentId);
        formData.append('status', status);
        formData.append('location', 'Marked by teacher');
        formData.append('csrf_token', '<?php echo $csrf_token; ?>');
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                card.classList.add('marked-' + status);
                card.querySelector('.attendance-status').style.display = 'block';
                card.querySelector('.status-badge').textContent = status.toUpperCase();
                card.querySelector('.status-badge').className = 'status-badge badge-' + status;
                card.querySelector('.attendance-buttons').style.display = 'none';
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
