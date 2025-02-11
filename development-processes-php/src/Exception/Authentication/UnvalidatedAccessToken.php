<?php

namespace App\Exception\Authentication;

use Exception;

class UnvalidatedAccessToken extends Exception
{
    public string $incorrectToken;

    public function __construct(string $message = "", string $incorrectToken = "")
    {
        parent::__construct($message);

        $this->incorrectToken = $incorrectToken;
    }
}