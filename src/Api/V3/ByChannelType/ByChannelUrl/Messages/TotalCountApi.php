<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\ByChannelType\ByChannelUrl\Messages;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\GetTotalNumberOfMessagesInAChannelResponse;
use \SendbirdSDK\Headers\V3\ByChannelType\ByChannelUrl\Messages\TotalCount\Get;
use \SendbirdSDK\Path\V3\ByChannelType\ByChannelUrl\Messages\TotalCount;

final class TotalCountApi extends SendbirdSDK
{
    public static function getByChannelTypeAndChannelUrl(
        TotalCount $path,
        Get $headers = new Get(),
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
