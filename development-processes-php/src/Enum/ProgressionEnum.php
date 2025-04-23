<?php

namespace App\Enum;

enum ProgressionEnum: string
{
    case YET_TO_BE_DONE = 'Yet to be done';
    case IN_PROGRESS = 'In progress';
    case COMPLETED = 'Completed';
}
