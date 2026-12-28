<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{BlockAUserRequest, BlockAUserResponse, ListBlockedUsersResponse};
use \SendbirdSDK\Headers\V3\Users\ByUserId\Block\{Get as BlockGet, Post};
use \SendbirdSDK\Headers\V3\Users\ByUserId\Block\ByTargetId\Delete;
use \SendbirdSDK\Path\V3\Users\ByUserId\Block\ByTargetId;
use \SendbirdSDK\Query\V3\Users\ByUserId\Block\Get;

final class BlockApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?Get $query = null,
        BlockGet $headers = new BlockGet(),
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
        Post $headers = new Post(),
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
        ByTargetId $path,
        Delete $headers = new Delete(),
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
