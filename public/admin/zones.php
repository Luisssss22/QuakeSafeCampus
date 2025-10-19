<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/EvacuationZone.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Manage Evacuation Zones';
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
                    'zone_name' => sanitizeInput($_POST['zone_name']),
                    'zone_code' => sanitizeInput($_POST['zone_code']),
                    'description' => sanitizeInput($_POST['description']),
                    'capacity' => intval($_POST['capacity']),
                    'map_image' => sanitizeInput($_POST['map_image'])
                ];
                
                $id = EvacuationZone::create($data);
                Log::create($_SESSION['user_id'], 'CREATE_ZONE', 'zone', $id, 'Created zone: ' . $data['zone_name']);
                $message = 'Evacuation zone created successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error creating zone: ' . $e->getMessage();
            }
        } elseif ($action === 'update') {
            try {
                $id = $_POST['id'];
                $data = [
                    'zone_name' => sanitizeInput($_POST['zone_name']),
                    'zone_code' => sanitizeInput($_POST['zone_code']),
                    'description' => sanitizeInput($_POST['description']),
                    'capacity' => intval($_POST['capacity']),
                    'map_image' => sanitizeInput($_POST['map_image'])
                ];
                
                EvacuationZone::update($id, $data);
                Log::create($_SESSION['user_id'], 'UPDATE_ZONE', 'zone', $id, 'Updated zone');
                $message = 'Evacuation zone updated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error updating zone: ' . $e->getMessage();
            }
        } elseif ($action === 'delete') {
            try {
                $id = $_POST['id'];
                EvacuationZone::delete($id);
                Log::create($_SESSION['user_id'], 'DELETE_ZONE', 'zone', $id, 'Deleted zone');
                $message = 'Evacuation zone deleted successfully';
            } catch (Exception $e) {
                $error = 'Error deleting zone: ' . $e->getMessage();
            }
        }
    }
}

$zones = EvacuationZone::getAll();
$csrf_token = generateCSRFToken();

if ($action === 'edit' && isset($_GET['id'])) {
    $edit_zone = EvacuationZone::findById($_GET['id']);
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
            <li class="active"><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Manage Evacuation Zones</h1>
            <a href="?action=new" class="btn btn-primary">➕ Add Zone</a>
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
                            <th>Zone Code</th>
                            <th>Zone Name</th>
                            <th>Description</th>
                            <th>Capacity</th>
                            <th>Classes Assigned</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($zones as $zone): ?>
                        <tr>
                            <td><?php echo escapeOutput($zone['zone_code']); ?></td>
                            <td><?php echo escapeOutput($zone['zone_name']); ?></td>
                            <td><?php echo escapeOutput(substr($zone['description'] ?? '', 0, 50)); ?></td>
                            <td><?php echo $zone['capacity']; ?></td>
                            <td><?php echo $zone['class_count']; ?></td>
                            <td>
                                <a href="?action=edit&id=<?php echo $zone['id']; ?>" class="btn btn-sm">Edit</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="id" value="<?php echo $zone['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this zone?')">Delete</button>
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
                <h2><?php echo $action === 'new' ? 'Add New Evacuation Zone' : 'Edit Evacuation Zone'; ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=<?php echo $action === 'new' ? 'create' : 'update'; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_zone['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="zone_code">Zone Code *</label>
                            <input type="text" name="zone_code" required
                                   value="<?php echo escapeOutput($edit_zone['zone_code'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="zone_name">Zone Name *</label>
                            <input type="text" name="zone_name" required
                                   value="<?php echo escapeOutput($edit_zone['zone_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="capacity">Capacity</label>
                            <input type="number" name="capacity"
                                   value="<?php echo escapeOutput($edit_zone['capacity'] ?? 0); ?>">
                        </div>
                        <div class="form-group">
                            <label for="map_image">Map Image Filename</label>
                            <input type="text" name="map_image"
                                   value="<?php echo escapeOutput($edit_zone['map_image'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" rows="4"><?php echo escapeOutput($edit_zone['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Zone</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
