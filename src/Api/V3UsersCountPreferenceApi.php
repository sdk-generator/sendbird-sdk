<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    UpdateCountPreferenceOfAChannelRequest, UpdateCountPreferenceOfChannelByUrlResponse,
    ViewCountPreferenceOfAChannelResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\ChannelUrlUserIdPath;

final class V3UsersCountPreferenceApi extends SendbirdSDK
{
    public static function getByUserIdAndChannelUrl(
        ChannelUrlUserIdPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ViewCountPreferenceOfAChannelResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/count_preference/{channel_url}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => ViewCountPreferenceOfAChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserIdAndChannelUrl(
        ChannelUrlUserIdPath $path,
        UpdateCountPreferenceOfAChannelRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): UpdateCountPreferenceOfChannelByUrlResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/count_preference/{channel_url}',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdateCountPreferenceOfChannelByUrlResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
