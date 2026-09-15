<?php
session_start();
// Összes session változó törlése
$_SESSION = array();

// Ha van munkamenet cookie, azt is megsemmisítjük
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// A session teljes megsemmisítése
session_destroy();

// Visszadobjuk a bejelentkező oldalra
header("Location: login.php");
exit();