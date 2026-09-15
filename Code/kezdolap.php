<?php
// 1. Munkamenet és biztonsági kapu
session_start();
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

// 3. Alap statisztikák a kártyákhoz
$betegek_szama = $pdo->query("SELECT COUNT(*) FROM betegek")->fetchColumn();
$foglalt_agyak = $pdo->query("SELECT COUNT(*) FROM betegek")->fetchColumn();
$mai_meresek = $pdo->query("SELECT COUNT(*) FROM meresek WHERE DATE(idopont) = CURDATE()")->fetchColumn();

// 4. Kritikus riasztások feldolgozása 
$stmt = $pdo->query("
    SELECT m.vernyomas, m.pulzus, m.veroxigen, m.homerseklet, m.idopont, b.nev, b.bt_id, sz.szobaszam, f.nev as merte
    FROM meresek m 
    JOIN betegek b ON m.bt_id = b.bt_id 
    LEFT JOIN szobak sz ON b.sz_id = sz.sz_id 
    JOIN felhasznalok f ON m.f_id = f.f_id
    ORDER BY m.idopont DESC 
    LIMIT 30
");
$utolso_meresek = $stmt->fetchAll();

$kritikus_riasztasok = [];

foreach ($utolso_meresek as $meres) {
    $problemak = [];
    
    // 1. Hőmérséklet ellenőrzés
    if ($meres['homerseklet'] >= 38.0) $problemak[] = "Láz (" . $meres['homerseklet'] . "°C)";
    if ($meres['homerseklet'] <= 35.0) $problemak[] = "Hipotermia (" . $meres['homerseklet'] . "°C)";
    
    // 2. Véroxigén ellenőrzés
    if ($meres['veroxigen'] <= 94) $problemak[] = "Alacsony O2 (" . $meres['veroxigen'] . "%)";
    
    // 3. Pulzus ellenőrzés
    if ($meres['pulzus'] >= 110) $problemak[] = "Tachycardia (" . $meres['pulzus'] . " bpm)";
    if ($meres['pulzus'] <= 50) $problemak[] = "Bradycardia (" . $meres['pulzus'] . " bpm)";
    
    // 4. Vérnyomás ellenőrzés (Szétválasztás a per jelnél)
    $vp = explode('/', $meres['vernyomas']);
    if (count($vp) == 2) {
        $sys = (int)$vp[0]; // Szisztolés (első szám)
        $dia = (int)$vp[1]; // Diasztolés (második szám)
        
        if ($sys >= 160 || $dia >= 100) $problemak[] = "Magas vérnyomás (" . $meres['vernyomas'] . ")";
        if ($sys <= 90 || $dia <= 60) $problemak[] = "Alacsony vérnyomás (" . $meres['vernyomas'] . ")";
    }

    // Ha találtunk problémát, hozzáadjuk a riasztások tömbjéhez
    if (!empty($problemak)) {
        $meres['ok'] = $problemak; 
        $kritikus_riasztasok[] = $meres;
    }
}

$aktiv_riasztasok_szama = count($kritikus_riasztasok);

// 5. HTML megjelenítési felület behívása
include 'kezdolap.html';
?>