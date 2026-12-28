<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId\MyGroupChannels;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\LeaveMyGroupChannelsRequest;
use \SendbirdSDK\Headers\V3\Users\ByUserId\MyGroupChannels\Leave\Put;

final class LeaveApi extends SendbirdSDK
{
    public static function putByUserId(
        string $user_id,
        LeaveMyGroupChannelsRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/my_group_channels/leave',
            path: new UriParams(['user_id' => $user_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
