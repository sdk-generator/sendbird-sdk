<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    AddARegistrationOrDeviceTokenRequest, AddARegistrationOrDeviceTokenResponse, ListRegistrationOrDeviceTokensResponse,
    RemoveARegistrationOrDeviceTokenResponse, RemoveAllRegistrationOrDeviceTokenResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\{
    AddARegistrationOrDeviceTokenPath, ListRegistrationOrDeviceTokensPath, RemoveARegistrationOrDeviceTokenPath
};

final class V3UsersPushApi extends SendbirdSDK
{
    public static function deleteByUserId(
        string $user_id,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        ListRegistrationOrDeviceTokensPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
        AddARegistrationOrDeviceTokenPath $path,
        AddARegistrationOrDeviceTokenRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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

    public static function deleteByUserIdAndTokenTypeAndToken(
        RemoveARegistrationOrDeviceTokenPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): RemoveARegistrationOrDeviceTokenResponse {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/push/{token_type}/{token}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => RemoveARegistrationOrDeviceTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
