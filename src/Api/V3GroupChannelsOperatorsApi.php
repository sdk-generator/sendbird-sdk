<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ListOperatorsResponse, RegisterOperatorsToAGroupChannelRequest};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Query\{CancelTheRegistrationOfOperatorsQuery, ListOperatorsQuery};

final class V3GroupChannelsOperatorsApi extends SendbirdSDK
{
    public static function deleteByChannelUrl(
        string $channel_url,
        CancelTheRegistrationOfOperatorsQuery $query,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ?ListOperatorsQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
