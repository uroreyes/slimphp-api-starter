<?php
use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(__DIR__ . '/../config/container.php');
$container = $containerBuilder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();

// ----------------------------------------------------
// CRITICAL FIX: Add this line to parse JSON bodies automatically
// ----------------------------------------------------
$app->addBodyParsingMiddleware();

// Your existing dynamic route scanning logic stays below...
function registerFeatureRoute(\Slim\App $app, string $filePath) {
    $registerRoute = require $filePath;
    if (is_callable($registerRoute)) {
        $registerRoute($app);
    }
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__ . '/../src/Features')
);

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getFilename() === 'routes.php') {
        registerFeatureRoute($app, $file->getPathname());
    }
}

$app->run();