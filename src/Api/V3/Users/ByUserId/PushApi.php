<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    AddARegistrationOrDeviceTokenRequest, AddARegistrationOrDeviceTokenResponse, ListRegistrationOrDeviceTokensResponse,
    RemoveAllRegistrationOrDeviceTokenResponse
};
use \SendbirdSDK\Headers\V3\Users\ByUserId\Push\Delete;
use \SendbirdSDK\Headers\V3\Users\ByUserId\Push\ByTokenType\{Get, Post};
use \SendbirdSDK\Path\V3\Users\ByUserId\Push\ByTokenType;

final class PushApi extends SendbirdSDK
{
    public static function deleteByUserId(
        string $user_id,
        Delete $headers = new Delete(),
        ?Connector $connector = null,
    ): RemoveAllRegistrationOrDeviceTokenResponse {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/push',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => RemoveAllRegistrationOrDeviceTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByUserIdAndTokenType(
        ByTokenType $path,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): ListRegistrationOrDeviceTokensResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/push/{token_type}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => ListRegistrationOrDeviceTokensResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByUserIdAndTokenType(
        ByTokenType $path,
        AddARegistrationOrDeviceTokenRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): AddARegistrationOrDeviceTokenResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/users/{user_id}/push/{token_type}',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => AddARegistrationOrDeviceTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
