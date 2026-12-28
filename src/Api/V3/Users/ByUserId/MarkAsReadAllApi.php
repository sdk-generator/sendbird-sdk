<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Users\ByUserId;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\MarkAllMessagesAsReadRequest;
use \SendbirdSDK\Headers\V3\Users\ByUserId\MarkAsReadAll\Put;

final class MarkAsReadAllApi extends SendbirdSDK
{
    public static function putByUserId(
        string $user_id,
        MarkAllMessagesAsReadRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/users/{user_id}/mark_as_read_all',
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
