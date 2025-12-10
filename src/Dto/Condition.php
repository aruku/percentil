<?php

namespace App\Dto;

enum Condition: string
{
    case New = 'new';
    case Good = 'good';
    case Fair = 'fair';
}
