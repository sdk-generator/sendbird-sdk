<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum QuerySuperMode: string
{
    case All = 'all';
    case Nonsuper = 'nonsuper';
    case Super = 'super';
}
