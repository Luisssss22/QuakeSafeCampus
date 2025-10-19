<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Student.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Admin Dashboard';

$total_students = Student::getCount();
$drill_stats = Drill::getStats();
$active_drills = Drill::getActive();
$upcoming_drills = Drill::getUpcoming();

$unaccounted_total = 0;
foreach ($active_drills as $drill) {
    $stats = AttendanceRecord::getDrillStats($drill['id']);
    $unaccounted_total += $stats['unaccounted'] ?? 0;
}

include __DIR__ . '/../../app/views/layouts/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <ul class="nav-menu">
            <li class="active"><a href="/admin/dashboard.php">📊 Dashboard</a></li>
            <li><a href="/admin/users.php">👥 Manage Users</a></li>
            <li><a href="/admin/students.php">🎓 Manage Students</a></li>
            <li><a href="/admin/classes.php">📚 Manage Classes</a></li>
            <li><a href="/admin/zones.php">📍 Evacuation Zones</a></li>
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Admin Dashboard</h1>
            <p>Earthquake Preparedness System Overview</p>
        </div>
        
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon">🎓</div>
                <div class="kpi-content">
                    <h3><?php echo $total_students; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            
            <div class="kpi-card">
                <div class="kpi-icon">🚨</div>
                <div class="kpi-content">
                    <h3><?php echo $drill_stats['active_drills'] ?? 0; ?></h3>
                    <p>Active Drills</p>
                </div>
            </div>
            
            <div class="kpi-card <?php echo $unaccounted_total > 0 ? 'alert' : ''; ?>">
                <div class="kpi-icon">⚠️</div>
                <div class="kpi-content">
                    <h3><?php echo $unaccounted_total; ?></h3>
                    <p>Unaccounted Students</p>
                </div>
            </div>
            
            <div class="kpi-card">
                <div class="kpi-icon">✅</div>
                <div class="kpi-content">
                    <h3><?php echo $drill_stats['completed_drills'] ?? 0; ?></h3>
                    <p>Completed Drills</p>
                </div>
            </div>
        </div>
        
        <?php if (!empty($active_drills)): ?>
        <div class="card">
            <div class="card-header">
                <h2>🚨 Active Drills (Real-Time Status)</h2>
                <button class="btn btn-sm" id="refreshStatus">🔄 Refresh</button>
            </div>
            <div class="card-body">
                <?php foreach ($active_drills as $drill): 
                    $drill_stats_detail = AttendanceRecord::getDrillStats($drill['id']);
                ?>
                <div class="drill-status" id="drill-<?php echo $drill['id']; ?>">
                    <h3><?php echo escapeOutput($drill['drill_name']); ?></h3>
                    <div class="progress-bars">
                        <div class="stat-row">
                            <span>Safe:</span>
                            <div class="progress">
                                <div class="progress-bar success" style="width: <?php echo ($drill_stats_detail['total_students'] > 0) ? ($drill_stats_detail['safe'] / $drill_stats_detail['total_students'] * 100) : 0; ?>%">
                                    <?php echo $drill_stats_detail['safe']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="stat-row">
                            <span>Unaccounted:</span>
                            <div class="progress">
                                <div class="progress-bar warning" style="width: <?php echo ($drill_stats_detail['total_students'] > 0) ? ($drill_stats_detail['unaccounted'] / $drill_stats_detail['total_students'] * 100) : 0; ?>%">
                                    <?php echo $drill_stats_detail['unaccounted']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="/admin/drill_attendance.php?id=<?php echo $drill['id']; ?>" class="btn btn-sm btn-primary">View Details</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h2>📅 Upcoming Drills</h2>
                <a href="/admin/drills.php" class="btn btn-sm btn-primary">Manage All Drills</a>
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
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcoming_drills as $drill): ?>
                        <tr>
                            <td><?php echo escapeOutput($drill['drill_name']); ?></td>
                            <td><?php echo escapeOutput(ucfirst($drill['drill_type'])); ?></td>
                            <td><?php echo formatDate($drill['scheduled_date'], 'M d, Y h:i A'); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($drill['status']); ?>">
                                <?php echo ucfirst($drill['status']); ?>
                            </span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="/admin/drills.php?action=new" class="btn btn-primary">➕ Schedule New Drill</a>
                <a href="/admin/students.php?action=import" class="btn btn-secondary">📤 Import Students</a>
                <a href="/admin/reports.php" class="btn btn-secondary">📊 Generate Report</a>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('refreshStatus')?.addEventListener('click', function() {
    window.location.reload();
});

setInterval(function() {
    if (document.querySelectorAll('.drill-status').length > 0) {
        window.location.reload();
    }
}, 30000);
</script>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
