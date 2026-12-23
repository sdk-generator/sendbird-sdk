<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    UpdatePushPreferencesForAChannelRequest, UpdatePushPreferencesForAChannelResponse, UpdatePushPreferencesRequest,
    UpdatePushPreferencesResponse, ViewPushPreferencesForAChannelResponse, ViewPushPreferencesResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\ChannelUrlUserIdPath;

final class V3UsersPushPreferenceApi extends SendbirdSDK
{
    public static function deleteByUserId(
        string $user_id,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::DELETE,
            uri: '/v3/users/{user_id}/push_preference',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByUserId(
        string $user_id,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ViewPushPreferencesResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/push_preference',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => ViewPushPreferencesResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserId(
        string $user_id,
        UpdatePushPreferencesRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): UpdatePushPreferencesResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/push_preference',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdatePushPreferencesResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByUserIdAndChannelUrl(
        ChannelUrlUserIdPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ViewPushPreferencesForAChannelResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/push_preference/{channel_url}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => ViewPushPreferencesForAChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserIdAndChannelUrl(
        ChannelUrlUserIdPath $path,
        UpdatePushPreferencesForAChannelRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): UpdatePushPreferencesForAChannelResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/push_preference/{channel_url}',
            path: $path,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdatePushPreferencesForAChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
