<?php
session_start();

if (empty($_SESSION['user_id'])) {
    // bejelentkezés nálkül ne lehessen megnyitni az adatlapot
    header("Location: login.php");
    exit;
}

if (empty($_GET['id'])) {
    // id hiányában vissza a keresőre
    header("Location: betegkereso.php");
    exit;
}

$bt_id = (int)$_GET['id'];

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

try {
    // beteg alapadatainak és szobájának lekérdezése
    $stmt = $pdo->prepare("
        SELECT b.*, sz.szobaszam, sz.emelet, sz.tipus
        FROM betegek b
        LEFT JOIN szobak sz ON b.sz_id = sz.sz_id
        WHERE b.bt_id = ?
    ");
    $stmt->execute([$bt_id]);
    $beteg = $stmt->fetch();

    if (!$beteg) {
        die("Nincs ilyen beteg.");
    }

    // életkor számolása a születési dátumbol
    $eletkor = (new DateTime($beteg['szuldatum']))->diff(new DateTime())->y;

    // gyógyszer lekérése
    $stmt = $pdo->prepare("
        SELECT g.nev, g.hatoanyag, gs.adagolas, gs.beadas
        FROM gyogyszereles gs
        JOIN gyogyszer g ON gs.gy_id = g.gy_id
        WHERE gs.bt_id = ?
    ");
    $stmt->execute([$bt_id]);
    $gyogyszerek = $stmt->fetchAll();

    // műtétek lekérése időrendi sorrendben
    $stmt = $pdo->prepare("
        SELECT m.leiras, m.idopont, m.altatas, o.nev AS orvos_nev
        FROM mutet m
        LEFT JOIN orvosok o ON m.o_id = o.o_id
        WHERE m.bt_id = ?
        ORDER BY m.idopont DESC
    ");
    $stmt->execute([$bt_id]);
    $mutetek = $stmt->fetchAll();

    // utolsó 5 mérés megjelenítése
    $stmt = $pdo->prepare("
        SELECT m.vernyomas, m.pulzus, m.veroxigen, m.homerseklet, m.idopont, f.nev AS merest_vegezte
        FROM meresek m
        JOIN felhasznalok f ON m.f_id = f.f_id
        WHERE m.bt_id = ?
        ORDER BY m.idopont DESC
        LIMIT 5
    ");
    $stmt->execute([$bt_id]);
    $meresek = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    die("Hiba tortent az adatok betoltese kozben.");
}

include 'adatlap.html';
