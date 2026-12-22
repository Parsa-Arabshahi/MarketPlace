<?php

namespace App\Modules\Identity\Enums;

enum Role: string
{
    case USER = 'user';
    case SELLER = 'seller';
    case ADMIN = 'admin';
}
