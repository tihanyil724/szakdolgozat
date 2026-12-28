<?php

use PHPUnit\Framework\TestCase;

final class AdatlapTest extends TestCase
{
    // életkor számolasa ugyanazzal a diff logikával, mint az adatlap.php-ban
    private function szamolEletkor(string $szuldatum, string $referenciaDatum = '2026-12-28'): int
    {
        return (new DateTimeImmutable($szuldatum))->diff(new DateTimeImmutable($referenciaDatum))->y;
    }

    // id tisztítás és érvényesség ellenőrzése a get paraméter alapján
    private function normalizalBetegId(mixed $rawId): ?int
    {
        if ($rawId === null || $rawId === '') {
            return null;
        }

        $id = (int)$rawId;
        return $id > 0 ? $id : null;
    }

    // utolsó 5 mérés szűrése és csökkenő időrendi rendezése
    private function utolsoMeresek(array $meresek, int $limit = 5): array
    {
        usort($meresek, fn($a, $b) => strtotime((string)$b['idopont']) <=> strtotime((string)$a['idopont']));
        return array_slice($meresek, 0, $limit);
    }

    public function testEletkorSzamitasSzulinapElottEsUtan(): void
        {
            // még nem volt meg az idei szülinapja
            $this->assertSame(33, $this->szamolEletkor('1992-12-30', '2026-12-28'));

            // már elmúlt az idei szülinapja
            $this->assertSame(35, $this->szamolEletkor('1991-05-10', '2026-12-28'));
        }

    public function testBetegIdNormalizalas(): void
    {
        $this->assertSame(42, $this->normalizalBetegId('42'));
        $this->assertSame(12, $this->normalizalBetegId('12abc'));
        $this->assertNull($this->normalizalBetegId(''));
        $this->assertNull($this->normalizalBetegId(null));
        $this->assertNull($this->normalizalBetegId('0'));
        $this->assertNull($this->normalizalBetegId('-5'));
    }

    public function testUtolsoMeresekLimitEsSorrend(): void
    {
        $meresek = [
            ['idopont' => '2026-12-28 06:00:00', 'pulzus' => 70],
            ['idopont' => '2026-12-28 11:00:00', 'pulzus' => 78],
            ['idopont' => '2026-12-28 08:00:00', 'pulzus' => 74],
            ['idopont' => '2026-12-28 10:00:00', 'pulzus' => 76],
            ['idopont' => '2026-12-28 07:00:00', 'pulzus' => 72],
            ['idopont' => '2026-12-28 12:00:00', 'pulzus' => 80],
        ];

        $eredmeny = $this->utolsoMeresek($meresek);

        $this->assertCount(5, $eredmeny);
        $this->assertSame(80, $eredmeny[0]['pulzus']);
        $this->assertSame(72, $eredmeny[4]['pulzus']);
    }
}
