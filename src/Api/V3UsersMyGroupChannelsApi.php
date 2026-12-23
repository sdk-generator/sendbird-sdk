<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ListMyGroupChannelsResponse;
use \SendbirdSDK\Headers\ApiTokenHeadersc9f3cd59;
use \SendbirdSDK\Query\ListMyGroupChannelsQuery;

final class V3UsersMyGroupChannelsApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?ListMyGroupChannelsQuery $query = null,
        ApiTokenHeadersc9f3cd59 $headers = new ApiTokenHeadersc9f3cd59(),
        ?Connector $connector = null,
    ): ListMyGroupChannelsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/my_group_channels',
            path: new UriParams(['user_id' => $user_id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ListMyGroupChannelsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
