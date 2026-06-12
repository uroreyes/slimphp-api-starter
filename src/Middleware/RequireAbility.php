<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class RequireAbility
{
    private string $requiredAbility;

    public function __construct(string $requiredAbility)
    {
        $this->requiredAbility = $requiredAbility;
    }

    public function __invoke(Request $request, Handler $handler): Response
    {
        // Extract abilities out of the request attributes set by the JWT middleware
        $abilities = json_decode($request->getAttribute('token_abilities', '[]'), true);

        // Standard Sanctum fallback validation (* wildcard or exact match)
        if (!in_array('*', $abilities) && !in_array($this->requiredAbility, $abilities)) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                'error' => 'Forbidden',
                'message' => "Token lacks the required ability: {$this->requiredAbility}"
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        return $handler->handle($request);
    }
}