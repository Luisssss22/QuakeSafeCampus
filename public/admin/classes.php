<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/ClassModel.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/models/EvacuationZone.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Manage Classes';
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
                    'class_name' => sanitizeInput($_POST['class_name']),
                    'class_code' => sanitizeInput($_POST['class_code']),
                    'teacher_id' => !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null,
                    'evacuation_zone_id' => !empty($_POST['evacuation_zone_id']) ? $_POST['evacuation_zone_id'] : null,
                    'grade_level' => sanitizeInput($_POST['grade_level']),
                    'room_number' => sanitizeInput($_POST['room_number'])
                ];
                
                $id = ClassModel::create($data);
                Log::create($_SESSION['user_id'], 'CREATE_CLASS', 'class', $id, 'Created class: ' . $data['class_name']);
                $message = 'Class created successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error creating class: ' . $e->getMessage();
            }
        } elseif ($action === 'update') {
            try {
                $id = $_POST['id'];
                $data = [
                    'class_name' => sanitizeInput($_POST['class_name']),
                    'class_code' => sanitizeInput($_POST['class_code']),
                    'teacher_id' => !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null,
                    'evacuation_zone_id' => !empty($_POST['evacuation_zone_id']) ? $_POST['evacuation_zone_id'] : null,
                    'grade_level' => sanitizeInput($_POST['grade_level']),
                    'room_number' => sanitizeInput($_POST['room_number'])
                ];
                
                ClassModel::update($id, $data);
                Log::create($_SESSION['user_id'], 'UPDATE_CLASS', 'class', $id, 'Updated class');
                $message = 'Class updated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error updating class: ' . $e->getMessage();
            }
        } elseif ($action === 'delete') {
            try {
                $id = $_POST['id'];
                ClassModel::delete($id);
                Log::create($_SESSION['user_id'], 'DELETE_CLASS', 'class', $id, 'Deleted class');
                $message = 'Class deleted successfully';
            } catch (Exception $e) {
                $error = 'Error deleting class: ' . $e->getMessage();
            }
        }
    }
}

$classes = ClassModel::getAll();
$teachers = User::getAll('teacher');
$zones = EvacuationZone::getAll();
$csrf_token = generateCSRFToken();

if ($action === 'edit' && isset($_GET['id'])) {
    $edit_class = ClassModel::findById($_GET['id']);
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/admin/users.php">👥 Manage Users</a></li>
            <li><a href="/admin/students.php">🎓 Manage Students</a></li>
            <li class="active"><a href="/admin/classes.php">📚 Manage Classes</a></li>
            <li><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Manage Classes</h1>
            <a href="?action=new" class="btn btn-primary">➕ Add Class</a>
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
                            <th>Class Code</th>
                            <th>Class Name</th>
                            <th>Grade</th>
                            <th>Room</th>
                            <th>Teacher</th>
                            <th>Evacuation Zone</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><?php echo escapeOutput($class['class_code']); ?></td>
                            <td><?php echo escapeOutput($class['class_name']); ?></td>
                            <td><?php echo escapeOutput($class['grade_level'] ?? 'N/A'); ?></td>
                            <td><?php echo escapeOutput($class['room_number'] ?? 'N/A'); ?></td>
                            <td><?php echo escapeOutput($class['teacher_name'] ?? 'Unassigned'); ?></td>
                            <td><?php echo escapeOutput($class['evacuation_zone'] ?? 'N/A'); ?></td>
                            <td><?php echo $class['student_count']; ?></td>
                            <td>
                                <a href="?action=edit&id=<?php echo $class['id']; ?>" class="btn btn-sm">Edit</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="id" value="<?php echo $class['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?')">Delete</button>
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
                <h2><?php echo $action === 'new' ? 'Add New Class' : 'Edit Class'; ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=<?php echo $action === 'new' ? 'create' : 'update'; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_class['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="class_code">Class Code *</label>
                            <input type="text" name="class_code" required
                                   value="<?php echo escapeOutput($edit_class['class_code'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="class_name">Class Name *</label>
                            <input type="text" name="class_name" required
                                   value="<?php echo escapeOutput($edit_class['class_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="grade_level">Grade Level</label>
                            <input type="text" name="grade_level"
                                   value="<?php echo escapeOutput($edit_class['grade_level'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="room_number">Room Number</label>
                            <input type="text" name="room_number"
                                   value="<?php echo escapeOutput($edit_class['room_number'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher_id">Assign Teacher</label>
                            <select name="teacher_id">
                                <option value="">No teacher assigned</option>
                                <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>"
                                    <?php echo (isset($edit_class['teacher_id']) && $edit_class['teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($teacher['full_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="evacuation_zone_id">Evacuation Zone</label>
                            <select name="evacuation_zone_id">
                                <option value="">No zone assigned</option>
                                <?php foreach ($zones as $zone): ?>
                                <option value="<?php echo $zone['id']; ?>"
                                    <?php echo (isset($edit_class['evacuation_zone_id']) && $edit_class['evacuation_zone_id'] == $zone['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($zone['zone_name'] . ' (' . $zone['zone_code'] . ')'); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Class</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
