<?php
// PHP7 Legacy Project - Main Entry Point
// This code contains deprecated features that will cause issues in PHP8

session_start();

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: home.php');
    exit();
}

// Using deprecated each() function - works in PHP7, fatal error in PHP8
$config = array('title' => 'Legacy PHP7 App', 'version' => '1.0');
while (list($key, $value) = each($config)) {
    // This will cause a fatal error in PHP8 as each() is removed
}

// Using deprecated mysql_get_client_info() - works in PHP7, fatal error in PHP8
if (function_exists('mysql_get_client_info')) {
    $mysql_version = mysql_get_client_info();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP7 Legacy Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>Legacy PHP7 Login System</h2>
            <p class="warning">⚠️ This application uses deprecated PHP7 features!</p>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="error">Invalid username or password!</div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    <small>Use: admin</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <small>Use: password</small>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
            <div class="info">
                <h3>PHP Version Info:</h3>
                <p>Current PHP Version: <?php echo PHP_VERSION; ?></p>
                <p>This app is designed for PHP7 and will break in PHP8!</p>
            </div>
        </div>
    </div>
</body>
</html>