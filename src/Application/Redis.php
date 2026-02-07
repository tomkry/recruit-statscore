<?php

namespace App\Application;

use Predis\Client;

class Redis
{
    private $client;

    public function __construct()
    {
        $this->client = new Client([
            'scheme' => 'tcp',
            'host'   => 'redis',
            'port'   => 6379,
        ]);
    }

    public function getClient()
    {
        return $this->client;
    }
}