<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ChooseAPushNotificationContentTemplateRequest, ChooseAPushNotificationContentTemplateResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3UsersPushTemplateApi extends SendbirdSDK
{
    public static function putByUserId(
        string $user_id,
        ChooseAPushNotificationContentTemplateRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ChooseAPushNotificationContentTemplateResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/push/template',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ChooseAPushNotificationContentTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
