<?php

namespace App\Enums;

enum TenantRole: string
{
    case Admin = 'admin';
    case Employee = 'employee';
    case Client = 'client';
}
