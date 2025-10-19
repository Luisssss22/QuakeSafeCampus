<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Student.php';
require_once __DIR__ . '/../../app/models/ClassModel.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Manage Students';
$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        if ($action === 'create') {
            try {
                $data = [
                    'student_id' => sanitizeInput($_POST['student_id']),
                    'first_name' => sanitizeInput($_POST['first_name']),
                    'last_name' => sanitizeInput($_POST['last_name']),
                    'email' => sanitizeInput($_POST['email']),
                    'class_id' => !empty($_POST['class_id']) ? $_POST['class_id'] : null,
                    'grade_level' => sanitizeInput($_POST['grade_level']),
                    'guardian_name' => sanitizeInput($_POST['guardian_name']),
                    'guardian_phone' => sanitizeInput($_POST['guardian_phone']),
                    'medical_notes' => sanitizeInput($_POST['medical_notes'])
                ];
                
                $id = Student::create($data);
                Log::create($_SESSION['user_id'], 'CREATE_STUDENT', 'student', $id, 'Created student: ' . $data['first_name'] . ' ' . $data['last_name']);
                $message = 'Student created successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error creating student: ' . $e->getMessage();
            }
        } elseif ($action === 'update') {
            try {
                $id = $_POST['id'];
                $data = [
                    'student_id' => sanitizeInput($_POST['student_id']),
                    'first_name' => sanitizeInput($_POST['first_name']),
                    'last_name' => sanitizeInput($_POST['last_name']),
                    'email' => sanitizeInput($_POST['email']),
                    'class_id' => !empty($_POST['class_id']) ? $_POST['class_id'] : null,
                    'grade_level' => sanitizeInput($_POST['grade_level']),
                    'guardian_name' => sanitizeInput($_POST['guardian_name']),
                    'guardian_phone' => sanitizeInput($_POST['guardian_phone']),
                    'medical_notes' => sanitizeInput($_POST['medical_notes'])
                ];
                
                Student::update($id, $data);
                Log::create($_SESSION['user_id'], 'UPDATE_STUDENT', 'student', $id, 'Updated student');
                $message = 'Student updated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error updating student: ' . $e->getMessage();
            }
        } elseif ($action === 'delete') {
            try {
                $id = $_POST['id'];
                Student::delete($id);
                Log::create($_SESSION['user_id'], 'DELETE_STUDENT', 'student', $id, 'Deleted student');
                $message = 'Student deleted successfully';
            } catch (Exception $e) {
                $error = 'Error deleting student: ' . $e->getMessage();
            }
        } elseif ($action === 'import') {
            try {
                $file_path = uploadFile($_FILES['csv_file'], ['csv']);
                $results = Student::importFromCSV($file_path);
                unlink($file_path);
                
                $message = "Import completed: {$results['success']} students added";
                if (!empty($results['errors'])) {
                    $error = "Errors: " . implode('; ', array_slice($results['errors'], 0, 5));
                }
                Log::create($_SESSION['user_id'], 'IMPORT_STUDENTS', 'student', null, "Imported {$results['success']} students");
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Import error: ' . $e->getMessage();
            }
        }
    }
}

$students = Student::getAll();
$classes = ClassModel::getAll();
$csrf_token = generateCSRFToken();

if ($action === 'edit' && isset($_GET['id'])) {
    $edit_student = Student::findById($_GET['id']);
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/admin/users.php">👥 Manage Users</a></li>
            <li class="active"><a href="/admin/students.php">🎓 Manage Students</a></li>
            <li><a href="/admin/classes.php">📚 Manage Classes</a></li>
            <li><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Manage Students</h1>
            <div>
                <a href="?action=new" class="btn btn-primary">➕ Add Student</a>
                <a href="?action=import" class="btn btn-secondary">📤 Import CSV</a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escapeOutput($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
        <?php endif; ?>
        
        <?php if ($action === 'list'): ?>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th>Class</th>
                            <th>Evacuation Zone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo escapeOutput($student['student_id']); ?></td>
                            <td><?php echo escapeOutput($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td><?php echo escapeOutput($student['grade_level'] ?? 'N/A'); ?></td>
                            <td><?php echo escapeOutput($student['class_name'] ?? 'Unassigned'); ?></td>
                            <td><?php echo escapeOutput($student['evacuation_zone'] ?? 'N/A'); ?></td>
                            <td>
                                <a href="?action=edit&id=<?php echo $student['id']; ?>" class="btn btn-sm">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php elseif ($action === 'new' || $action === 'edit'): ?>
        <div class="card">
            <div class="card-header">
                <h2><?php echo $action === 'new' ? 'Add New Student' : 'Edit Student'; ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=<?php echo $action === 'new' ? 'create' : 'update'; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_id">Student ID *</label>
                            <input type="text" name="student_id" required 
                                   value="<?php echo escapeOutput($edit_student['student_id'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" name="first_name" required
                                   value="<?php echo escapeOutput($edit_student['first_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" name="last_name" required
                                   value="<?php echo escapeOutput($edit_student['last_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email"
                                   value="<?php echo escapeOutput($edit_student['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="grade_level">Grade Level</label>
                            <input type="text" name="grade_level"
                                   value="<?php echo escapeOutput($edit_student['grade_level'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="class_id">Class</label>
                            <select name="class_id">
                                <option value="">Unassigned</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?php echo $class['id']; ?>"
                                    <?php echo (isset($edit_student['class_id']) && $edit_student['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($class['class_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="guardian_name">Guardian Name</label>
                            <input type="text" name="guardian_name"
                                   value="<?php echo escapeOutput($edit_student['guardian_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="guardian_phone">Guardian Phone</label>
                            <input type="tel" name="guardian_phone"
                                   value="<?php echo escapeOutput($edit_student['guardian_phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="medical_notes">Medical Notes</label>
                        <textarea name="medical_notes" rows="3"><?php echo escapeOutput($edit_student['medical_notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Student</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        
        <?php elseif ($action === 'import'): ?>
        <div class="card">
            <div class="card-header">
                <h2>Import Students from CSV</h2>
            </div>
            <div class="card-body">
                <p>CSV format: student_id, first_name, last_name, email, grade_level, guardian_name, guardian_phone, medical_notes, class_id</p>
                <form method="POST" enctype="multipart/form-data" action="?action=import">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="csv_file">Select CSV File</label>
                        <input type="file" name="csv_file" accept=".csv" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Upload and Import</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
