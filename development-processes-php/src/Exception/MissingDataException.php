<?php

namespace App\Exception;

use Exception;

class MissingDataException extends Exception
{
    public ?string $name;
    public mixed $given;

    public function __construct(string $message = "", ?string $name = null, mixed $given = null)
    {
        parent::__construct($message);

        $this->name = $name;
        $this->given = $given;
    }
}