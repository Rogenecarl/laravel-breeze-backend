<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'USER';
    case Provider = 'PROVIDER';
    case Admin = 'ADMIN';
}
