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
    CreateAGroupChannelRequest, GetAGroupChannelResponse, GroupChatListChannelsResponse, SendbirdGroupChannelDetail,
    UpdateAGroupChannelRequest
};
use \SendbirdSDK\Headers\{ApiTokenHeaders9d7af650, ApiTokenHeadersc9f3cd59};
use \SendbirdSDK\Query\{GetAGroupChannelQuery, ListChannelsQuery};

final class V3GroupChannelsApi extends SendbirdSDK
{
    public static function get(
        ?ListChannelsQuery $query = null,
        ApiTokenHeadersc9f3cd59 $headers = new ApiTokenHeadersc9f3cd59(),
        ?Connector $connector = null,
    ): GroupChatListChannelsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/group_channels',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => GroupChatListChannelsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateAGroupChannelRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendbirdGroupChannelDetail {
        return self::call(
            method: Methods::POST,
            uri: '/v3/group_channels',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdGroupChannelDetail::class],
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
            uri: '/v3/group_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelUrl(
        string $channel_url,
        ?GetAGroupChannelQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): GetAGroupChannelResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/group_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => GetAGroupChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelUrl(
        string $channel_url,
        UpdateAGroupChannelRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendbirdGroupChannelDetail {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/group_channels/{channel_url}',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdGroupChannelDetail::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
