<?php
declare(strict_types=1);

namespace SendbirdSDK\Path\V3\Users\ByUserId\CountPreference;

use \SDKRuntime\Request\UriParams;

final class ByChannelUrl extends UriParams
{
    public string $channel_url;

    public string $user_id;
}
