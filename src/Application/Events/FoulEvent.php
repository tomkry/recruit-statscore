<?php

namespace App\Application\Events;

class FoulEvent extends AbstractEvent
{
    public function Register($request, $response, $args)
    {
    // - [ ] System accurately logs and updates records upon receiving a **foul** event,
    // including details such as player at fault, affected player, team, match ID, and precise time of the foul.


        $response->getBody()->write(
            "Foul event received for match ID: " . $args['matchId']
            . $request->getBody()->getContents() // Assuming the request body contains the player at fault
            );
        return $response;
    }
}