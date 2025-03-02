<?php

namespace App\Exception;

use Exception;

class NullPointerException extends Exception
{
    public ?string $expected;
    public ?string $actual;

    public function __construct(string $message = "", ?string $expected = null, ?string $actual = null)
    {
        parent::__construct($message);

        $this->expected = $expected;
        $this->actual = $actual;
    }
}