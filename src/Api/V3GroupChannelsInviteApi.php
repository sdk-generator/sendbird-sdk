<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{InviteAsMembersRequest, InviteAsMembersResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3GroupChannelsInviteApi extends SendbirdSDK
{
    public static function postByChannelUrl(
        string $channel_url,
        InviteAsMembersRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): InviteAsMembersResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/group_channels/{channel_url}/invite',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => InviteAsMembersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
