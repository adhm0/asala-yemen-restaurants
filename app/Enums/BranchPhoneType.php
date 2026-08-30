<?php

namespace App\Enums;

enum BranchPhoneType: string
{
    case Mobile = 'mobile';
    case Landline = 'landline';
    case Whatsapp = 'whatsapp';
    case Hotline = 'hotline';
}
