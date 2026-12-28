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
    CreateAGroupChannelRequest, GetAGroupChannelResponse, GroupChatListChannelsResponse, SendbirdGroupChannelDetail,
    UpdateAGroupChannelRequest
};
use \SendbirdSDK\Headers\V3\GroupChannels\{Get as GroupChannelsGet, Post};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\{Delete, Get as GroupChannelsByChannelUrlGet, Put};
use \SendbirdSDK\Query\V3\GroupChannels\Get;
use \SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Get as ByChannelUrlGet;

final class GroupChannelsApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        GroupChannelsGet $headers = new GroupChannelsGet(),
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
        Post $headers = new Post(),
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
        Delete $headers = new Delete(),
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
        ?ByChannelUrlGet $query = null,
        GroupChannelsByChannelUrlGet $headers = new GroupChannelsByChannelUrlGet(),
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
        Put $headers = new Put(),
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
