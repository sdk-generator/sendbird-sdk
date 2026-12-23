<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum OperatorFilter: string
{
    case All = 'all';
    case Nonoperator = 'nonoperator';
    case Operator = 'operator';
}
