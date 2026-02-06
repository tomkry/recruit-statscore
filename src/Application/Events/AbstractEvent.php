<?php

namespace App\Application\Events;

abstract class AbstractEvent
{
    abstract public function Register($request, $response, $args);
}
