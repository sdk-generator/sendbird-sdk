<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateAUserRequest, ListUsersResponse, SendbirdUser, UpdateAUserRequest};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Query\{ListUsersQuery, ViewAUserQuery};

final class V3UsersApi extends SendbirdSDK
{
    public static function get(
        ?ListUsersQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ?ViewAUserQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
