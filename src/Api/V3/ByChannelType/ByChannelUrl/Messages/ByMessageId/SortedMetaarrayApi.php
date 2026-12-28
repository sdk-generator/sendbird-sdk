<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    AddExtraDataToAMessageRequest, AddExtraDataToAMessageResponse, UpdateExtraDataInAMessageRequest,
    UpdateExtraDataInAMessageResponse
};
use \SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\{
    Delete as SortedMetaarrayDelete, Post, Put
};
use \SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray;
use \SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\SortedMetaarray\Delete;

final class SortedMetaarrayApi extends SendbirdSDK
{
    public static function deleteByChannelTypeAndChannelUrlAndMessageId(
        SortedMetaarray $path,
        ?Delete $query = null,
        SortedMetaarrayDelete $headers = new SortedMetaarrayDelete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray',
            path: $path,
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByChannelTypeAndChannelUrlAndMessageId(
        SortedMetaarray $path,
        AddExtraDataToAMessageRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): AddExtraDataToAMessageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => AddExtraDataToAMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelTypeAndChannelUrlAndMessageId(
        SortedMetaarray $path,
        UpdateExtraDataInAMessageRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): UpdateExtraDataInAMessageResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}/sorted_metaarray',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdateExtraDataInAMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
