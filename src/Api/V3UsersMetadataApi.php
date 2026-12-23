<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CreateUserMetadataRequest, UpdateSpecificUserMetadataRequest, UpdateUserMetadataRequest};
use \SendbirdSDK\Headers\{ApiTokenHeaders4b619550, ApiTokenHeaders9d7af650};
use \SendbirdSDK\Path\KeyUserIdPath;

final class V3UsersMetadataApi extends SendbirdSDK
{
    public static function deleteByUserId(
        string $user_id,
        ApiTokenHeaders4b619550 $headers = new ApiTokenHeaders4b619550(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/metadata',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByUserId(
        string $user_id,
        CreateUserMetadataRequest|null $body = null,
        ApiTokenHeaders4b619550 $headers = new ApiTokenHeaders4b619550(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::POST,
            uri: '/v3/users/{user_id}/metadata',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserId(
        string $user_id,
        UpdateUserMetadataRequest|null $body = null,
        ApiTokenHeaders4b619550 $headers = new ApiTokenHeaders4b619550(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/metadata',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByUserIdAndKey(
        KeyUserIdPath $path,
        ApiTokenHeaders4b619550 $headers = new ApiTokenHeaders4b619550(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/metadata/{key}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByUserIdAndKey(
        KeyUserIdPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/metadata/{key}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserIdAndKey(
        KeyUserIdPath $path,
        UpdateSpecificUserMetadataRequest|null $body = null,
        ApiTokenHeaders4b619550 $headers = new ApiTokenHeaders4b619550(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/metadata/{key}',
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
