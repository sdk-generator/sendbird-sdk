<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\ByChannelType\ByChannelUrl\Messages;

final class TotalCount extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'channel_type',
        'channel_url',
    ];

    public \SendbirdSDK\Enums\ChannelTypeEnum $channel_type;
    public string $channel_url;

    public function __construct(\SendbirdSDK\Enums\ChannelTypeEnum $channel_type, string $channel_url)
    {
        $this->channel_type = $channel_type;
        $this->channel_url = $channel_url;
        $this->validateLevel('request');
    }
}
