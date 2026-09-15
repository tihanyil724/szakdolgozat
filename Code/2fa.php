<?php
session_start();

// Ha nem ment át az 1. lépésen (jelszó), visszadobjuk a loginra
if (!isset($_SESSION['2fa_temp_user_id'])) {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$db   = 'szakdoga';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $beirt_kod = trim($_POST['otp_kod'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM felhasznalok WHERE f_id = ?");
    $stmt->execute([$_SESSION['2fa_temp_user_id']]);
    $user_data = $stmt->fetch();

    $most = date('Y-m-d H:i:s');

    if ($user_data && 
        $user_data['ketfaktoros_kod'] !== null && 
        $user_data['ketfaktoros_kod'] === $beirt_kod && 
        $user_data['ketfaktoros_lejarat'] >= $most) {
        
        // Kód azonnali érvénytelenítése az adatbázisban (véd az újrafelhasználás ellen)
        $clear_stmt = $pdo->prepare("UPDATE felhasznalok SET ketfaktoros_kod = NULL, ketfaktoros_lejarat = NULL WHERE f_id = f_id"); // javítva a biztonságos kötésre
        $clear_stmt = $pdo->prepare("UPDATE felhasznalok SET ketfaktoros_kod = NULL, ketfaktoros_lejarat = NULL WHERE f_id = ?");
        $clear_stmt->execute([$user_data['f_id']]);

        // Végleges bejelentkeztetési session beállítása
        unset($_SESSION['2fa_temp_user_id']);
        unset($_SESSION['2fa_debug_kod']);

        $_SESSION['user_id']       = $user_data['f_id'];
        $_SESSION['user_name']     = $user_data['nev'];
        $_SESSION['jogosultsag']   = $user_data['jogosultsag'];
        $_SESSION['last_activity'] = time();

        header("Location: kezdolap.php");
        exit();
    } else {
        $error_message = "A megadott biztonsági kód érvénytelen vagy lejárt!";
    }
}

// Megjelenítés a közös login.html fájl segítségével
include 'login.html';
?>