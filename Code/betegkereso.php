<?php
session_start();

if (empty($_SESSION['user_id'])) {
    // csak bejelentkezett felhasználó férhet hozzá
    header("Location: login.php");
    exit;
}

$dsn = "mysql:host=localhost;dbname=szakdoga;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// ápoló beosztása szerinti szoba
$sajat_szoba_id = null;
$sajat_szobaszam = null;

try {
    $stmt_sajat = $pdo->prepare("
        SELECT b.sz_id, s.szobaszam
        FROM beosztas b
        INNER JOIN szobak s ON b.sz_id = s.sz_id
        WHERE b.f_id = ?
        LIMIT 1
    ");
    $stmt_sajat->execute([$_SESSION['user_id']]);
    $beosztas_adat = $stmt_sajat->fetch();

    if ($beosztas_adat) {
        $sajat_szoba_id = $beosztas_adat['sz_id'];
        $sajat_szobaszam = $beosztas_adat['szobaszam'];
    }
} catch (\PDOException $e) {
    error_log($e->getMessage());
}

$search_term = trim($_GET['kereses'] ?? '');
$search_type = $_GET['search_type'] ?? 'nev';
$szoba_filter = $_GET['szoba'] ?? '';

// alap beteglista lekérése
$query = "
    SELECT b.bt_id, b.nev, b.taj, b.nem, b.ver, b.allergia, b.diagnozis, s.szobaszam
    FROM betegek b
    LEFT JOIN szobak s ON b.sz_id = s.sz_id
    WHERE 1=1
";
$params = [];

if (!empty($szoba_filter)) {
    $query .= " AND b.sz_id = ?";
    $params[] = (int)$szoba_filter;
}

$query .= " ORDER BY b.nev ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_patients = $stmt->fetchAll();

$betegek_lista = [];

if ($search_term !== '') {
    $search_lower = mb_strtolower($search_term, 'UTF-8');
    $tiszta_taj_kereses = str_replace(['-', ' '], '', $search_term);

    foreach ($all_patients as $beteg) {
        if ($search_type === 'taj') {
            // taj esetén csak pontos egyezés lehetséges
            $tiszta_taj_db = str_replace(['-', ' '], '', $beteg['taj']);
            if ($tiszta_taj_db === $tiszta_taj_kereses) {
                $beteg['pontszam'] = 100;
                $betegek_lista[] = $beteg;
            }
            continue;
        }

        // név szerinti keresés, előszőr pontos egyezés aztán hasonlóságok vizsgálata
        $name_lower = mb_strtolower($beteg['nev'], 'UTF-8');
        if (mb_strpos($name_lower, $search_lower, 0, 'UTF-8') !== false) {
            $beteg['pontszam'] = 100;
            $betegek_lista[] = $beteg;
            continue;
        }

        if (mb_strlen($search_lower, 'UTF-8') >= 3) {
            similar_text($search_lower, $name_lower, $percent);
            if ($percent >= 60) {
                $beteg['pontszam'] = $percent;
                $betegek_lista[] = $beteg;
                continue;
            }

            // elgépelés miatt a szavak távolságának vizsgálata
            $szavak = explode(' ', $name_lower);
            foreach ($szavak as $szo) {
                $tavolsag = levenshtein($search_lower, $szo);
                if ($tavolsag > -1 && $tavolsag <= 2) {
                    $beteg['pontszam'] = 80 - $tavolsag;
                    $betegek_lista[] = $beteg;
                    break;
                }
            }
        }
    }

    usort($betegek_lista, function ($a, $b) {
        return $b['pontszam'] <=> $a['pontszam'];
    });
} else {
    $betegek_lista = $all_patients;
}

include 'betegkereso.html';
