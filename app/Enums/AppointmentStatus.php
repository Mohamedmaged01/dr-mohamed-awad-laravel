<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    // Not in the original Drizzle enum, but the source UI's demo data and
    // status maps use it (admin appointments/dashboard) — kept for parity.
    case Waiting = 'waiting';
}
