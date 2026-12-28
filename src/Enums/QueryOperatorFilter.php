<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum QueryOperatorFilter: string
{
    case All = 'all';
    case Nonoperator = 'nonoperator';
    case Operator = 'operator';
}
