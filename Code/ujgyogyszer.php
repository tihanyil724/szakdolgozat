<?php
session_start();

// admin jogosultság és bejelentkezés ellenőrzése
if (empty($_SESSION['user_id']) || ($_SESSION['jogosultsag'] ?? '') !== 'Admin') {
    header("Location: login.php?error=unauthorized");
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
    // mindkét kulcsot elfogadom, ha valahol régi form-nev maradt
    $nev = trim($_POST['nev'] ?? $_POST['gyogyszer_nev'] ?? '');
    $hatoanyag = trim($_POST['hatoanyag'] ?? '');
    $kiszereles = trim($_POST['kiszereles'] ?? '');
    $tarolas = trim($_POST['tarolas'] ?? '');

    if ($nev !== '' && $hatoanyag !== '' && $kiszereles !== '' && $tarolas !== '') {
        try {
            // duplikált készítmény kiszűrése név alapján
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM gyogyszer WHERE nev = ?");
            $check_stmt->execute([$nev]);

            if ((int)$check_stmt->fetchColumn() > 0) {
                $uzenet = "Ez a gyógyszer már szerepel a nyilvántartásban!";
                $uzenet_tipus = 'error';
            } else {
                $sql = "
                    INSERT INTO gyogyszer (nev, hatoanyag, kiszereles, tarolas)
                    VALUES (?, ?, ?, ?)
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nev, $hatoanyag, $kiszereles, $tarolas]);

                $uzenet = "Az új készítmény ({$nev}) sikeresen rögzítve lett a gyógyszertörzsbe!";
                $uzenet_tipus = 'success';
            }
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $uzenet = "Hiba történt a mentés során.";
            $uzenet_tipus = 'error';
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden mezőt a gyógyszer rögzítéséhez!";
        $uzenet_tipus = 'error';
    }
}

include 'ujgyogyszer.html';
