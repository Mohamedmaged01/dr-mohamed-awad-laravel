<?php

namespace App\Enums;

enum SurgeryType: string
{
    case Laparoscopy = 'laparoscopy';
    case Hysteroscopy = 'hysteroscopy';
    case Cesarean = 'cesarean';
    case NaturalDelivery = 'natural_delivery';
    case Other = 'other';
}
