<?php

namespace App\Application\Events;

class FoulEvent extends AbstractEvent
{
    public function Register($request, $response, $args)
    {
    // - [ ] System accurately logs and updates statistics upon receiving a **goal** event,
    // including details such as scorer, assisting player, team, minute, and match ID.
        $response->getBody()->write("Goal event received for match ID: " . $args['matchId']);
        return $response;
    }
}