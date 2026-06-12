<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class JwtSanctumMiddleware implements MiddlewareInterface
{
    private string $jwtSecret;

    public function __construct()
    {
        $this->jwtSecret = $_ENV['JWT_SECRET'];
    }

    public function process(Request $request, Handler $handler): Response
    {
        $authorization = $request->getHeaderLine('Authorization');
        if (!str_starts_with($authorization, 'Bearer ')) {
            return $this->unauthorized('Missing or malformed token.');
        }

        $token = str_replace('Bearer ', '', $authorization);

        try {
            // Decode and verify signature. Throws exception if expired/tampered.
            $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
            
            // Cast stdClass to array
            $decodedArray = (array) $decoded;

            // Extract values
            $userId = $decodedArray['sub'];
            $abilities = $decodedArray['abilities'] ?? [];

            // Inject data into Slim request attributes for the controller layers
            $request = $request->withAttribute('user_id', $userId)
                               ->withAttribute('token_abilities', json_encode($abilities));

        } catch (\Exception $e) {
            return $this->unauthorized('Invalid or expired token.');
        }

        return $handler->handle($request);
    }

    private function unauthorized(string $message): Response
    {
        $response = new SlimResponse();
        $response->getBody()->write(json_encode(['error' => 'Unauthenticated', 'message' => $message]));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
    }
}