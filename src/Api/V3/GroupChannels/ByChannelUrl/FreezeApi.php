<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\GroupChannels\ByChannelUrl;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{FreezeAGroupChannelRequest, SendbirdGroupChannelDetail};
use \SendbirdSDK\Headers\V3\GroupChannels\ByChannelUrl\Freeze\Put;

final class FreezeApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        FreezeAGroupChannelRequest|null $body = null,
        Put $headers = new Put(),
        ?Connector $connector = null,
    ): SendbirdGroupChannelDetail {
        return self::call(
            method: Methods::PUT,
            uri: '/v3/group_channels/{channel_url}/freeze',
            path: new UriParams(['channel_url' => $channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => SendbirdGroupChannelDetail::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
