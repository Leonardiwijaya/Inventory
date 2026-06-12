<?php

namespace App\Models\Common;

use BenSampo\Enum\Enum;

class StockMovementType extends Enum
{
    const in = 'in';
    const out = 'out';
}
