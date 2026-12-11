<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\Bots\ByBotUserid\Channels;

final class ByChannelUrl extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'bot_userid',
        'channel_url',
    ];

    public string $bot_userid;
    public string $channel_url;

    public function __construct(string $bot_userid, string $channel_url)
    {
        $this->bot_userid = $bot_userid;
        $this->channel_url = $channel_url;
        $this->validateLevel('request');
    }
}
