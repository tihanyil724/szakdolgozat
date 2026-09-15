<?php
// 1. Munkamenet indítása és biztonsági kapu
session_start();

// BIZTONSÁGI KAPU: Csak az Admin jöhet be
if (!isset($_SESSION['jogosultsag']) || $_SESSION['jogosultsag'] !== 'Admin') {
    header("Location: login.php?error=unauthorized");
    exit(); 
}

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
$uzenet_tipus = ''; 

// 3. Űrlap feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nev = trim($_POST['nev'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefonszam = trim($_POST['telefonszam'] ?? '');
    $osztaly = trim($_POST['osztaly'] ?? '');
    $szakkepzettseg = trim($_POST['szakkepzettseg'] ?? '');
    $felhasznalonev = trim($_POST['felhasznalonev'] ?? '');
    $jelszo = $_POST['jelszo'] ?? '';
    
    // JAVÍTVA: $_POST['jogosultság'] helyett a HTML-ben szereplő 'szerep' kulcsot olvassuk be!
    $jogosultsag = $_POST['szerep'] ?? ''; 
    $statusz = $_POST['statusz'] ?? '';

    // Validálás
    if (!empty($nev) && !empty($email) && !empty($telefonszam) && !empty($felhasznalonev) && !empty($jelszo) && !empty($jogosultsag) && !empty($statusz)) {
        try {
            
            // Felhasználónév ellenőrzése
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM felhasznalok WHERE felhasznalonev = ?");
            $check_stmt->execute([$felhasznalonev]);
            if ($check_stmt->fetchColumn() > 0) {
                $uzenet = "Ez a felhasználónév már foglalt! Kérlek válassz másikat.";
                $uzenet_tipus = "error";
            } else {
                $sql = "INSERT INTO felhasznalok (nev, email, telefonszam, osztaly, szakkepzettseg, felhasznalonev, jelszo, jogosultsag, statusz) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nev, $email, $telefonszam, $osztaly, $szakkepzettseg, $felhasznalonev, $jelszo, $jogosultsag, $statusz]);
                
                $uzenet = "Az új felhasználó ({$nev}) sikeresen regisztrálásra került!";
                $uzenet_tipus = "success";
            }

        } catch (\PDOException $e) {
            $uzenet = "Hiba történt a mentés során: " . $e->getMessage();
            $uzenet_tipus = "error";
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden kötelező mezőt a regisztrációhoz!";
        $uzenet_tipus = "error";
    }
}

// 4. HTML sablon betöltése
include 'ujfelhasznalo.html';
?>