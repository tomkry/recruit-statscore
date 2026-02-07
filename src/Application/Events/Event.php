<?php

namespace App\Application\Events;

use App\Application\Redis;

class Event
{
    private $redis;

    public function __construct(Redis $redis) {
        $this->redis = $redis->getClient();
    }

    public function getEvent($request, $response, $args)
    {
        $eventId = $args['eventId'];
        $data = $this->redis->xrange("event", $eventId, $eventId);
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
