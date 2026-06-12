<?php

namespace App\Features\Users\v1\CreateUser;

use Firebase\JWT\JWT;
use Illuminate\Database\Capsule\Manager as Capsule; // <--- Import the Capsule Manager

class CreateUserService
{
    private Capsule $db; // <--- Type-hint the specific database wrapper class
    private string $jwtSecret;

    // The DI container will automatically match this Capsule type-hint and inject the DB connection
    public function __construct(Capsule $db)
    {
        $this->db = $db;
        $this->jwtSecret = $_ENV['JWT_SECRET'];
    }

    public function execute(CreateUserCommand $command): array
    {
        // 1. Hash the password securely
        $hashedPassword = password_hash($command->password, PASSWORD_BCRYPT);

        // 2. Insert user into the database
        $userId = $this->db->table('users')->insertGetId([
            'username' => $command->username,
            'email' => $command->email,
            'password' => $hashedPassword,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // 3. Save their abilities/permissions into a mapping table
        foreach ($command->abilities as $ability) {
            $this->db->table('user_abilities')->insert([
                'user_id' => $userId,
                'ability' => $ability
            ]);
        }

        // 4. Bake these abilities directly into the JWT payload
        $payload = [
            'iss' => 'https://yourdomain.com',
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + (3600 * 24), // Valid for 24 hours
            'abilities' => $command->abilities 
        ];

        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');

        return [
            'user_id' => $userId,
            'token' => $token
        ];
    }
}