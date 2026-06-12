<?php

namespace App\Features\Users\v1\CreateUser;

class CreateUserCommand
{
    public function __construct(
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
        public readonly array $abilities // e.g., ['products:view', 'posts:create']
    ) {}
}