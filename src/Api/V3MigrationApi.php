<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\MigrateMessagesRequest;
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3MigrationApi extends SendbirdSDK
{
    public static function postByTargetChannelUrl(
        string $target_channel_url,
        MigrateMessagesRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::POST,
            uri: '/v3/migration/{target_channel_url}',
            path: new UriParams(['target_channel_url' => $target_channel_url]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
