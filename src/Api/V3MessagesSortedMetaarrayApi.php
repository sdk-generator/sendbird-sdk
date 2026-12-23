<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    AddExtraDataToAMessageRequest, AddExtraDataToAMessageResponse, UpdateExtraDataInAMessageRequest,
    UpdateExtraDataInAMessageResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\{AddExtraDataToAMessagePath, RemoveExtraDataFromAMessagePath, UpdateExtraDataInAMessagePath};
use \SendbirdSDK\Query\RemoveExtraDataFromAMessageQuery;

final class V3MessagesSortedMetaarrayApi extends SendbirdSDK
{
    public static function deleteByChannelTypeAndChannelUrlAndMessageId(
        RemoveExtraDataFromAMessagePath $path,
        ?RemoveExtraDataFromAMessageQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        AddExtraDataToAMessagePath $path,
        AddExtraDataToAMessageRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        UpdateExtraDataInAMessagePath $path,
        UpdateExtraDataInAMessageRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
