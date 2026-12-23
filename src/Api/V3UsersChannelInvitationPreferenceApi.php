<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{
    GetChannelInvitationPreferenceResponse, UpdateChannelInvitationPreferenceRequest,
    UpdateChannelInvitationPreferenceResponse
};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3UsersChannelInvitationPreferenceApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): GetChannelInvitationPreferenceResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/channel_invitation_preference',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            auth: [],
            responses: [200 => GetChannelInvitationPreferenceResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function putByUserId(
        string $user_id,
        UpdateChannelInvitationPreferenceRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): UpdateChannelInvitationPreferenceResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/channel_invitation_preference',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UpdateChannelInvitationPreferenceResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
