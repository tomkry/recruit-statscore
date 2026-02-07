<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Interfaces\RouteCollectorProxyInterface as Group;
use App\Application\Events\FoulEvent;
use App\Application\Events\GoalEvent;
use App\Application\Events\Event;
use App\Application\Statistics;


return function (App $app) {
    $app->options('/{routes:.*}', function (Request $request, Response $response) {
        // CORS Pre-Flight OPTIONS Request Handler
        return $response;
    });

    /* Main route */
    $app->get('/', function (Request $request, Response $response) {
        $response->getBody()->write('Statscore API!');
        return $response;
    });

    $app->group('/events', function (Group $group) {
        $group->get('/{eventId}', [Event::class, 'getEvent']);
        $group->post('/goal/{matchId}', [GoalEvent::class, 'register']);
        $group->post('/foul/{matchId}', [FoulEvent::class, 'register']);
    });

    /**
     * statistics routing
     */
    $app->group('/statistics', function (Group $group) {
        $group->get('/{matchId}', [Statistics::class, 'GetMatch']);
        $group->get('/{matchId}/{teamId}', [Statistics::class, 'GetMatchTeam']);
    });
};
