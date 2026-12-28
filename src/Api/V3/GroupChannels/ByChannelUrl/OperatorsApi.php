<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ListOperatorsResponse, RegisterOperatorsToAGroupChannelRequest};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Operators\{Delete as OperatorsDelete, Get as OperatorsGet, Post};
use \SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Operators\{Delete, Get};

final class OperatorsApi extends SendbirdSDK
{
    public static function deleteByChannelUrl(
        string $channel_url,
        Delete $query,
        OperatorsDelete $headers = new OperatorsDelete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/group_channels/{channel_url}/operators',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelUrl(
        string $channel_url,
        ?Get $query = null,
        OperatorsGet $headers = new OperatorsGet(),
        ?Connector $connector = null,
    ): ListOperatorsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/group_channels/{channel_url}/operators',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListOperatorsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByChannelUrl(
        string $channel_url,
        RegisterOperatorsToAGroupChannelRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::POST,
            uri: '/v3/group_channels/{channel_url}/operators',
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
