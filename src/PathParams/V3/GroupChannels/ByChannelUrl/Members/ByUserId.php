<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\GroupChannels\ByChannelUrl\Members;

final class ByUserId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'channel_url',
        'user_id',
    ];

    public string $channel_url;
    public string $user_id;

    public function __construct(string $channel_url, string $user_id)
    {
        $this->channel_url = $channel_url;
        $this->user_id = $user_id;
        $this->validateLevel('request');
    }
}
