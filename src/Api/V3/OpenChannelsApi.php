<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    CreateAnOpenChannelRequest, ListOpenChannelsResponse, SendbirdOpenChannel, UpdateAnOpenChannelRequest
};
use \SendbirdSDK\Headers\V3\OpenChannels\{Get as OpenChannelsGet, Post};
use \SendbirdSDK\Headers\V3\OpenChannels\ByChannelUrl\{Delete, Get as OpenChannelsByChannelUrlGet, Put};
use \SendbirdSDK\Query\V3\OpenChannels\Get;
use \SendbirdSDK\Query\V3\OpenChannels\ByChannelUrl\Get as ByChannelUrlGet;

final class OpenChannelsApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        OpenChannelsGet $headers = new OpenChannelsGet(),
        ?Connector $connector = null,
    ): ListOpenChannelsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/open_channels',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListOpenChannelsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateAnOpenChannelRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): SendbirdOpenChannel {
        return self::call(
            method: Methods::POST,
            uri: '/v3/open_channels',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdOpenChannel::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByChannelUrl(
        string $channel_url,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/open_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelUrl(
        string $channel_url,
        ?ByChannelUrlGet $query = null,
        OpenChannelsByChannelUrlGet $headers = new OpenChannelsByChannelUrlGet(),
        ?Connector $connector = null,
    ): SendbirdOpenChannel {
        return self::call(
            method: Methods::GET,
            uri: '/v3/open_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => SendbirdOpenChannel::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelUrl(
        string $channel_url,
        UpdateAnOpenChannelRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): SendbirdOpenChannel {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/open_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdOpenChannel::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
