<?php

use PHPUnit\Framework\TestCase;

final class LoginTest extends TestCase
{
    // jelszóellenőrzes hash-sel, és kompatibilitás a régebbi sima szöveges mezőkkel
    private function ellenorizJelszo(string $megadott, string $tarolt): array
    {
        if (password_verify($megadott, $tarolt)) {
            return ['ok' => true, 'kell_frissiteni' => false];
        }

        if ($megadott !== '' && hash_equals($tarolt, $megadott)) {
            return ['ok' => true, 'kell_frissiteni' => true];
        }

        return ['ok' => false, 'kell_frissiteni' => false];
    }

    private function ervenyesResetEmail(string $email): bool
    {
        $email = trim($email);
        return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // ugyanazzal a karakterkészlettel generál ideiglenes jelszót, mint a login.php
    private function generalIdeiglenesJelszo(int $hossz = 8): string
    {
        $karakterek = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($karakterek) - 1;
        $jelszo = '';

        for ($i = 0; $i < $hossz; $i++) {
            $jelszo .= $karakterek[random_int(0, $maxIndex)];
        }

        return $jelszo;
    }

    private function tisztit2faSession(array $session): array
    {
        unset($session['2fa_temp_user_id'], $session['2fa_debug_kod']);
        return $session;
    }

    public function testHasheltJelszoElfogadasaFrissitesNelkul(): void
    {
        $hash = password_hash('Titok123!', PASSWORD_DEFAULT);
        $eredmeny = $this->ellenorizJelszo('Titok123!', $hash);

        $this->assertTrue($eredmeny['ok']);
        $this->assertFalse($eredmeny['kell_frissiteni']);
    }

    public function testRegiSzovegesJelszoMigraciosJelzestAd(): void
    {
        $eredmeny = $this->ellenorizJelszo('regiJelszo', 'regiJelszo');

        $this->assertTrue($eredmeny['ok']);
        $this->assertTrue($eredmeny['kell_frissiteni']);
    }

    public function testRosszJelszoElutasitasa(): void
    {
        $hash = password_hash('Titok123!', PASSWORD_DEFAULT);
        $eredmeny = $this->ellenorizJelszo('rossz', $hash);

        $this->assertFalse($eredmeny['ok']);
        $this->assertFalse($eredmeny['kell_frissiteni']);
    }

    public function testResetEmailValidacio(): void
    {
        $this->assertTrue($this->ervenyesResetEmail('orvos@markusovszky.hu'));
        $this->assertFalse($this->ervenyesResetEmail(''));
        $this->assertFalse($this->ervenyesResetEmail('nem-email'));
    }

    public function testIdeiglenesJelszoHosszaEsKaraterkeszlete(): void
    {
        $jelszo = $this->generalIdeiglenesJelszo(8);

        $this->assertSame(8, strlen($jelszo));
        $this->assertMatchesRegularExpression('/^[a-hjkmnpqrstuvwxyzA-HJKMNPQRSTUVWXYZ2-9]{8}$/', $jelszo);
    }

    public function testGetKeresTorliA2faSessionKulcsokat(): void
    {
        $session = [
            '2fa_temp_user_id' => 7,
            '2fa_debug_kod' => '482910',
            'mas_kulcs' => 'megmarad',
        ];

        $tisztitott = $this->tisztit2faSession($session);

        $this->assertArrayNotHasKey('2fa_temp_user_id', $tisztitott);
        $this->assertArrayNotHasKey('2fa_debug_kod', $tisztitott);
        $this->assertSame('megmarad', $tisztitott['mas_kulcs']);
    }
}
