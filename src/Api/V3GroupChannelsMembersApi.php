<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CheckIfMemberResponse, GroupChannelListMembersResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\ChannelUrlUserIdPath;
use \SendbirdSDK\Query\ListMembersQuery;

final class V3GroupChannelsMembersApi extends SendbirdSDK
{
    public static function getByChannelUrl(
        string $channel_url,
        ?ListMembersQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): GroupChannelListMembersResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/group_channels/{channel_url}/members',
            path: new UriParams(['channel_url' => $channel_url]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => GroupChannelListMembersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByChannelUrlAndUserId(
        ChannelUrlUserIdPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): CheckIfMemberResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/group_channels/{channel_url}/members/{user_id}',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => CheckIfMemberResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
