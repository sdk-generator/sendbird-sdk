<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ResetChatHistoryRequest, ResetChatHistoryResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3GroupChannelsResetUserHistoryApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        ResetChatHistoryRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
