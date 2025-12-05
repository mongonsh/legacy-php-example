<?php
// PHP7 Legacy Login Handler
// This file contains multiple deprecated features that will fail in PHP8

session_start();

// Using deprecated create_function() - removed in PHP8
$validator = create_function('$str', 'return strlen($str) > 0;');

// Using deprecated each() function in a while loop
$credentials = array('admin' => 'password', 'user' => 'test123');
reset($credentials); // Reset array pointer for each()

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Using deprecated each() function - fatal error in PHP8
    $found = false;
    while (list($user, $pass) = each($credentials)) {
        if ($username === $user && $password === $pass) {
            $found = true;
            break;
        }
    }
    
    // Using deprecated mysql_escape_string() - removed in PHP8
    if (function_exists('mysql_escape_string')) {
        $safe_username = mysql_escape_string($username);
    } else {
        $safe_username = $username;
    }
    
    // Using deprecated split() function - removed in PHP8
    if (function_exists('split')) {
        $username_parts = split('@', $username);
    }
    
    // Validate using deprecated create_function
    if ($validator($username) && $validator($password) && $found) {
        // Login successful
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $safe_username;
        $_SESSION['login_time'] = time();
        
        // Using deprecated ereg() function - removed in PHP8
        if (function_exists('ereg')) {
            if (ereg('^[a-zA-Z0-9]+$', $username)) {
                $_SESSION['username_valid'] = true;
            }
        }
        
        header('Location: home.php');
        exit();
    } else {
        // Login failed
        header('Location: index.php?error=1');
        exit();
    }
} else {
    // Direct access, redirect to login
    header('Location: index.php');
    exit();
}

// This code will never be reached but contains more deprecated functions
// Using deprecated mcrypt functions - removed in PHP8
if (function_exists('mcrypt_encrypt')) {
    $encrypted = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, 'secret', 'data', MCRYPT_MODE_ECB);
}

// Using deprecated __autoload function - removed in PHP8
function __autoload($class) {
    include $class . '.php';
}

?>