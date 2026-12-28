<?php

use PHPUnit\Framework\TestCase;

final class BetegkeresoTest extends TestCase
{
    private function keresBetegek(array $all_patients, string $search_term, string $search_type = 'nev'): array
    {
        $search_term = trim($search_term);
        if ($search_term === '') {
            return $all_patients;
        }

        $betegek_lista = [];
        $search_lower = mb_strtolower($search_term, 'UTF-8');
        $tiszta_taj_kereses = str_replace(['-', ' '], '', $search_term);

        foreach ($all_patients as $beteg) {
            $name_lower = mb_strtolower($beteg['nev'], 'UTF-8');
            $tiszta_taj_db = str_replace(['-', ' '], '', $beteg['taj']);

            // taj-nál pontos egyezésre szűrök a szeparátorok levágása után
            if ($search_type === 'taj') {
                if ($tiszta_taj_db === $tiszta_taj_kereses) {
                    $beteg['okos_talalat'] = false;
                    $beteg['pontszam'] = 100;
                    $betegek_lista[] = $beteg;
                }
                continue;
            }

            if (mb_strpos($name_lower, $search_lower, 0, 'UTF-8') !== false) {
                $beteg['okos_talalat'] = false;
                $beteg['pontszam'] = 100;
                $betegek_lista[] = $beteg;
                continue;
            }

            // rövidebb keresőknél a fuzzy rész túl sok zajt adna
            if (mb_strlen($search_lower, 'UTF-8') >= 3) {
                similar_text($search_lower, $name_lower, $percent);
                if ($percent >= 60) {
                    $beteg['okos_talalat'] = true;
                    $beteg['pontszam'] = $percent;
                    $betegek_lista[] = $beteg;
                } else {
                    foreach (explode(' ', $name_lower) as $szo) {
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

        usort($betegek_lista, fn($a, $b) => $b['pontszam'] <=> $a['pontszam']);

        return $betegek_lista;
    }

    private function getMintaBetegek(): array
    {
        return [
            ['bt_id' => 1, 'nev' => 'Kovács János', 'taj' => '123-456-789'],
            ['bt_id' => 2, 'nev' => 'Nagy Anna',    'taj' => '987 654 321'],
            ['bt_id' => 3, 'nev' => 'Kovács Béla',  'taj' => '111222333'],
            ['bt_id' => 4, 'nev' => 'Tóth István',  'taj' => '444-555-666'],
        ];
    }

    public function testTajKeresesKotojellelEsSzokozzelIsMukodik(): void
    {
        $betegek = $this->getMintaBetegek();

        // db-ben kötőjeles, keresőben sima számsor
        $talalatok = $this->keresBetegek($betegek, '123456789', 'taj');
        $this->assertCount(1, $talalatok);
        $this->assertSame('Kovács János', $talalatok[0]['nev']);

        // fordított irány: szóközös db-adat kötőjeles kereséssel
        $talalatok2 = $this->keresBetegek($betegek, '987-654-321', 'taj');
        $this->assertCount(1, $talalatok2);
        $this->assertSame('Nagy Anna', $talalatok2[0]['nev']);
    }

    public function testNevReszletKeresesKisNagybetuFuggetlen(): void
    {
        $talalatok = $this->keresBetegek($this->getMintaBetegek(), 'kovács', 'nev');

        $this->assertCount(2, $talalatok);
        $this->assertSame(100, $talalatok[0]['pontszam']);
    }

    public function testElgepelesEszleleseLevenshteinTavolsaggal(): void
    {
        $talalatok = $this->keresBetegek($this->getMintaBetegek(), 'Istvan', 'nev');

        $this->assertNotEmpty($talalatok, 'Elgépelés esetén is meg kell találnia a beteget.');
        $this->assertSame('Tóth István', $talalatok[0]['nev']);
        $this->assertTrue($talalatok[0]['okos_talalat']);
    }

    public function testUresKeresoMezoVisszaadjaAzOsszesBeteget(): void
    {
        $talalatok = $this->keresBetegek($this->getMintaBetegek(), '', 'nev');

        $this->assertCount(4, $talalatok);
    }
}
