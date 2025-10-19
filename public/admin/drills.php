<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Manage Drills';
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
                    'drill_name' => sanitizeInput($_POST['drill_name']),
                    'drill_type' => sanitizeInput($_POST['drill_type']),
                    'scheduled_date' => sanitizeInput($_POST['scheduled_date']),
                    'status' => 'scheduled',
                    'notes' => sanitizeInput($_POST['notes']),
                    'created_by' => $_SESSION['user_id']
                ];
                
                $id = Drill::create($data);
                AttendanceRecord::initializeDrillAttendance($id);
                Log::create($_SESSION['user_id'], 'CREATE_DRILL', 'drill', $id, 'Created drill: ' . $data['drill_name']);
                $message = 'Drill created successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error creating drill: ' . $e->getMessage();
            }
        } elseif ($action === 'update') {
            try {
                $id = $_POST['id'];
                $data = [
                    'drill_name' => sanitizeInput($_POST['drill_name']),
                    'drill_type' => sanitizeInput($_POST['drill_type']),
                    'scheduled_date' => sanitizeInput($_POST['scheduled_date']),
                    'status' => sanitizeInput($_POST['status']),
                    'notes' => sanitizeInput($_POST['notes'])
                ];
                
                Drill::update($id, $data);
                Log::create($_SESSION['user_id'], 'UPDATE_DRILL', 'drill', $id, 'Updated drill');
                $message = 'Drill updated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error updating drill: ' . $e->getMessage();
            }
        } elseif ($action === 'delete') {
            try {
                $id = $_POST['id'];
                Drill::delete($id);
                Log::create($_SESSION['user_id'], 'DELETE_DRILL', 'drill', $id, 'Deleted drill');
                $message = 'Drill deleted successfully';
            } catch (Exception $e) {
                $error = 'Error deleting drill: ' . $e->getMessage();
            }
        } elseif ($action === 'activate') {
            try {
                $id = $_POST['id'];
                Drill::update($id, ['status' => 'active']);
                AttendanceRecord::initializeDrillAttendance($id);
                Log::create($_SESSION['user_id'], 'ACTIVATE_DRILL', 'drill', $id, 'Activated drill');
                $message = 'Drill activated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error activating drill: ' . $e->getMessage();
            }
        }
    }
}

$drills = Drill::getAll();
$csrf_token = generateCSRFToken();

if ($action === 'edit' && isset($_GET['id'])) {
    $edit_drill = Drill::findById($_GET['id']);
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/admin/users.php">👥 Manage Users</a></li>
            <li><a href="/admin/students.php">🎓 Manage Students</a></li>
            <li><a href="/admin/classes.php">📚 Manage Classes</a></li>
            <li><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li class="active"><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Manage Drills</h1>
            <a href="?action=new" class="btn btn-primary">➕ Schedule New Drill</a>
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
                            <th>Drill Name</th>
                            <th>Type</th>
                            <th>Scheduled Date</th>
                            <th>Status</th>
                            <th>Safe / Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($drills as $drill): ?>
                        <tr>
                            <td><?php echo escapeOutput($drill['drill_name']); ?></td>
                            <td><?php echo escapeOutput(ucfirst($drill['drill_type'])); ?></td>
                            <td><?php echo formatDate($drill['scheduled_date'], 'M d, Y h:i A'); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($drill['status']); ?>">
                                <?php echo ucfirst($drill['status']); ?>
                            </span></td>
                            <td><?php echo $drill['safe_count'] ?? 0; ?> / <?php echo $drill['total_marked'] ?? 0; ?></td>
                            <td>
                                <?php if ($drill['status'] === 'scheduled'): ?>
                                <form method="POST" style="display:inline;" action="?action=activate">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="id" value="<?php echo $drill['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Activate</button>
                                </form>
                                <?php endif; ?>
                                <a href="/admin/drill_attendance.php?id=<?php echo $drill['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                <a href="?action=edit&id=<?php echo $drill['id']; ?>" class="btn btn-sm">Edit</a>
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
                <h2><?php echo $action === 'new' ? 'Schedule New Drill' : 'Edit Drill'; ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=<?php echo $action === 'new' ? 'create' : 'update'; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_drill['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="drill_name">Drill Name *</label>
                        <input type="text" name="drill_name" required
                               value="<?php echo escapeOutput($edit_drill['drill_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="drill_type">Type *</label>
                            <select name="drill_type" required>
                                <option value="earthquake" <?php echo (isset($edit_drill) && $edit_drill['drill_type'] === 'earthquake') ? 'selected' : ''; ?>>Earthquake</option>
                                <option value="fire" <?php echo (isset($edit_drill) && $edit_drill['drill_type'] === 'fire') ? 'selected' : ''; ?>>Fire</option>
                                <option value="flood" <?php echo (isset($edit_drill) && $edit_drill['drill_type'] === 'flood') ? 'selected' : ''; ?>>Flood</option>
                                <option value="general" <?php echo (isset($edit_drill) && $edit_drill['drill_type'] === 'general') ? 'selected' : ''; ?>>General Emergency</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="scheduled_date">Scheduled Date & Time *</label>
                            <input type="datetime-local" name="scheduled_date" required
                                   value="<?php echo isset($edit_drill) ? formatDate($edit_drill['scheduled_date'], 'Y-m-d\TH:i') : ''; ?>">
                        </div>
                    </div>
                    
                    <?php if ($action === 'edit'): ?>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status">
                            <option value="scheduled" <?php echo $edit_drill['status'] === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                            <option value="active" <?php echo $edit_drill['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="completed" <?php echo $edit_drill['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $edit_drill['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" rows="4"><?php echo escapeOutput($edit_drill['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Drill</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
