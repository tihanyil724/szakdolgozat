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

// 3. Űrlap feldolgozása (Ha az admin rányomott a rögzítésre)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Adatok beolvasása az új oszlopnevek alapján (kezeli a 'nev' és 'gyogyszer_nev' form-kulcsot is)
    $nev        = trim($_POST['nev'] ?? $_POST['gyogyszer_nev'] ?? '');
    $hatoanyag  = trim($_POST['hatoanyag'] ?? '');
    $kiszereles = trim($_POST['kiszereles'] ?? '');
    $tarolas    = trim($_POST['tarolas'] ?? '');
    
    // VALIDÁLÁS: JAVÍTVA a hiányzó dollárjel a tarolas előtt és egységesítve a változónevek
    if (!empty($nev) && !empty($hatoanyag) && !empty($kiszereles) && !empty($tarolas)) {
        try {
            
            // ELLENŐRZÉS: Szerepel-e már pontosan ez a gyógyszer név a törzsben?
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM gyogyszer WHERE nev = ?");
            $check_stmt->execute([$nev]);
            
            if ($check_stmt->fetchColumn() > 0) {
                $uzenet = "Ez a gyógyszer már szerepel a nyilvántartásban!";
                $uzenet_tipus = "error";
            } else {
                // Új gyógyszer beszúrása
                $sql = "INSERT INTO gyogyszer (nev, hatoanyag, kiszereles, tarolas) 
                        VALUES (?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                // JAVÍTVA: Beillesztve a hiányzó vesszők a tömb elemei közé
                $stmt->execute([
                    $nev, 
                    $hatoanyag, 
                    $kiszereles, 
                    $tarolas
                ]);
                
                $uzenet = "Az új készítmény ({$nev}) sikeresen rögzítve lett a gyógyszertörzsbe!";
                $uzenet_tipus = "success";
            }

        } catch (\PDOException $e) {
            $uzenet = "Hiba történt a mentés során: " . $e->getMessage();
            $uzenet_tipus = "error";
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden mezőt a gyógyszer rögzítéséhez!";
        $uzenet_tipus = "error";
    }
}

// 4. HTML sablon betöltése
include 'ujgyogyszer.html';
?>