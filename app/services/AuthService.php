<?php

namespace App\Services;

use Firebase\JWT\JWT;

class AuthService
{
    private $secret;

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'] ?? 'changeme';
    }

    public function generateToken($userId)
    {
        $payload = [
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + 3600
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }
}
