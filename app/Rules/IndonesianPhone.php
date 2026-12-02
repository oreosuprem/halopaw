<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndonesianPhone implements ValidationRule
{
    /**
     * Validate that the phone/WhatsApp number starts with 08,
     * consists of 10-14 digits only, and is not an obvious fake pattern.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $phone = trim((string) $value);

        if (! preg_match('/^08[1-9][0-9]{7,11}$/', $phone)) {
            $fail('Nomor HP/WhatsApp harus diawali 08, hanya berisi angka, dan panjangnya 10–14 digit.');

            return;
        }

        if (preg_match('/^08(\d)\1{7,11}$/', $phone)) {
            $fail('Nomor HP/WhatsApp tidak valid. Masukkan nomor yang aktif dan bukan angka berulang.');
        }
    }
}
