<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums\V3\GroupChannels\Get;

enum QueryPublicMode: string
{
    case All = 'all';
    case PrivateModel = 'private';
    case PublicModel = 'public';
}
