<?php

use PHPUnit\Framework\TestCase;

final class KezdolapTest extends TestCase
{
    // ágyfoglaltság számitása a kezdőlap logikája alapján
    private function szamolFoglaltsag(int $foglalt, int $osszes): float
    {
        return $osszes > 0 ? round(($foglalt / $osszes) * 100, 1) : 0.0;
    }

    // mérési határértékek ellenőrzése egy adott mintára
    private function ellenorizMeres(array $meres): array
    {
        $problemak = [];

        if ($meres['homerseklet'] >= 38.0) {
            $problemak[] = "Láz (" . $meres['homerseklet'] . "°C)";
        }
        if ($meres['homerseklet'] <= 35.0) {
            $problemak[] = "Hipotermia (" . $meres['homerseklet'] . "°C)";
        }

        if ($meres['veroxigen'] <= 94) {
            $problemak[] = "Alacsony O2 (" . $meres['veroxigen'] . "%)";
        }

        if ($meres['pulzus'] >= 110) {
            $problemak[] = "Tachycardia (" . $meres['pulzus'] . " bpm)";
        }
        if ($meres['pulzus'] <= 50) {
            $problemak[] = "Bradycardia (" . $meres['pulzus'] . " bpm)";
        }

        // vernyomas bontasa szisztoles / diasztoles reszre
        $vp = explode('/', $meres['vernyomas']);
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

        return $problemak;
    }

    public function testNormalisMeresNemGeneralRiasztast(): void
    {
        $meres = [
            'homerseklet' => 36.6,
            'veroxigen'   => 98,
            'pulzus'      => 72,
            'vernyomas'   => '120/80',
        ];

        $riasztasok = $this->ellenorizMeres($meres);

        $this->assertEmpty($riasztasok, 'Normál értékek esetén nem lehet riasztás.');
    }

    public function testLazEsAlacsonyOxigenEszlelese(): void
    {
        $meres = [
            'homerseklet' => 38.8,
            'veroxigen'   => 91,
            'pulzus'      => 80,
            'vernyomas'   => '120/80',
        ];

        $riasztasok = $this->ellenorizMeres($meres);

        $this->assertCount(2, $riasztasok);
        $this->assertContains('Láz (38.8°C)', $riasztasok);
        $this->assertContains('Alacsony O2 (91%)', $riasztasok);
    }

    public function testMagasVernyomasEsTachycardiaEszlelese(): void
    {
        $meres = [
            'homerseklet' => 36.5,
            'veroxigen'   => 97,
            'pulzus'      => 120,
            'vernyomas'   => '170/105',
        ];

        $riasztasok = $this->ellenorizMeres($meres);

        $this->assertContains('Tachycardia (120 bpm)', $riasztasok);
        $this->assertContains('Magas vérnyomás (170/105)', $riasztasok);
    }

    public function testFoglaltsagSzamitasHelyes(): void
    {
        // 40 ágybol 10 foglalt
        $szazalek = $this->szamolFoglaltsag(10, 40);
        $this->assertSame(25.0, $szazalek);

        // nulla kapacitás esetén nem dobhat osztási hibát
        $uresKapacitas = $this->szamolFoglaltsag(0, 0);
        $this->assertSame(0.0, $uresKapacitas);
    }
}
