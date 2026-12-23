<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateAChannelMetadataRequest, CreateAChannelMetadataResponse, UpdateAChannelMetadataRequest};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\ChannelTypeChannelUrlPath;
use \SendbirdSDK\Query\ViewAChannelMetadataWhenRetrievingAllItemsOfAChannelMetadataQuery;

final class V3MetadataApi extends SendbirdSDK
{
    public static function deleteByChannelTypeAndChannelUrl(
        ChannelTypeChannelUrlPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/{channel_type}/{channel_url}/metadata',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelTypeAndChannelUrl(
        ChannelTypeChannelUrlPath $path,
        ?ViewAChannelMetadataWhenRetrievingAllItemsOfAChannelMetadataQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/v3/{channel_type}/{channel_url}/metadata',
            path: $path,
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByChannelTypeAndChannelUrl(
        ChannelTypeChannelUrlPath $path,
        CreateAChannelMetadataRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): CreateAChannelMetadataResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/{channel_type}/{channel_url}/metadata',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => CreateAChannelMetadataResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelTypeAndChannelUrl(
        ChannelTypeChannelUrlPath $path,
        UpdateAChannelMetadataRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/{channel_type}/{channel_url}/metadata',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
