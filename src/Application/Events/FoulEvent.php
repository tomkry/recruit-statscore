<?php

namespace App\Application\Events;

class FoulEvent extends AbstractEvent
{
    protected $requiredFields = ['playerAtFault', 'affectedPlayer', 'teamId', 'matchId', 'minute', 'timestamp'];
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