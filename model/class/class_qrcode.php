<?php
declare(strict_types=1);

final class QrCode
{
    public static function verificationUrl(string $qrCode): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . url('index.php', ['module' => 'recus', 'action' => 'verify', 'code' => $qrCode]);
    }
}
