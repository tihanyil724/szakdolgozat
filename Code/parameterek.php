<?php
session_start();

if (empty($_SESSION['user_id'])) {
    // csak bejelentkezett felhasználó rögzíthet mérést
    header("Location: login.php");
    exit;
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$uzenet = '';
$uzenet_tipus = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bt_id = (int)($_POST['beteg_id'] ?? 0);
    $vernyomas = trim($_POST['vernyomas'] ?? '');
    $pulzus = (int)($_POST['pulzus'] ?? 0);
    $veroxigen = (int)($_POST['veroxigen'] ?? 0);
    $homerseklet = trim($_POST['homerseklet'] ?? '');
    $f_id = (int)$_SESSION['user_id'];

    if ($bt_id > 0 && $vernyomas !== '' && $pulzus > 0 && $veroxigen > 0 && $homerseklet !== '') {
        try {
            // időpontot a szerver oldali NOW()-val rögzítem
            $stmt = $pdo->prepare("
                INSERT INTO meresek (bt_id, f_id, vernyomas, pulzus, veroxigen, homerseklet, idopont)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$bt_id, $f_id, $vernyomas, $pulzus, $veroxigen, $homerseklet]);

            $uzenet = "A vitális paraméterek sikeresen rögzítésre kerültek!";
            $uzenet_tipus = 'success';
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $uzenet = "Hiba történt az adatbázisba mentés során.";
            $uzenet_tipus = 'error';
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden mezőt a rögzítéshez!";
        $uzenet_tipus = 'error';
    }
}

// beteglista a legördülőhöz
try {
    $betegek_stmt = $pdo->query("SELECT bt_id, nev, taj FROM betegek ORDER BY nev ASC");
    $betegek_lista = $betegek_stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $betegek_lista = [];
}

include 'parameterek.html';
