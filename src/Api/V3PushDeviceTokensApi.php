<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\Collections\{
    RemoveARegistrationOrDeviceTokenFromAnOwnerResponse, ViewWhoOwnsARegistrationOrDeviceTokenResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\TokenTokenTypePath;

final class V3PushDeviceTokensApi extends SendbirdSDK
{
    public static function deleteByTokenTypeAndToken(
        TokenTokenTypePath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): RemoveARegistrationOrDeviceTokenFromAnOwnerResponse {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/push/device_tokens/{token_type}/{token}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => RemoveARegistrationOrDeviceTokenFromAnOwnerResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByTokenTypeAndToken(
        TokenTokenTypePath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ViewWhoOwnsARegistrationOrDeviceTokenResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/push/device_tokens/{token_type}/{token}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => ViewWhoOwnsARegistrationOrDeviceTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
