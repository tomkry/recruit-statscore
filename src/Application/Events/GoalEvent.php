<?php

namespace App\Application\Events;

class GoalEvent extends AbstractEvent
{
    protected $requiredFields = ['scorer', 'assistingPlayer', 'teamId', 'minute', 'matchId'];
    public function register($request, $response, $args)
    {
        try {
            $response = parent::register($request, $response, $args);
        } catch (\Exception $e) {
            $response->getBody()->write("Error processing data: " . $e->getMessage());
            $response->withStatus(400);
        }

        return $response;
    }
}
