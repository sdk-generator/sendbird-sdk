<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum QueryPublicMode: string
{
    case All = 'all';
    case PrivateModel = 'private';
    case PublicModel = 'public';
}
