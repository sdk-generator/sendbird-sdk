<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{BlockAUserRequest, BlockAUserResponse, ListBlockedUsersResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\TargetIdUserIdPath;
use \SendbirdSDK\Query\ListBlockedUsersQuery;

final class V3UsersBlockApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?ListBlockedUsersQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ListBlockedUsersResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/block',
            path: new UriParams(['user_id' => $user_id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListBlockedUsersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByUserId(
        string $user_id,
        BlockAUserRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): BlockAUserResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/users/{user_id}/block',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => BlockAUserResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByUserIdAndTargetId(
        TargetIdUserIdPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/block/{target_id}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
