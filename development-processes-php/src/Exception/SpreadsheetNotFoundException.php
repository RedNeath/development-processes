<?php

namespace App\Exception;

use Exception;

class SpreadsheetNotFoundException extends Exception
{
    public string $spreadsheetId;

    public function __construct(string $message = "", string $spreadsheetId = "")
    {
        parent::__construct($message);

        $this->spreadsheetId = $spreadsheetId;
    }
}