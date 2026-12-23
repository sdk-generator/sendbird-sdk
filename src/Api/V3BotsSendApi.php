<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{SendABotMessageRequest, SendABotMessageResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3BotsSendApi extends SendbirdSDK
{
    public static function postByBotUserid(
        string $bot_userid,
        SendABotMessageRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): SendABotMessageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/bots/{bot_userid}/send',
            path: new UriParams(['bot_userid' => $bot_userid]),
            headers: $headers,
            body: $body,
            contentType: 'multipart/form-data',
            auth: [],
            responses: [200 => SendABotMessageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
