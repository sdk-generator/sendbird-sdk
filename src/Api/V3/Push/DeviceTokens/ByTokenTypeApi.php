<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Push\DeviceTokens;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\Collections\{
    RemoveARegistrationOrDeviceTokenFromAnOwnerResponse, ViewWhoOwnsARegistrationOrDeviceTokenResponse
};
use \SendbirdSDK\Headers\V3\Push\DeviceTokens\ByTokenType\ByToken\{Delete, Get};
use \SendbirdSDK\Path\V3\Push\DeviceTokens\ByTokenType\ByToken;

final class ByTokenTypeApi extends SendbirdSDK
{
    public static function deleteByTokenTypeAndToken(
        ByToken $path,
        Delete $headers = new Delete(),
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
        ByToken $path,
        Get $headers = new Get(),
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
