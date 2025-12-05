<?php
// PHP7 Legacy Home Page
// Contains deprecated features that will cause warnings/errors in PHP8

session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

// Using deprecated each() function to iterate through session data
$session_data = $_SESSION;
reset($session_data);
$session_info = array();
while (list($key, $value) = each($session_data)) {
    if ($key !== 'logged_in') {
        $session_info[$key] = $value;
    }
}

// Using deprecated eregi() function - removed in PHP8
if (function_exists('eregi')) {
    $is_admin = eregi('admin', $_SESSION['username']);
} else {
    $is_admin = false;
}

// Using deprecated mysql functions - removed in PHP8
if (function_exists('mysql_connect')) {
    // This will cause a fatal error in PHP8
    $connection = mysql_connect('localhost', 'root', 'password');
    if ($connection) {
        mysql_select_db('legacy_db');
        $result = mysql_query('SELECT NOW() as current_time');
        if ($result) {
            $row = mysql_fetch_array($result);
            $db_time = $row['current_time'];
        }
        mysql_close($connection);
    }
}

// Using deprecated split() function - removed in PHP8
if (function_exists('split')) {
    $time_parts = split(' ', date('Y-m-d H:i:s'));
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - PHP7 Legacy App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="welcome-box">
            <h1>🎉 Welcome to the Legacy PHP7 Application!</h1>
            
            <div class="user-info">
                <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p>You have successfully logged in to this legacy PHP7 application.</p>
                
                <?php if ($is_admin): ?>
                    <div class="admin-badge">👑 Administrator</div>
                <?php endif; ?>
            </div>
            
            <div class="session-info">
                <h3>Session Information:</h3>
                <ul>
                    <?php foreach ($session_info as $key => $value): ?>
                        <li><strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="warning-box">
                <h3>⚠️ PHP8 Compatibility Warning</h3>
                <p>This application uses the following deprecated PHP7 features:</p>
                <ul>
                    <li><code>each()</code> function - Removed in PHP8</li>
                    <li><code>create_function()</code> - Removed in PHP8</li>
                    <li><code>mysql_*()</code> functions - Removed in PHP8</li>
                    <li><code>ereg*()</code> functions - Removed in PHP8</li>
                    <li><code>split()</code> function - Removed in PHP8</li>
                    <li><code>mcrypt_*()</code> functions - Removed in PHP8</li>
                    <li><code>__autoload()</code> function - Removed in PHP8</li>
                </ul>
                <p><strong>Running this on PHP8 will result in fatal errors!</strong></p>
            </div>
            
            <div class="system-info">
                <h3>System Information:</h3>
                <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                <p><strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['login_time']); ?></p>
                <?php if (isset($db_time)): ?>
                    <p><strong>Database Time:</strong> <?php echo $db_time; ?></p>
                <?php endif; ?>
            </div>
            
            <div class="actions">
                <a href="?logout=1" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>