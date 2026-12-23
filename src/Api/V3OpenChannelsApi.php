<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    CreateAnOpenChannelRequest, ListOpenChannelsResponse, SendbirdOpenChannel, UpdateAnOpenChannelRequest
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Query\{GetAnOpenChannelQuery, ListOpenChannelsQuery};

final class V3OpenChannelsApi extends SendbirdSDK
{
    public static function get(
        ?ListOpenChannelsQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ?GetAnOpenChannelQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
