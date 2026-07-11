<?php

namespace App\Enums;

enum IvfStage: string
{
    case Consultation = 'consultation';
    case Stimulation = 'stimulation';
    case EggRetrieval = 'egg_retrieval';
    case Fertilization = 'fertilization';
    case EmbryoTransfer = 'embryo_transfer';
    case PregnancyTest = 'pregnancy_test';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
