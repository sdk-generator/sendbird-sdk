<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{FreezeAGroupChannelRequest, SendbirdGroupChannelDetail};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3GroupChannelsFreezeApi extends SendbirdSDK
{
    public static function putByChannelUrl(
        string $channel_url,
        FreezeAGroupChannelRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
