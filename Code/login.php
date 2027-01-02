<?php
session_start();

require_once __DIR__ . '/mail.php';

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // Ha visszaáll a loginra, töröljük a félbehagyott 2FA állapotot
    unset($_SESSION['2fa_temp_user_id'], $_SESSION['2fa_debug_kod']);
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sima bejelentkezés
    if (isset($_POST['login_btn'])) {
        $felh = trim($_POST['username'] ?? '');
        $jelszo = trim($_POST['password'] ?? '');

        $stmt = $pdo->prepare(
            "SELECT f_id, nev, felhasznalonev, email, jelszo
             FROM felhasznalok
             WHERE felhasznalonev = ? OR email = ?"
        );
        $stmt->execute([$felh, $felh]);
        $user_data = $stmt->fetch();

        $sikeres_belepes = false;

        if ($user_data) {
            if (password_verify($jelszo, $user_data['jelszo'])) {
                $sikeres_belepes = true;
            } elseif ($jelszo === $user_data['jelszo']) {
                // Régebbi sima szöveges jelszavak átállítása hash-re
                $sikeres_belepes = true;
                $uj_hash = password_hash($jelszo, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE felhasznalok SET jelszo = ? WHERE f_id = ?")
                    ->execute([$uj_hash, $user_data['f_id']]);
            }
        }

        if ($sikeres_belepes) {
            $otp_kod = (string) random_int(100000, 999999);
            $lejarat = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            $pdo->prepare(
                "UPDATE felhasznalok SET ketfaktoros_kod = ?, ketfaktoros_lejarat = ? WHERE f_id = ?"
            )->execute([$otp_kod, $lejarat, $user_data['f_id']]);

            $cimzettNev = !empty($user_data['nev'])
                ? (string) $user_data['nev']
                : (string) $user_data['felhasznalonev'];

            if (
                empty($user_data['email']) ||
                !sendTwoFactorMail((string) $user_data['email'], $cimzettNev, $otp_kod, 5)
            ) {
                $error_message = "Nem sikerült elküldeni a kétfaktoros e-mailt.";
            } else {
                $_SESSION['2fa_temp_user_id'] = $user_data['f_id'];
                $_SESSION['2fa_debug_kod'] = $otp_kod;

                header("Location: 2fa.php");
                exit;
            }
        } else {
            $error_message = "Hibás felhasználónév vagy jelszó!";
        }
    }

    // Elfelejtett jelszó: új ideiglenes jelszó generálása és hashelve mentése
    if (isset($_POST['forgot_btn'])) {
        $email = trim($_POST['reset_email'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Kérjük, adjon meg egy érvényes e-mail címet!";
        } else {
            $stmt = $pdo->prepare("SELECT f_id FROM felhasznalok WHERE email = ?");
            $stmt->execute([$email]);
            $user_data = $stmt->fetch();

            if ($user_data) {
                $karakterek = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                $uj_jelszo = '';
                $max_index = strlen($karakterek) - 1;
                for ($i = 0; $i < 8; $i++) {
                    $uj_jelszo .= $karakterek[random_int(0, $max_index)];
                }

                $uj_jelszo_hash = password_hash($uj_jelszo, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE felhasznalok SET jelszo = ? WHERE f_id = ?")
                    ->execute([$uj_jelszo_hash, $user_data['f_id']]);
            }

            $success_message = "Ha a megadott e-mail cím szerepel a rendszerben, elindítottuk a jelszó-visszaállítást.";
        }
    }
}

include 'login.html';
