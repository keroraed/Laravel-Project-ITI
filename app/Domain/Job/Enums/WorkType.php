<?php

namespace App\Domain\Job\Enums;

enum WorkType: string
{
    case Remote = 'remote';
    case Onsite = 'onsite';
    case Hybrid = 'hybrid';
}
