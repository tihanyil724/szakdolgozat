<?php
// 1. Munkamenet és biztonság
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

// 3. Saját szoba lekérdezése az aktuális ápolóhoz
$sajat_szoba_id = null;
$sajat_szobaszam = null;

if (isset($_SESSION['user_id'])) {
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
        // Hiba esetén csendben továbbmegy
    }
}

// 4. Keresési logika beolvasása
$search_term = trim($_GET['kereses'] ?? '');
$search_type = $_GET['search_type'] ?? 'nev'; 
$szoba_filter = $_GET['szoba'] ?? '';

// Először lekérjük az összes beteget
$query = "
    SELECT b.bt_id, b.nev, b.taj, b.nem, b.ver, b.allergia, b.diagnozis, s.szobaszam
    FROM betegek b LEFT JOIN szobak s ON b.sz_id = s.sz_id WHERE 1=1 
";
$params = [];

if (!empty($szoba_filter)) {
    $query .= " AND b.sz_id = ?";
    $params[] = $szoba_filter;
}

$query .= " ORDER BY b.nev ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_patients = $stmt->fetchAll();

$betegek_lista = [];

if (!empty($search_term)) {
    $search_lower = mb_strtolower($search_term, 'UTF-8');
    
    foreach ($all_patients as $beteg) {
        $name_lower = mb_strtolower($beteg['nev'], 'UTF-8');
        
        $tiszta_taj_db = str_replace(['-', ' '], '', $beteg['taj']);
        $tiszta_taj_kereses = str_replace(['-', ' '], '', $search_term);
        
        // TAJ keresés (szigorú egyezés)
        if ($search_type === 'taj') {
            if ($tiszta_taj_db === $tiszta_taj_kereses) {
                $beteg['okos_talalat'] = false;
                $beteg['pontszam'] = 100;
                $betegek_lista[] = $beteg;
            }
        } 
        // Név keresés (AI aktív)
        else {
            if (mb_strpos($name_lower, $search_lower, 0, 'UTF-8') !== false) {
                $beteg['okos_talalat'] = false; 
                $beteg['pontszam'] = 100;
                $betegek_lista[] = $beteg;
                continue;
            }
            
            if (mb_strlen($search_lower, 'UTF-8') >= 3) {
                similar_text($search_lower, $name_lower, $percent);
                if ($percent >= 60) {
                    $beteg['okos_talalat'] = true;
                    $beteg['pontszam'] = $percent;
                    $betegek_lista[] = $beteg;
                } else {
                    $szavak = explode(' ', $name_lower);
                    foreach ($szavak as $szo) {
                        $tavolsag = levenshtein($search_lower, $szo);
                        if ($tavolsag > -1 && $tavolsag <= 2) { 
                            $beteg['okos_talalat'] = true;
                            $beteg['pontszam'] = 80 - $tavolsag;
                            $betegek_lista[] = $beteg;
                            break;
                        }
                    }
                }
            }
        }
    }
    
    usort($betegek_lista, function($a, $b) {
        return $b['pontszam'] <=> $a['pontszam'];
    });

} else {
    $betegek_lista = $all_patients;
}

// 5. HTML felület behívása
include 'betegkereso.html';
?>