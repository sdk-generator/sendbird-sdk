<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{InviteAsMembersRequest, InviteAsMembersResponse};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Invite\Post;

final class InviteApi extends SendbirdSDK
{
    public static function postByChannelUrl(
        string $channel_url,
        InviteAsMembersRequest|null $body = null,
        Post $headers = new Post(),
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
