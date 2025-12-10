<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    public function login()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $user = $input['user'] ?? null;
        $password = $input['password'] ?? null;

        // Demo user hardcode
        if ($user === 'admin' && $password === 'admin123') {
            $authService = new AuthService();
            $token = $authService->generateToken(1);
            echo json_encode(['token' => $token]);
            return;
        }

        http_response_code(401);
        echo json_encode(['error' => 'Invalid credentials']);
    }
}
