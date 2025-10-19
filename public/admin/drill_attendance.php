<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole(['admin', 'teacher']);

$drill_id = $_GET['id'] ?? null;

if (!$drill_id) {
    die('Drill ID required');
}

$drill = Drill::findById($drill_id);
if (!$drill) {
    die('Drill not found');
}

$page_title = 'Drill Attendance: ' . $drill['drill_name'];

$attendance = AttendanceRecord::getByDrillId($drill_id);
$stats = AttendanceRecord::getDrillStats($drill_id);

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1><?php echo escapeOutput($drill['drill_name']); ?></h1>
            <p><?php echo formatDate($drill['scheduled_date'], 'F d, Y h:i A'); ?></p>
            <span class="badge <?php echo getStatusBadgeClass($drill['status']); ?>">
                <?php echo ucfirst($drill['status']); ?>
            </span>
        </div>
        
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon">✅</div>
                <div class="kpi-content">
                    <h3><?php echo $stats['safe'] ?? 0; ?></h3>
                    <p>Safe</p>
                </div>
            </div>
            <div class="kpi-card alert">
                <div class="kpi-icon">⚠️</div>
                <div class="kpi-content">
                    <h3><?php echo $stats['unaccounted'] ?? 0; ?></h3>
                    <p>Unaccounted</p>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon">🏥</div>
                <div class="kpi-content">
                    <h3><?php echo $stats['injured'] ?? 0; ?></h3>
                    <p>Injured</p>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon">🔍</div>
                <div class="kpi-content">
                    <h3><?php echo $stats['missing'] ?? 0; ?></h3>
                    <p>Missing</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Attendance Records</h2>
                <button class="btn btn-sm" onclick="window.location.reload()">🔄 Refresh</button>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Marked By</th>
                            <th>Time</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance as $record): ?>
                        <tr class="<?php echo $record['status']; ?>">
                            <td><?php echo escapeOutput($record['student_id']); ?></td>
                            <td>
                                <?php echo escapeOutput($record['first_name'] . ' ' . $record['last_name']); ?>
                                <?php if ($record['medical_notes']): ?>
                                <span class="medical-alert" title="<?php echo escapeOutput($record['medical_notes']); ?>">🏥</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo escapeOutput($record['class_name'] ?? 'N/A'); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($record['status']); ?>">
                                <?php echo ucfirst($record['status']); ?>
                            </span></td>
                            <td><?php echo escapeOutput($record['location'] ?? 'N/A'); ?></td>
                            <td><?php echo escapeOutput($record['marked_by_name'] ?? 'N/A'); ?></td>
                            <td><?php echo $record['marked_at'] ? timeAgo($record['marked_at']) : 'N/A'; ?></td>
                            <td><?php echo escapeOutput($record['notes'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
setInterval(function() {
    if ('<?php echo $drill['status']; ?>' === 'active') {
        window.location.reload();
    }
}, 10000);
</script>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
