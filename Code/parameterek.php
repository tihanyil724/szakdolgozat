<?php
// 1. Munkamenet indítása és biztonsági kapu
session_start();
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Adatbázis kapcsolat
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
    die("Adatbázis kapcsolódási hiba: " . $e->getMessage());
}

$uzenet = '';
$uzenet_tipus = ''; // 'success' vagy 'error'

// 3. Űrlap feldolgozása (Ha a felhasználó rányomott a Mentés gombra)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bt_id = $_POST['beteg_id'] ?? '';
    $vernyomas = trim($_POST['vernyomas'] ?? '');
    $pulzus = (int)($_POST['pulzus'] ?? 0);
    $veroxigen = (int)($_POST['veroxigen'] ?? 0);
    $homerseklet = trim($_POST['homerseklet'] ?? '');
    
    // Aktuális ápoló azonosítója a munkamenetből
    $f_id = $_SESSION['user_id'];

    if (!empty($bt_id) && !empty($vernyomas) && $pulzus > 0 && $veroxigen > 0 && !empty($homerseklet)) {
        try {
            // A NOW() automatikusan berakja a mentés pillanatának pontos dátumát és idejét
            $stmt = $pdo->prepare("INSERT INTO meresek (bt_id, f_id, vernyomas, pulzus, veroxigen, homerseklet, idopont) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$bt_id, $f_id, $vernyomas, $pulzus, $veroxigen, $homerseklet]);
            
            $uzenet = "A vitális paraméterek sikeresen rögzítésre kerültek!";
            $uzenet_tipus = "success";
        } catch (\PDOException $e) {
            $uzenet = "Hiba történt az adatbázisba mentés során: " . $e->getMessage();
            $uzenet_tipus = "error";
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden mezőt a rögzítéshez!";
        $uzenet_tipus = "error";
    }
}

// 4. Betegek lekérdezése a legördülő választóhoz
try {
    $betegek_stmt = $pdo->query("SELECT bt_id, nev, taj FROM betegek ORDER BY nev ASC");
    $betegek_lista = $betegek_stmt->fetchAll();
} catch (\PDOException $e) {
    $betegek_lista = [];
}

// 5. HTML betöltése
include 'parameterek.html';
?>