<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\OpenChannels\ByChannelUrl;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{FreezeAnOpenChannelRequest, SendbirdOpenChannel};
use \SendbirdSDK\Headers\V3\OpenChannels\ByChannelUrl\Freeze\Put;

final class FreezeApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        FreezeAnOpenChannelRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): SendbirdOpenChannel {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/open_channels/{channel_url}/freeze',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdOpenChannel::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
