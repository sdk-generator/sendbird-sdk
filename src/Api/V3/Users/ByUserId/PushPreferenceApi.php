<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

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
use \SendbirdSDK\Headers\V3\Users\ByUserId\PushPreference\{Delete, Get, Put};
use \SendbirdSDK\Headers\V3\Users\ByUserId\PushPreference\ByChannelUrl\{Get as ByChannelUrlGet, Put as ByChannelUrlPut};
use \SendbirdSDK\Path\V3\Users\ByUserId\PushPreference\ByChannelUrl;

final class PushPreferenceApi extends SendbirdSDK
{
    public static function deleteByUserId(
        string $user_id,
        Delete $headers = new Delete(),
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
        Get $headers = new Get(),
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
        Put $headers = new Put(),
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
        ByChannelUrl $path,
        ByChannelUrlGet $headers = new ByChannelUrlGet(),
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
        ByChannelUrl $path,
        UpdatePushPreferencesForAChannelRequest|null $body = null,
        ByChannelUrlPut $headers = new ByChannelUrlPut(),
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
