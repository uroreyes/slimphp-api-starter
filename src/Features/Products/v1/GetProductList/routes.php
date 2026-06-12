<?php

use App\Features\Products\v1\GetProductList\GetProductListHandler; // <--- Match casing here too!
use App\Middleware\JwtSanctumMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $app->group('/v1', function (RouteCollectorProxy $group) {
        $group->get('/products', GetProductListHandler::class);
    })->add(JwtSanctumMiddleware::class);
};

/*
If you prefer to keep your handler purely focused on the mapping step, 
you can still chain the RequireAbility middleware directly to the individual route inside your definition file:

use App\Middleware\RequireAbility;

$group->get('/products', GetProductListHandler::class)
      ->add(new RequireAbility('products:view'));

*/