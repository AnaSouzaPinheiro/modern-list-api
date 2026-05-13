<?php

namespace App\Http;

class JWT
{
    private static int $ttl = 60 * 60 * 24 * 7; // 7 days

    private static function getSecret(): string
    {
        return $_ENV['jwt_secret'] ?? 'secret-key';
    }

    public static function generate(array $data = [])
    {
        $header  = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode(array_merge($data, ['exp' => time() + self::$ttl]));

        $base64UrlHeader  = self::base64url_encode($header);
        $base64UrlPayload = self::base64url_encode($payload);

        $signature = self::signature($base64UrlHeader, $base64UrlPayload);

        return $base64UrlHeader . '.' . $base64UrlPayload . '.' . $signature;
    }

    public static function verify(string $jwt)
    {
        $tokenPartials = explode('.', $jwt);

        if (count($tokenPartials) !== 3) return false;

        [$header, $payload, $signature] = $tokenPartials;

        if ($signature !== self::signature($header, $payload)) return false;

        $decoded = self::base64url_decode($payload);

        if (!isset($decoded['exp']) || time() > $decoded['exp']) return false;

        return $decoded;
    }

    public static function signature(string $header, string $payload)
    {
        $signature = hash_hmac('sha256', $header . '.' . $payload, self::getSecret(), true);

        return self::base64url_encode($signature);
    }

    public static function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function base64url_decode($data)
    {
        $padding = strlen($data) % 4;

        $padding !== 0 && $data .= str_repeat('=', 4 - $padding);

        $data = strtr($data, '-_', '+/');

        return json_decode(base64_decode($data), true);
    }
}
