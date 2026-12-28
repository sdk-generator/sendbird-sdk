<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ScheduleAnAnnouncementRequest, ScheduleAnAnnouncementResponse};
use \SendbirdSDK\Headers\V3\Announcements\Post;

final class AnnouncementsApi extends SendbirdSDK
{
    public static function post(
        ScheduleAnAnnouncementRequest|null $body = null,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): ScheduleAnAnnouncementResponse {
        return self::call(
            method: Methods::POST,
            uri: '/v3/announcements',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ScheduleAnAnnouncementResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
