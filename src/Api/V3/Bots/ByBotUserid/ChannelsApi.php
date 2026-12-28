<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Bots\ByBotUserid;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{JoinChannelsRequest, SendbirdGroupChannelDetail};
use \SendbirdSDK\Headers\V3\Bots\ByBotUserid\Channels\{Delete, Post};
use \SendbirdSDK\Headers\V3\Bots\ByBotUserid\Channels\ByChannelUrl\Delete as ByChannelUrlDelete;
use \SendbirdSDK\Path\V3\Bots\ByBotUserid\Channels\ByChannelUrl;

final class ChannelsApi extends SendbirdSDK
{
    public static function deleteByBotUserid(
        string $bot_userid,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/bots/{bot_userid}/channels',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByBotUserid(
        string $bot_userid,
        JoinChannelsRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): SendbirdGroupChannelDetail {
        return self::call(
            method: Methods::POST,
            uri: '/v3/bots/{bot_userid}/channels',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdGroupChannelDetail::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByBotUseridAndChannelUrl(
        ByChannelUrl $path,
        ByChannelUrlDelete $headers = new ByChannelUrlDelete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/bots/{bot_userid}/channels/{channel_url}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
