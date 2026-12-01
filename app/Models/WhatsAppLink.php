<?php

namespace App\Models;

/**
 * Normalises an Indonesian phone number into a wa.me link.
 */
class WhatsAppLink
{
    public static function url(?string $raw, ?string $message = null): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $raw);
        if ($digits === '') {
            return null;
        }

        // 08xx -> 628xx ; 8xx -> 628xx ; 62xx stays
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        $url = 'https://wa.me/'.$digits;
        if ($message !== null && $message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }
}
