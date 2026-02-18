<?php

/** @var \PHPFramework\Application $app */

use App\Controllers\HomeController;

$app->router->add('/', function (){
        return 'Hello HomeController!';
    }, ['GET', 'post']);

    $app->router->get('/posts', [HomeController::class, 'test']);
    $app->router->get('/contact', [HomeController::class, 'contact']);
    
    $app->router->get('/posts/(?P<slug>[a-z0-9-]+)/?', [HomeController::class, 'post']);
    
    // dump($app->router->getRoutes());