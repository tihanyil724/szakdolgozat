<?php
session_start();

// admin jogosultság ss bejelentkezés ellenőrzése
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
    $nev = trim($_POST['nev'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefonszam = trim($_POST['telefonszam'] ?? '');
    $osztaly = trim($_POST['osztaly'] ?? '');
    $szakkepzettseg = trim($_POST['szakkepzettseg'] ?? '');
    $felhasznalonev = trim($_POST['felhasznalonev'] ?? '');
    $jelszo = $_POST['jelszo'] ?? '';
    $jogosultsag = $_POST['szerep'] ?? '';
    $statusz = $_POST['statusz'] ?? '';

    if (
        $nev !== '' &&
        $email !== '' &&
        $telefonszam !== '' &&
        $felhasznalonev !== '' &&
        $jelszo !== '' &&
        $jogosultsag !== '' &&
        $statusz !== ''
    ) {
        try {
            // egyedi felhasználónév ellenörzése
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM felhasznalok WHERE felhasznalonev = ?");
            $check_stmt->execute([$felhasznalonev]);

            if ((int)$check_stmt->fetchColumn() > 0) {
                $uzenet = "Ez a felhasználónév már foglalt! Kérlek válassz másikat.";
                $uzenet_tipus = 'error';
            } else {
                $jelszo_hash = password_hash($jelszo, PASSWORD_DEFAULT);

                $sql = "
                    INSERT INTO felhasznalok
                        (nev, email, telefonszam, osztaly, szakkepzettseg, felhasznalonev, jelszo, jogosultsag, statusz)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nev,
                    $email,
                    $telefonszam,
                    $osztaly,
                    $szakkepzettseg,
                    $felhasznalonev,
                    $jelszo_hash,
                    $jogosultsag,
                    $statusz
                ]);

                $uzenet = "Az új felhasználó ({$nev}) sikeresen regisztrálásra került!";
                $uzenet_tipus = 'success';
            }
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $uzenet = "Hiba történt a mentés során.";
            $uzenet_tipus = 'error';
        }
    } else {
        $uzenet = "Kérlek, tölts ki minden kötelező mezőt a regisztrációhoz!";
        $uzenet_tipus = 'error';
    }
}

include 'ujfelhasznalo.html';
