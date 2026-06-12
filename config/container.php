<?php

use Dotenv\Dotenv; // <--- This will resolve correctly now!
use Illuminate\Database\Capsule\Manager as Capsule;
use Psr\Container\ContainerInterface;

return [
    Capsule::class => function (ContainerInterface $container) {
        // Initialize and load the .env file
        if (file_exists(__DIR__ . '/../.env')) {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
            $dotenv->safeLoad();
        }

        $capsule = new Capsule;
        
        $capsule->addConnection([
            'driver'    => $_ENV['DB_DRIVER'] ?? 'pgsql',
            'host'      => $_ENV['DB_HOST'] ?? 'db',
            'port'      => $_ENV['DB_PORT'] ?? '5432',
            'database'  => $_ENV['DB_DATABASE'] ?? 'slim_db',
            'username'  => $_ENV['DB_USERNAME'] ?? 'slim_user',
            'password'  => $_ENV['DB_PASSWORD'] ?? 'slim_password',
            'charset'   => 'utf8',
            'prefix'    => '',
            'schema'    => 'public',
        ]);

        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        return $capsule;
    },
];