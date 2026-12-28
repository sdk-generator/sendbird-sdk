<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\ByChannelType\ByChannelUrl;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateAChannelMetadataRequest, CreateAChannelMetadataResponse, UpdateAChannelMetadataRequest};
use \SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Metadata\{Delete, Get as MetadataGet, Post, Put};
use \SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Metadata;
use \SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Metadata\Get;

final class MetadataApi extends SendbirdSDK
{
    public static function deleteByChannelTypeAndChannelUrl(
        Metadata $path,
        Delete $headers = new Delete(),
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
        Metadata $path,
        ?Get $query = null,
        MetadataGet $headers = new MetadataGet(),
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
        Metadata $path,
        CreateAChannelMetadataRequest|null $body = null,
        Post $headers = new Post(),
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
        Metadata $path,
        UpdateAChannelMetadataRequest|null $body = null,
        Put $headers = new Put(),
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
