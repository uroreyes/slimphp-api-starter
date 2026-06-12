<?php

namespace App\Features\Users\v1\LoginUser;

use Firebase\JWT\JWT;
use Illuminate\Database\Capsule\Manager as Capsule;
use Exception;

class LoginUserService
{
    private Capsule $db;
    private string $jwtSecret;

    public function __construct(Capsule $db)
    {
        $this->db = $db;
        $this->jwtSecret = $_ENV['JWT_SECRET'];
    }

    public function execute(string $email, string $password): array
    {
        // 1. Find user by email
        $user = $this->db->table('users')->where('email', $email)->first();

        if (!$user || !password_verify($password, $user->password)) {
            throw new Exception('Invalid email or password.', 401);
        }

        // 2. Fetch their structural abilities from user_abilities table
        $abilities = $this->db->table('user_abilities')
            ->where('user_id', $user->id)
            ->pluck('ability')
            ->toArray();

        // 3. Bake abilities into the JWT payload
        $payload = [
            'iss' => 'https://yourdomain.com',
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + (3600 * 24), // 24 hours validity
            'abilities' => $abilities
        ];

        return [
            'token' => JWT::encode($payload, $this->jwtSecret, 'HS256')
        ];
    }
}