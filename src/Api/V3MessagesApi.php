<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ListMessagesResponse, SendAMessageRequest, SendbirdMessageResponse, UpdateAMessageRequest};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\{DeleteAMessagePath, GetAMessagePath, ListMessagesPath, SendAMessagePath, UpdateAMessagePath};
use \SendbirdSDK\Query\{GetAMessageQuery, ListMessagesQuery};

final class V3MessagesApi extends SendbirdSDK
{
    public static function getByChannelTypeAndChannelUrl(
        ListMessagesPath $path,
        ListMessagesQuery $query,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ListMessagesResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/{channel_type}/{channel_url}/messages',
            path: $path,
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListMessagesResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByChannelTypeAndChannelUrl(
        SendAMessagePath $path,
        SendAMessageRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendbirdMessageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/{channel_type}/{channel_url}/messages',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByChannelTypeAndChannelUrlAndMessageId(
        DeleteAMessagePath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelTypeAndChannelUrlAndMessageId(
        GetAMessagePath $path,
        ?GetAMessageQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendbirdMessageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}',
            path: $path,
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => SendbirdMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByChannelTypeAndChannelUrlAndMessageId(
        UpdateAMessagePath $path,
        UpdateAMessageRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendbirdMessageResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/{channel_type}/{channel_url}/messages/{message_id}',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
