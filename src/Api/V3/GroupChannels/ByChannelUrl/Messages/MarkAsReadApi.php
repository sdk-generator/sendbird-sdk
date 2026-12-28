<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl\Messages;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\MarkChannelMessagesAsReadRequest;
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Messages\MarkAsRead\Put;

final class MarkAsReadApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        MarkChannelMessagesAsReadRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/group_channels/{channel_url}/messages/mark_as_read',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
