<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    unset($_SESSION['2fa_temp_user_id']);
    unset($_SESSION['2fa_debug_kod']);
}

// Adatbázis kapcsolat 
$host    = 'localhost';
$db      = 'szakdoga';
$user    = 'root';
$pass    = '';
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
    die("Adatbázis-kapcsolódási hiba: " . $e->getMessage());
}

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

// 1. NORMÁL BEJELENTKEZÉS
    if (isset($_POST['login_btn'])) {
        // trim() mindkét mezőre, hogy a másolási szóköz ne okozzon hibát!
        $felh   = trim($_POST['username'] ?? '');
        $jelszo = trim($_POST['password'] ?? '');

        // Keresés FELHASZNÁLÓNÉV VAGY E-MAIL alapján 
        $stmt = $pdo->prepare("SELECT * FROM felhasznalok WHERE felhasznalonev = ? OR email = ?");
        $stmt->execute([$felh, $felh]);
        $user_data = $stmt->fetch(); 

        $sikeres_belepes = false;

        if ($user_data) {
            // 1. Ellenőrzés modern hash-sel
            if (password_verify($jelszo, $user_data['jelszo'])) {
                $sikeres_belepes = true;
            } 
            // 2. Ellenőrzés sima szöveges jelszóval (ha még régi formátumban maradt)
            elseif ($jelszo === $user_data['jelszo']) {
                $sikeres_belepes = true;
                // Automatikus frissítés hashelt formátumra az adatbázisban
                $uj_hash = password_hash($jelszo, PASSWORD_DEFAULT);
                $update_pw = $pdo->prepare("UPDATE felhasznalok SET jelszo = ? WHERE f_id = ?");
                $update_pw->execute([$uj_hash, $user_data['f_id']]);
            }
        }

        if ($sikeres_belepes) {
            // 6 jegyű kód generálása
            $otp_kod = (string)random_int(100000, 999999);
            $lejarat = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            // Mentés az adatbázisba
            $update_stmt = $pdo->prepare("UPDATE felhasznalok SET ketfaktoros_kod = ?, ketfaktoros_lejarat = ? WHERE f_id = ?");
            $update_stmt->execute([$otp_kod, $lejarat, $user_data['f_id']]);

            // Átmeneti session a 2FA lépéshez
            $_SESSION['2fa_temp_user_id'] = $user_data['f_id'];
            $_SESSION['2fa_debug_kod']    = $otp_kod;

            header("Location: 2fa.php");
            exit();
        } else {
            $error_message = "Hibás felhasználónév vagy jelszó!";
        }
    }
    // 2. ELFELEJTETT JELSZÓ
    if (isset($_POST['forgot_btn'])) {
        $email = trim($_POST['reset_email'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Kérjük, adjon meg egy érvényes e-mail címet!";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM felhasznalok WHERE email = ?");
            $stmt->execute([$email]);
            $user_data = $stmt->fetch();

            if ($user_data) {
                // Kriptográfiailag biztonságosabb 8 karakteres véletlen jelszó generálása
                $karakterek = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                $uj_jelszo  = '';
                $max_index  = strlen($karakterek) - 1;
                for ($i = 0; $i < 8; $i++) {
                    $uj_jelszo .= $karakterek[random_int(0, $max_index)];
                }

                // JAVÍTÁS: Jelszó biztonságos hashelése adatbázisba mentés előtt
                $uj_jelszo_hash = password_hash($uj_jelszo, PASSWORD_DEFAULT);

                $update_stmt = $pdo->prepare("UPDATE felhasznalok SET jelszo = ? WHERE f_id = ?");
                $update_stmt->execute([$uj_jelszo_hash, $user_data['f_id']]);
            }
        }
    }
}

include 'login.html';
?>