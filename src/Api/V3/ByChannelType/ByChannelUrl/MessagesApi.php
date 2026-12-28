<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\ByChannelType\ByChannelUrl;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ListMessagesResponse, SendAMessageRequest, SendbirdMessageResponse, UpdateAMessageRequest};
use \SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\{Get as MessagesGet, Post};
use \SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\{
    Delete, Get as MessagesByMessageIdGet, Put
};
use \SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages;
use \SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId;
use \SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Messages\Get;
use \SendbirdSDK\Query\V3\ByChannelType\ByChannelUrl\Messages\ByMessageId\Get as ByMessageIdGet;

final class MessagesApi extends SendbirdSDK
{
    public static function getByChannelTypeAndChannelUrl(
        Messages $path,
        Get $query,
        MessagesGet $headers = new MessagesGet(),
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
        Messages $path,
        SendAMessageRequest|null $body = null,
        Post $headers = new Post(),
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
        ByMessageId $path,
        Delete $headers = new Delete(),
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
        ByMessageId $path,
        ?ByMessageIdGet $query = null,
        MessagesByMessageIdGet $headers = new MessagesByMessageIdGet(),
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
        ByMessageId $path,
        UpdateAMessageRequest|null $body = null,
        Put $headers = new Put(),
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
