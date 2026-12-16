<?php
session_start();

if (empty($_SESSION['2fa_user_id'])) {
    // ha valaki közvetlenül nyitná meg az oldalt visszairányítás
    header("Location: login.php");
    exit;
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$hiba = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kod = trim($_POST['otp_kod'] ?? '');

    $stmt = $pdo->prepare("SELECT f_id, nev, jogosultsag, ketfaktoros_kod, ketfaktoros_lejarat FROM felhasznalok WHERE f_id = ?");
    $stmt->execute([$_SESSION['2fa_user_id']]);
    $felhasznalo = $stmt->fetch();

    // kód egyezés és lejárat vizsgálata
    if ($felhasznalo && $felhasznalo['ketfaktoros_kod'] === $kod && strtotime($felhasznalo['ketfaktoros_lejarat']) >= time()) {
        // egyszeri kód törlése
        $pdo->prepare("UPDATE felhasznalok SET ketfaktoros_kod = NULL, ketfaktoros_lejarat = NULL WHERE f_id = ?")
            ->execute([$felhasznalo['f_id']]);

        // ideiglenes adatok törlése, végleges munkamenet indítása
        unset($_SESSION['2fa_user_id'], $_SESSION['2fa_debug_kod']);

        $_SESSION['user_id'] = $felhasznalo['f_id'];
        $_SESSION['user_name'] = $felhasznalo['nev'];
        $_SESSION['jogosultsag'] = $felhasznalo['jogosultsag'];
        $_SESSION['last_activity'] = time();

        header("Location: kezdolap.php");
        exit;
    }

    $hiba = "A megadott biztonsági kód érvénytelen vagy lejárt!";
}

include 'login.html';
