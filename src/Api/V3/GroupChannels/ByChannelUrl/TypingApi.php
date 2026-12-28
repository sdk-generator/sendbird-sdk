<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\StartTypingIndicatorsRequest;
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Typing\{Delete, Post};

final class TypingApi extends SendbirdSDK
{
    public static function deleteByChannelUrl(
        string $channel_url,
        StartTypingIndicatorsRequest|null $body = null,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/group_channels/{channel_url}/typing',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByChannelUrl(
        string $channel_url,
        StartTypingIndicatorsRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::POST,
            uri: '/v3/group_channels/{channel_url}/typing',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
