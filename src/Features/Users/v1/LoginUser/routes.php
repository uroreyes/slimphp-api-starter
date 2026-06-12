<?php

use App\Features\Users\v1\LoginUser\LoginUserHandler;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $app->group('/v1', function (RouteCollectorProxy $group) {
        $group->post('/users/login', LoginUserHandler::class);
    });
};

