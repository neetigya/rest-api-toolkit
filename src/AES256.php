<?php

declare(strict_types=1);

namespace NexusCommerce\Api;

/**
 * AES-256-CBC encryption/decryption. Passphrase must be provided by the caller (e.g. from config/env).
 * Do not hardcode passphrases in code.
 *
 * Based on AES-everywhere pattern (Salted__ + key derivation). Use for API payload encryption only.
 */
final class AES256
{
    public static function encrypt(string $text, string $passphrase): string
    {
        $salt = openssl_random_pseudo_bytes(8);
        $salted = $dx = '';
        while (strlen($salted) < 48) {
            $dx = md5($dx . $passphrase . $salt, true);
            $salted .= $dx;
        }
        $key = substr($salted, 0, 32);
        $iv = substr($salted, 32, 16);
        return base64_encode('Salted__' . $salt . openssl_encrypt($text, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv));
    }

    public static function decrypt(string $encrypted, string $passphrase): ?string
    {
        $raw = base64_decode($encrypted, true);
        if ($raw === false || substr($raw, 0, 8) !== 'Salted__') {
            return null;
        }
        $salt = substr($raw, 8, 8);
        $encrypted = substr($raw, 16);
        $salted = $dx = '';
        while (strlen($salted) < 48) {
            $dx = md5($dx . $passphrase . $salt, true);
            $salted .= $dx;
        }
        $key = substr($salted, 0, 32);
        $iv = substr($salted, 32, 16);
        $decrypted = openssl_decrypt($encrypted, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
        return $decrypted === false ? null : $decrypted;
    }
}
