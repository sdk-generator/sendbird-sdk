<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{CheckIfMemberResponse, GroupChannelListMembersResponse};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Members\Get as MembersGet;
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Members\ByUserId\Get as ByUserIdGet;
use \SendbirdSDK\Path\V3\GroupChannels\ByChannelUrl\Members\ByUserId;
use \SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Members\Get;

final class MembersApi extends SendbirdSDK
{
    public static function getByChannelUrl(
        string $channel_url,
        ?Get $query = null,
        MembersGet $headers = new MembersGet(),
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
        ByUserId $path,
        ByUserIdGet $headers = new ByUserIdGet(),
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
