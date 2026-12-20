<?php
session_start();

if (empty($_SESSION['user_id'])) {
    // csak bejelentkezett felhasználó nyithatja meg a kezdőoldalt
    header("Location: login.php");
    exit;
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// KPI kártyák
$betegek_szama = (int)$pdo->query("SELECT COUNT(*) FROM betegek")->fetchColumn();

$osszes_agy = (int)$pdo->query("SELECT SUM(kapacitas) FROM szobak")->fetchColumn();
$foglalt_agyak = (int)$pdo->query("SELECT COUNT(*) FROM betegek WHERE sz_id IS NOT NULL")->fetchColumn();
$foglaltsag_szazalek = $osszes_agy > 0 ? round(($foglalt_agyak / $osszes_agy) * 100, 1) : 0;

$mai_meresek = (int)$pdo->query("SELECT COUNT(*) FROM meresek WHERE DATE(idopont) = CURDATE()")->fetchColumn();

// utolsó 30 mérés lekérése
$stmt = $pdo->query("
    SELECT m.vernyomas, m.pulzus, m.veroxigen, m.homerseklet, m.idopont, b.nev, b.bt_id, sz.szobaszam, f.nev AS merte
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

    // hőmérséklet
    if ($meres['homerseklet'] >= 38.0) {
        $problemak[] = "Láz (" . $meres['homerseklet'] . "°C)";
    }
    if ($meres['homerseklet'] <= 35.0) {
        $problemak[] = "Hipotermia (" . $meres['homerseklet'] . "°C)";
    }

    // véroxigén, pulzus 
    if ($meres['veroxigen'] <= 94) {
        $problemak[] = "Alacsony O2 (" . $meres['veroxigen'] . "%)";
    }
    if ($meres['pulzus'] >= 110) {
        $problemak[] = "Tachycardia (" . $meres['pulzus'] . " bpm)";
    }
    if ($meres['pulzus'] <= 50) {
        $problemak[] = "Bradycardia (" . $meres['pulzus'] . " bpm)";
    }

    // vérnyomás szétszedése
    $vp = explode('/', (string)$meres['vernyomas']);
    if (count($vp) === 2) {
        $sys = (int)$vp[0];
        $dia = (int)$vp[1];

        if ($sys >= 160 || $dia >= 100) {
            $problemak[] = "Magas vérnyomás (" . $meres['vernyomas'] . ")";
        }
        if ($sys <= 90 || $dia <= 60) {
            $problemak[] = "Alacsony vérnyomás (" . $meres['vernyomas'] . ")";
        }
    }

    if (!empty($problemak)) {
        $meres['ok'] = $problemak;
        $kritikus_riasztasok[] = $meres;
    }
}

$aktiv_riasztasok_szama = count($kritikus_riasztasok);

include 'kezdolap.html';
