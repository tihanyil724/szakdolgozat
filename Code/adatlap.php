<?php
// 1. Munkamenet és biztonság
session_start();
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Ellenőrizzük, hogy kaptunk-e beteg ID-t
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: betegkereso.php");
    exit();
}
$bt_id = (int)$_GET['id'];

// 3. Adatbázis kapcsolat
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

// 4. ALAPADATOK ÉS SZOBA LEKÉRDEZÉSE
try {
    $stmt = $pdo->prepare("
        SELECT b.*, sz.szobaszam, sz.emelet, sz.tipus 
        FROM betegek b 
        LEFT JOIN szobak sz ON b.sz_id = sz.sz_id 
        WHERE b.bt_id = ?
    ");
    $stmt->execute([$bt_id]);
    $beteg = $stmt->fetch();
    
    if (!$beteg) {
        die("A keresett beteg nem található a rendszerben!");
    }

    // Életkor kiszámítása
    $szul_ido = new DateTime($beteg['szuldatum']);
    $most = new DateTime();
    $eletkor = $most->diff($szul_ido)->y;

} catch (\PDOException $e) {
    die("Hiba az alapadatok lekérdezésekor: " . $e->getMessage());
}

// 5. GYÓGYSZEREK LEKÉRDEZÉSE
try {
    $stmt = $pdo->prepare("
        SELECT g.nev, g.hatoanyag, gs.adagolas, gs.beadas 
        FROM gyogyszereles gs 
        JOIN gyogyszer g ON gs.gy_id = g.gy_id 
        WHERE gs.bt_id = ?
    ");
    $stmt->execute([$bt_id]);
    $gyogyszerek = $stmt->fetchAll();
} catch (\PDOException $e) {
    $gyogyszerek = [];
}

// 6. MŰTÉTEK LEKÉRDEZÉSE
try {
    $stmt = $pdo->prepare("
        SELECT m.leiras, m.idopont, m.altatas, o.nev as orvos_nev 
        FROM mutet m 
        LEFT JOIN orvosok o ON m.o_id = o.o_id 
        WHERE m.bt_id = ? 
        ORDER BY m.idopont DESC
    ");
    $stmt->execute([$bt_id]);
    $mutetek = $stmt->fetchAll();
} catch (\PDOException $e) {
    $mutetek = [];
}

// 7. MÉRÉSEK LEKÉRDEZÉSE (Csak az utolsó 5)
try {
    $stmt = $pdo->prepare("
    SELECT 
        m.vernyomas, 
        m.pulzus, 
        m.veroxigen, 
        m.homerseklet, 
        m.idopont, 
        f.nev AS merest_vegezte 
    FROM meresek m 
    JOIN felhasznalok f ON m.f_id = f.f_id 
    WHERE m.bt_id = ? 
    ORDER BY m.idopont DESC 
    LIMIT 5
    ");
    $stmt->execute([$bt_id]);
    $meresek = $stmt->fetchAll();
} catch (\PDOException $e) {
    $meresek = [];
}

// 8. HTML felület behívása
include 'adatlap.html';
?>