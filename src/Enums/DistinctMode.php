<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum DistinctMode: string
{
    case All = 'all';
    case Distinct = 'distinct';
    case Nondistinct = 'nondistinct';
}
