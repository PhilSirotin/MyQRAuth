<?php

declare(strict_types=1);
namespace App;

use Slim\App;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory as SlimFactory;
use Psr\Http\Message\ResponseInterface as Response;

class AppFactory{
  public static function create(): App{
    $app = SlimFactory::create();
    $app->addRoutingMiddleware();
    $app->addErrorMiddleware(false, true, true);
    $app->get('/health', function (Request $request, Response $response): Response{
      $data = ["ok" => true];
      $json = json_encode($data);

      $response->getBody()->write($json);

      return $response->withHeader('Content-Type', 'application/json');
    });
    return $app;
  }
}