<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ListMyGroupChannelsResponse;
use \SendbirdSDK\Headers\V3\Users\ByUserId\MyGroupChannels\Get as MyGroupChannelsGet;
use \SendbirdSDK\Query\V3\Users\ByUserId\MyGroupChannels\Get;

final class MyGroupChannelsApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?Get $query = null,
        MyGroupChannelsGet $headers = new MyGroupChannelsGet(),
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
