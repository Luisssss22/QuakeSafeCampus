<?php
/**
 * Login Page
 */

session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/controllers/auth.php';
require_once __DIR__ . '/../app/helpers/security.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $result = login($username, $password);
        
        if ($result['success']) {
            header('Location: /index.php');
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>🏫 USAT</h1>
                <p>Earthquake Preparedness System</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="/login.php" class="login-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required autofocus 
                           placeholder="Enter your username or email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="demo-credentials">
                <p><strong>Demo Credentials:</strong></p>
                <p>Admin: admin / admin123</p>
                <p>Teacher: teacher1 / admin123</p>
                <p>Student: student1 / admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
