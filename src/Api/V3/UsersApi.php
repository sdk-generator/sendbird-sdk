<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateAUserRequest, ListUsersResponse, SendbirdUser, UpdateAUserRequest};
use \SendbirdSDK\Headers\V3\Users\{Get as UsersGet, Post};
use \SendbirdSDK\Headers\V3\Users\ByUserId\{Delete, Get as UsersByUserIdGet, Put};
use \SendbirdSDK\Query\V3\Users\Get;
use \SendbirdSDK\Query\V3\Users\ByUserId\Get as ByUserIdGet;

final class UsersApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        UsersGet $headers = new UsersGet(),
        ?Connector $connector = null,
    ): ListUsersResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListUsersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateAUserRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): SendbirdUser {
        return self::call(
            method: Methods::POST,
            uri: '/v3/users',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdUser::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByUserId(
        string $user_id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByUserId(
        string $user_id,
        ?ByUserIdGet $query = null,
        UsersByUserIdGet $headers = new UsersByUserIdGet(),
        ?Connector $connector = null,
    ): SendbirdUser {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}',
            path: new UriParams(['user_id' => $user_id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => SendbirdUser::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserId(
        string $user_id,
        UpdateAUserRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): SendbirdUser {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdUser::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
