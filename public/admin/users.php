<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/models/Log.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Manage Users';
$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        if ($action === 'create') {
            try {
                $password = $_POST['password'];
                if (!validatePassword($password)) {
                    throw new Exception('Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters');
                }
                
                $id = User::create(
                    sanitizeInput($_POST['username']),
                    sanitizeInput($_POST['email']),
                    $password,
                    sanitizeInput($_POST['role']),
                    sanitizeInput($_POST['full_name'])
                );
                
                Log::create($_SESSION['user_id'], 'CREATE_USER', 'user', $id, 'Created user: ' . $_POST['username']);
                $message = 'User created successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error creating user: ' . $e->getMessage();
            }
        } elseif ($action === 'update') {
            try {
                $id = $_POST['id'];
                $data = [
                    'username' => sanitizeInput($_POST['username']),
                    'email' => sanitizeInput($_POST['email']),
                    'role' => sanitizeInput($_POST['role']),
                    'full_name' => sanitizeInput($_POST['full_name'])
                ];
                
                if (!empty($_POST['password'])) {
                    User::updatePassword($id, $_POST['password']);
                }
                
                User::update($id, $data);
                Log::create($_SESSION['user_id'], 'UPDATE_USER', 'user', $id, 'Updated user');
                $message = 'User updated successfully';
                $action = 'list';
            } catch (Exception $e) {
                $error = 'Error updating user: ' . $e->getMessage();
            }
        } elseif ($action === 'delete') {
            try {
                $id = $_POST['id'];
                if ($id == $_SESSION['user_id']) {
                    throw new Exception('Cannot delete your own account');
                }
                User::delete($id);
                Log::create($_SESSION['user_id'], 'DELETE_USER', 'user', $id, 'Deleted user');
                $message = 'User deleted successfully';
            } catch (Exception $e) {
                $error = 'Error deleting user: ' . $e->getMessage();
            }
        }
    }
}

$users = User::getAll();
$csrf_token = generateCSRFToken();

if ($action === 'edit' && isset($_GET['id'])) {
    $edit_user = User::findById($_GET['id']);
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li class="active"><a href="/admin/users.php">👥 Manage Users</a></li>
            <li><a href="/admin/students.php">🎓 Manage Students</a></li>
            <li><a href="/admin/classes.php">📚 Manage Classes</a></li>
            <li><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Manage Users</h1>
            <a href="?action=new" class="btn btn-primary">➕ Add User</a>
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
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo escapeOutput($user['username']); ?></td>
                            <td><?php echo escapeOutput($user['full_name']); ?></td>
                            <td><?php echo escapeOutput($user['email']); ?></td>
                            <td><span class="badge role-badge <?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span></td>
                            <td><?php echo formatDate($user['created_at'], 'M d, Y'); ?></td>
                            <td>
                                <a href="?action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm">Edit</a>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
                                </form>
                                <?php endif; ?>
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
                <h2><?php echo $action === 'new' ? 'Add New User' : 'Edit User'; ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=<?php echo $action === 'new' ? 'create' : 'update'; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" name="username" required
                                   value="<?php echo escapeOutput($edit_user['username'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" name="email" required
                                   value="<?php echo escapeOutput($edit_user['email'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" name="full_name" required
                                   value="<?php echo escapeOutput($edit_user['full_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select name="role" required>
                                <option value="admin" <?php echo (isset($edit_user) && $edit_user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="teacher" <?php echo (isset($edit_user) && $edit_user['role'] === 'teacher') ? 'selected' : ''; ?>>Teacher</option>
                                <option value="student" <?php echo (isset($edit_user) && $edit_user['role'] === 'student') ? 'selected' : ''; ?>>Student</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <?php echo $action === 'new' ? '*' : '(leave blank to keep current)'; ?></label>
                        <input type="password" name="password" <?php echo $action === 'new' ? 'required' : ''; ?>>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save User</button>
                        <a href="?action=list" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
