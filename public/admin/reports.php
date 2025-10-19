<?php
session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/controllers/auth.php';
require_once __DIR__ . '/../../app/models/Drill.php';
require_once __DIR__ . '/../../app/models/AttendanceRecord.php';
require_once __DIR__ . '/../../app/models/Student.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

requireRole('admin');

$page_title = 'Reports';

if (isset($_GET['export']) && $_GET['export'] === 'drill' && isset($_GET['drill_id'])) {
    $drill_id = $_GET['drill_id'];
    $drill = Drill::findById($drill_id);
    $attendance = AttendanceRecord::getByDrillId($drill_id);
    
    $headers = ['Student ID', 'First Name', 'Last Name', 'Class', 'Status', 'Location', 'Marked By', 'Time', 'Notes'];
    $data = [];
    
    foreach ($attendance as $record) {
        $data[] = [
            $record['student_id'],
            $record['first_name'],
            $record['last_name'],
            $record['class_name'] ?? 'N/A',
            $record['status'],
            $record['location'] ?? 'N/A',
            $record['marked_by_name'] ?? 'N/A',
            $record['marked_at'] ?? 'N/A',
            $record['notes'] ?? ''
        ];
    }
    
    exportToCSV($data, 'drill_report_' . $drill_id . '_' . date('Y-m-d') . '.csv', $headers);
}

$drills = Drill::getAll();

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
            <li><a href="/admin/drills.php">🚨 Manage Drills</a></li>
            <li class="active"><a href="/admin/reports.php">📈 Reports</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Reports & Analytics</h1>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Drill Reports</h2>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Drill Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total Students</th>
                            <th>Safe</th>
                            <th>Unaccounted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($drills as $drill): ?>
                        <tr>
                            <td><?php echo escapeOutput($drill['drill_name']); ?></td>
                            <td><?php echo formatDate($drill['scheduled_date'], 'M d, Y'); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($drill['status']); ?>">
                                <?php echo ucfirst($drill['status']); ?>
                            </span></td>
                            <td><?php echo $drill['total_marked'] ?? 0; ?></td>
                            <td><?php echo $drill['safe_count'] ?? 0; ?></td>
                            <td><?php echo $drill['unaccounted_count'] ?? 0; ?></td>
                            <td>
                                <a href="/admin/drill_attendance.php?id=<?php echo $drill['id']; ?>" class="btn btn-sm">View</a>
                                <a href="?export=drill&drill_id=<?php echo $drill['id']; ?>" class="btn btn-sm btn-success">📥 Export CSV</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Summary Statistics</h2>
            </div>
            <div class="card-body">
                <?php
                $drill_stats = Drill::getStats();
                $total_students = Student::getCount();
                ?>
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
                            <h3><?php echo $drill_stats['total_drills'] ?? 0; ?></h3>
                            <p>Total Drills</p>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon">✅</div>
                        <div class="kpi-content">
                            <h3><?php echo $drill_stats['completed_drills'] ?? 0; ?></h3>
                            <p>Completed Drills</p>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon">📅</div>
                        <div class="kpi-content">
                            <h3><?php echo $drill_stats['scheduled_drills'] ?? 0; ?></h3>
                            <p>Scheduled Drills</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../app/views/layouts/footer.php'; ?>
