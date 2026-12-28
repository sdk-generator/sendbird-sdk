<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId\Push;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\RemoveARegistrationOrDeviceTokenResponse;
use \SendbirdSDK\Headers\V3\Users\ByUserId\Push\ByTokenType\ByToken\Delete;
use \SendbirdSDK\Path\V3\Users\ByUserId\Push\ByTokenType\ByToken;

final class ByTokenTypeApi extends SendbirdSDK
{
    public static function deleteByUserIdAndTokenTypeAndToken(
        ByToken $path,
        Delete $headers = new Delete(),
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
