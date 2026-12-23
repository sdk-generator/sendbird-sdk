<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\GetTotalNumberOfMessagesInAChannelResponse;
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Path\GetTotalNumberOfMessagesInAChannelPath;

final class V3MessagesTotalCountApi extends SendbirdSDK
{
    public static function getByChannelTypeAndChannelUrl(
        GetTotalNumberOfMessagesInAChannelPath $path,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): GetTotalNumberOfMessagesInAChannelResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/{channel_type}/{channel_url}/messages/total_count',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => GetTotalNumberOfMessagesInAChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
