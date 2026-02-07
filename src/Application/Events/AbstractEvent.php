<?php

namespace App\Application\Events;

use App\Application\Redis;

abstract class AbstractEvent
{
    protected $redis;

    public function __construct(Redis $redis)
    {
        $this->redis = $redis->getClient();
    }

    protected $requiredGlobalFields = ['matchId', 'minute', 'teamId'];
    public function register($request, $response, $args)
    {
        $requestBody = $request->getBody()->getContents();
        $data = json_decode($requestBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException("Invalid JSON in request body");
        }
        $data['matchId'] = $args['matchId']; // Ensure matchId is included in the data
        $this->validate($data);
        $eventId = $this->publish($data);
        $response->getBody()->write("Event {$eventId} received for match ID: " . $args['matchId']);

        return $response;
    }

    protected function publish(array $data)
    {
        $matchId = $data['matchId'];
        // Publish event data to Redis channel
        $eventId = $this->redis->xadd("event", $data);
        $this->redis->publish("event:{$matchId}", json_encode($data));
        return $eventId;
    }

    protected function validate(array $hashArray)
    {
        $fields = array_merge($this->requiredGlobalFields, $this->requiredFields);
        foreach ($fields as $fieldName) {
            if (!isset($hashArray[$fieldName])) {
                throw new \InvalidArgumentException("Missing required field: {$fieldName}");
            }
        }
    }
}
