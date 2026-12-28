<?php

use PHPUnit\Framework\TestCase;

final class ParameterekTest extends TestCase
{
    // mező-validálás a parameterek.php logikája szerint
    private function validalMeresAdatokat(array $input): array
    {
        $btId = (int)($input['beteg_id'] ?? 0);
        $vernyomas = trim((string)($input['vernyomas'] ?? ''));
        $pulzus = (int)($input['pulzus'] ?? 0);
        $veroxigen = (int)($input['veroxigen'] ?? 0);
        $homerseklet = trim((string)($input['homerseklet'] ?? ''));
        $fId = (int)($input['user_id'] ?? 0);

        $valid = $btId > 0
            && $fId > 0
            && $vernyomas !== ''
            && $pulzus > 0
            && $veroxigen > 0
            && $homerseklet !== '';

        return [
            'valid' => $valid,
            'bt_id' => $btId,
            'f_id' => $fId,
            'vernyomas' => $vernyomas,
            'pulzus' => $pulzus,
            'veroxigen' => $veroxigen,
            'homerseklet' => $homerseklet,
        ];
    }

    // egyszerű formátumellenőrzés a vérnyomás és hőmérséklet értékekhez
    private function vernyomasFormatumOk(string $vernyomas): bool
    {
        if (preg_match('/^(\d{2,3})\/(\d{2,3})$/', trim($vernyomas), $m) !== 1) {
            return false;
        }

        return (int)$m[1] > (int)$m[2];
    }

    private function homersekletOk(string $homerseklet): bool
    {
        $normalized = str_replace(',', '.', trim($homerseklet));
        if (!is_numeric($normalized)) {
            return false;
        }

        $val = (float)$normalized;
        return $val >= 30.0 && $val <= 45.0;
    }

    public function testErvenyesMeresAdatokElfogadasa(): void
    {
        $eredmeny = $this->validalMeresAdatokat([
            'beteg_id' => '14',
            'user_id' => '3',
            'vernyomas' => ' 122/80 ',
            'pulzus' => '74',
            'veroxigen' => '98',
            'homerseklet' => '36.7',
        ]);

        $this->assertTrue($eredmeny['valid']);
        $this->assertSame(14, $eredmeny['bt_id']);
        $this->assertSame(3, $eredmeny['f_id']);
        $this->assertSame('122/80', $eredmeny['vernyomas']);
        $this->assertSame(74, $eredmeny['pulzus']);
        $this->assertSame(98, $eredmeny['veroxigen']);
    }

    public function testHianyzoVagyNullaMezokElutasitasa(): void
    {
        $this->assertFalse($this->validalMeresAdatokat([
            'beteg_id' => '0',
            'user_id' => '3',
            'vernyomas' => '120/80',
            'pulzus' => '72',
            'veroxigen' => '98',
            'homerseklet' => '36.6',
        ])['valid']);

        $this->assertFalse($this->validalMeresAdatokat([
            'beteg_id' => '5',
            'user_id' => '3',
            'vernyomas' => '',
            'pulzus' => '72',
            'veroxigen' => '98',
            'homerseklet' => '36.6',
        ])['valid']);

        $this->assertFalse($this->validalMeresAdatokat([
            'beteg_id' => '5',
            'user_id' => '0',
            'vernyomas' => '120/80',
            'pulzus' => '72',
            'veroxigen' => '98',
            'homerseklet' => '36.6',
        ])['valid']);
    }

    public function testVernyomasFormatumEllenorzes(): void
    {
        $this->assertTrue($this->vernyomasFormatumOk('125/82'));
        $this->assertFalse($this->vernyomasFormatumOk('125'));
        $this->assertFalse($this->vernyomasFormatumOk('80/120'));
        $this->assertFalse($this->vernyomasFormatumOk('abc'));
    }

    public function testHomersekletEllenorzes(): void
    {
        $this->assertTrue($this->homersekletOk('36.8'));
        $this->assertTrue($this->homersekletOk('37,4'));
        $this->assertFalse($this->homersekletOk('25.0'));
        $this->assertFalse($this->homersekletOk('48.0'));
        $this->assertFalse($this->homersekletOk('n/a'));
    }
}
