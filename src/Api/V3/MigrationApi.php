<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\MigrateMessagesRequest;
use \SendbirdSDK\Headers\V3\Migration\ByTargetChannelUrl\Post;

final class MigrationApi extends SendbirdSDK
{
    public static function postByTargetChannelUrl(
        string $target_channel_url,
        MigrateMessagesRequest|null $body = null,
        Post $headers = new Post(),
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
