<?php

namespace App\Exception;

use Exception;

class UninitialisedAppSpaceException extends Exception
{
    public function __construct(string $message = "", string $spreadsheetId = "")
    {
        parent::__construct($message);
    }
}