<?php
if (!isset($_SESSION)) {
    session_start();
}
require_once __DIR__ . '/../../../app/helpers/security.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="/index.php">🏫 USAT Earthquake Preparedness</a>
            </div>
            <div class="navbar-menu">
                <span class="navbar-user">
                    <?php echo escapeOutput($_SESSION['full_name'] ?? 'User'); ?>
                    <span class="role-badge <?php echo $_SESSION['role']; ?>">
                        <?php echo ucfirst($_SESSION['role']); ?>
                    </span>
                </span>
                <a href="/logout.php" class="btn btn-sm btn-outline">Logout</a>
            </div>
        </div>
    </nav>
