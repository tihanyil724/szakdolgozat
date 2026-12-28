<?php

use PHPUnit\Framework\TestCase;

final class SzobakTest extends TestCase
{
    // szabad ágyak és foglaltsági állapot számolása egy szobára
    private function elemezSzoba(array $szoba): array
    {
        $kapacitas = max(0, (int)($szoba['kapacitas'] ?? 0));
        $foglalt = max(0, (int)($szoba['foglalt_agyak'] ?? 0));
        $szabad = max(0, $kapacitas - $foglalt);

        if ($foglalt === 0) {
            $allapot = 'ures';
        } elseif ($foglalt >= $kapacitas) {
            $allapot = 'tele';
        } else {
            $allapot = 'reszben_foglalt';
        }

        return [
            'szobaszam' => (string)($szoba['szobaszam'] ?? ''),
            'kapacitas' => $kapacitas,
            'foglalt_agyak' => $foglalt,
            'szabad_agyak' => $szabad,
            'allapot' => $allapot,
        ];
    }

    // szobaszám szerinti növekvo rendezés a lekérdezéshez hasonlóan
    private function rendezSzobak(array $szobak): array
    {
        usort($szobak, fn($a, $b) => strcmp((string)$a['szobaszam'], (string)$b['szobaszam']));
        return $szobak;
    }

    public function testUresReszbenFoglaltEsTeleSzobaAllapota(): void
    {
        $ures = $this->elemezSzoba(['szobaszam' => '101', 'kapacitas' => 4, 'foglalt_agyak' => 0]);
        $this->assertSame(4, $ures['szabad_agyak']);
        $this->assertSame('ures', $ures['allapot']);

        $reszben = $this->elemezSzoba(['szobaszam' => '102', 'kapacitas' => 4, 'foglalt_agyak' => 2]);
        $this->assertSame(2, $reszben['szabad_agyak']);
        $this->assertSame('reszben_foglalt', $reszben['allapot']);

        $tele = $this->elemezSzoba(['szobaszam' => '103', 'kapacitas' => 2, 'foglalt_agyak' => 2]);
        $this->assertSame(0, $tele['szabad_agyak']);
        $this->assertSame('tele', $tele['allapot']);
    }

    public function testTulzottFoglaltsagNemAdNegativSzabadAgyat(): void
    {
        $eredmeny = $this->elemezSzoba(['szobaszam' => '201', 'kapacitas' => 2, 'foglalt_agyak' => 3]);

        $this->assertSame(0, $eredmeny['szabad_agyak']);
        $this->assertSame('tele', $eredmeny['allapot']);
    }

    public function testSzobakRendezeseSzobaszamSzerint(): void
    {
        $szobak = [
            ['szobaszam' => '302'],
            ['szobaszam' => '101'],
            ['szobaszam' => '205'],
        ];

        $rendezett = $this->rendezSzobak($szobak);

        $this->assertSame(['101', '205', '302'], array_column($rendezett, 'szobaszam'));
    }
}
