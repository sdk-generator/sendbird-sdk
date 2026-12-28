<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfChannelsWithUnreadMessagesResponse;
use \SendbirdSDK\Headers\V3\Users\ByUserId\UnreadChannelCount\Get as UnreadChannelCountGet;
use \SendbirdSDK\Query\V3\Users\ByUserId\UnreadChannelCount\Get;

final class UnreadChannelCountApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?Get $query = null,
        UnreadChannelCountGet $headers = new UnreadChannelCountGet(),
        ?Connector $connector = null,
    ): ViewNumberOfChannelsWithUnreadMessagesResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/unread_channel_count',
            path: new UriParams(['user_id' => $user_id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ViewNumberOfChannelsWithUnreadMessagesResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
