<?php

declare(strict_types=1);

namespace SendbirdSDK\PathParams\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;

final class SortedMetaarray extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'channel_type',
        'channel_url',
        'message_id',
    ];

    public \SendbirdSDK\Enums\ChannelTypeEnum $channel_type;
    public string $channel_url;
    public int $message_id;

    public function __construct(\SendbirdSDK\Enums\ChannelTypeEnum $channel_type, string $channel_url, int $message_id)
    {
        $this->channel_type = $channel_type;
        $this->channel_url = $channel_url;
        $this->message_id = $message_id;
        $this->validateLevel('request');
    }
}
