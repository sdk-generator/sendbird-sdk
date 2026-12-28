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
    CreateABotRequest, CreateABotResponse, ListBotsResponse, UpdateBotByIdData, UpdateBotByIdResponse,
    ViewBotByIdResponse
};
use \SendbirdSDK\Headers\V3\Bots\{Get as BotsGet, Post};
use \SendbirdSDK\Headers\V3\Bots\ByBotUserid\{Delete, Get as ByBotUseridGet, Put};
use \SendbirdSDK\Query\V3\Bots\Get;

final class BotsApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        BotsGet $headers = new BotsGet(),
        ?Connector $connector = null,
    ): ListBotsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/bots',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListBotsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateABotRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): CreateABotResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/bots',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => CreateABotResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByBotUserid(
        string $bot_userid,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/bots/{bot_userid}',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByBotUserid(
        string $bot_userid,
        ByBotUseridGet $headers = new ByBotUseridGet(),
        ?Connector $connector = null,
    ): ViewBotByIdResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/bots/{bot_userid}',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            auth: [],
            responses: [200 => ViewBotByIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByBotUserid(
        string $bot_userid,
        UpdateBotByIdData|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): UpdateBotByIdResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/bots/{bot_userid}',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdateBotByIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
