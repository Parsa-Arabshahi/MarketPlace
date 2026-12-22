<?php

namespace App\Modules\Order\Enums;

enum OrderStatus : string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case COMPLETED = 'completed';
}
