<?php

namespace App\Features\Users\v1\CreateUser;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CreateUserHandler
{
    private CreateUserService $service;

    public function __construct(CreateUserService $service)
    {
        $this->service = $service;
    }

    public function __invoke(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();

        // Simple validation check
        if (empty($body['email']) || empty($body['password']) || empty($body['abilities'])) {
            $response->getBody()->write(json_encode(['error' => 'Bad Request', 'message' => 'Missing fields']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        // 1. Map input payload to the CQRS Command
        $command = new CreateUserCommand(
            username: $body['username'] ?? explode('@', $body['email'])[0],
            email: $body['email'],
            password: $body['password'],
            abilities: (array)$body['abilities'] // Array of strings representing scopes
        );

        // 2. Pass execution context to the service layer
        $result = $this->service->execute($command);

        // 3. Return response with user details and access token
        $response->getBody()->write(json_encode([
            'message' => 'User created successfully.',
            'user_id' => $result['user_id'],
            'token_type' => 'Bearer',
            'access_token' => $result['token']
        ]));

        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }
}