<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfUnreadMessagesResponse;
use \SendbirdSDK\Headers\V3\Users\ByUserId\UnreadMessageCount\Get as UnreadMessageCountGet;
use \SendbirdSDK\Query\V3\Users\ByUserId\UnreadMessageCount\Get;

final class UnreadMessageCountApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?Get $query = null,
        UnreadMessageCountGet $headers = new UnreadMessageCountGet(),
        ?Connector $connector = null,
    ): ViewNumberOfUnreadMessagesResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/users/{user_id}/unread_message_count',
            path: new UriParams(['user_id' => $user_id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ViewNumberOfUnreadMessagesResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
