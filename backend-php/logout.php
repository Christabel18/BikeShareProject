<?php
session_start();

// Unset all session variables
$_SESSION = array();

// In order to fully log out the user, this deletes the session cookie.
// If session cookies are left, user remains logged in and when attempting 
// to login again, session cookie will be used without needing user authentication.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session.
session_destroy();

// Redirect to front_page.php after logout
header('Location: front_page.php');
exit();

?>
