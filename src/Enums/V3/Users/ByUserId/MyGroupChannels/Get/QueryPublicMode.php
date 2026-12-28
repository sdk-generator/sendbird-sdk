<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\Users\ByUserId\MyGroupChannels\Get;

enum QueryPublicMode: string
{
    case All = 'all';
    case PrivateModel = 'private';
    case PublicModel = 'public';
}
