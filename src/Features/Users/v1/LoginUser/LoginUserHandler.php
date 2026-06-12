<?php

namespace App\Features\Users\v1\LoginUser;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Exception;

class LoginUserHandler
{
    private LoginUserService $service;

    public function __construct(LoginUserService $service)
    {
        $this->service = $service;
    }

    public function __invoke(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();
        $email = $body['email'] ?? '';
        $password = $body['password'] ?? '';

        try {
            $result = $this->service->execute($email, $password);
            
            $response->getBody()->write(json_encode([
                'token_type' => 'Bearer',
                'access_token' => $result['token']
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
            
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus($e->getCode() ?: 400);
        }
    }
}