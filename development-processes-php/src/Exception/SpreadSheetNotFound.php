<?php

namespace App\Exception;

use Exception;

class SpreadSheetNotFound extends Exception
{
    public string $idspreadsheet;

    public function __construct(string $message = "", string $idspreadsheet = "")
    {
        parent::__construct($message);

        $this->idspreadsheet = $idspreadsheet;
    }
}