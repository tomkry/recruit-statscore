<?php

declare(strict_types=1);

use App\Application\Actions\User\ViewUserAction;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Interfaces\RouteCollectorProxyInterface as Group;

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

    // - [ ] System accurately logs and updates statistics upon receiving a **goal** event,
    // including details such as scorer, assisting player, team, minute, and match ID.
    $app->get('/goal/{matchId}', GoalEvent::class);

    // - [ ] System accurately logs and updates records upon receiving a **foul** event,
    // including details such as player at fault, affected player, team, match ID, and precise time of the foul.
    $app->get('/foul/{matchId}', FoulEvent::class);

    $app->group('/statistics', function (Group $group) {
        $group->get('/{matchId}', ViewUserAction::class);
        $group->get('/{matchId}/{teamId}', ViewUserAction::class);
    });
};
