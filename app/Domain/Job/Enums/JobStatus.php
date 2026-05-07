<?php

namespace App\Domain\Job\Enums;

enum JobStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Closed = 'closed';
}
