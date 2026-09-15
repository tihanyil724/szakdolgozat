<?php
// 1. Munkamenet indítása és biztonsági kapu
session_start();
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Adatbázis kapcsolat (PDO)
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

// 3. Szobák és foglaltság lekérdezése
// A LEFT JOIN biztosítja, hogy az üres szobák is megjelenjenek a listában.
$query = "
    SELECT 
        s.sz_id, 
        s.szobaszam, 
        s.emelet, 
        s.kapacitas, 
        s.tipus,
        COUNT(b.bt_id) AS foglalt_agyak
    FROM szobak s
    LEFT JOIN betegek b ON s.sz_id = b.sz_id
    GROUP BY s.sz_id, s.szobaszam, s.emelet, s.kapacitas, s.tipus
    ORDER BY s.szobaszam ASC
";

try {
    $stmt = $pdo->query($query);
    $szobak_lista = $stmt->fetchAll();
} catch (\PDOException $e) {
    // Ha bármi hiba van a lekérdezéssel, üres listát adunk vissza, hogy ne omoljon össze az oldal
    $szobak_lista = []; 
}

// 4. A HTML felület behívása
include 'szobak.html';
?>