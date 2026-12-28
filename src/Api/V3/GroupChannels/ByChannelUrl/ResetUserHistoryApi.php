<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ResetChatHistoryRequest, ResetChatHistoryResponse};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\ResetUserHistory\Put;

final class ResetUserHistoryApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        ResetChatHistoryRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): ResetChatHistoryResponse {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/group_channels/{channel_url}/reset_user_history',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResetChatHistoryResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
