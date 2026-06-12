<?php

namespace App\Features\Products\v1\GetProductList;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class GetProductListHandler
{
    // You would inject your database or a Command/Query Bus here
    public function __construct() {}

    public function __invoke(Request $request, Response $response): Response
    {
        // 1. Extract the token abilities injected by JwtSanctumMiddleware
        $abilities = json_decode($request->getAttribute('token_abilities', '[]'), true);

        // 2. Enforce the specific ability required for this vertical slice
        if (!in_array('*', $abilities) && !in_array('products:view', $abilities)) {
            $response->getBody()->write(json_encode([
                'error' => 'Forbidden',
                'message' => 'Token lacks the required products:view ability.'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }



        // 1. In full CQRS, you would map request data to a Query object:
        // $query = new GetProductListQuery($request->getQueryParams());
        
        // 2. Pass it to a handler/bus to get data
        $data = [
            ['id' => 1, 'name' => 'Laptop', 'price' => 999.00],
            ['id' => 2, 'name' => 'Mouse', 'price' => 25.00]
        ];

        // 3. Return JSON response
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }
}