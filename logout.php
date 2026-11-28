<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $pengaturanCookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $pengaturanCookie['path'],
        $pengaturanCookie['domain'],
        $pengaturanCookie['secure'],
        $pengaturanCookie['httponly']
    );
}
session_destroy();
header('Location: index.php');
exit;
