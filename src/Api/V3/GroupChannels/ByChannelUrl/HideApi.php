<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\HideAChannelRequest;
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Hide\{Delete as HideDelete, Put};
use \SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Hide\Delete;

final class HideApi extends SendbirdSDK
{
    public static function deleteByChannelUrl(
        string $channel_url,
        Delete $query,
        HideDelete $headers = new HideDelete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/group_channels/{channel_url}/hide',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelUrl(
        string $channel_url,
        HideAChannelRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/group_channels/{channel_url}/hide',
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
