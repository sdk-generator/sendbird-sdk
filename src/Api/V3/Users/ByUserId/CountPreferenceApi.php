<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    UpdateCountPreferenceOfAChannelRequest, UpdateCountPreferenceOfChannelByUrlResponse,
    ViewCountPreferenceOfAChannelResponse
};
use \SendbirdSDK\Headers\V3\Users\ByUserId\CountPreference\ByChannelUrl\{Get, Put};
use \SendbirdSDK\Path\V3\Users\ByUserId\CountPreference\ByChannelUrl;

final class CountPreferenceApi extends SendbirdSDK
{
    public static function getByUserIdAndChannelUrl(
        ByChannelUrl $path,
        Get $headers = new Get(),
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
        ByChannelUrl $path,
        UpdateCountPreferenceOfAChannelRequest|null $body = null,
        Put $headers = new Put(),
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
