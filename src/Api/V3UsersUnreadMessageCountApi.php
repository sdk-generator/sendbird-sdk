<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfUnreadMessagesResponse;
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Query\ViewNumberOfUnreadMessagesQuery;

final class V3UsersUnreadMessageCountApi extends SendbirdSDK
{
    public static function getByUserId(
        string $user_id,
        ?ViewNumberOfUnreadMessagesQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
