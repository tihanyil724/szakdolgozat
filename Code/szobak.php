<?php
session_start();

if (empty($_SESSION['user_id'])) {
    // csak bejelentkezett felhasználó nézheti meg a szobákat
    header("Location: login.php");
    exit;
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// left join miatt az üres szobak is benne maradnak a listában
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
    error_log($e->getMessage());
    $szobak_lista = [];
}

include 'szobak.html';
