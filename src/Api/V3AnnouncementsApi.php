<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\{ScheduleAnAnnouncementRequest, ScheduleAnAnnouncementResponse};
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;

final class V3AnnouncementsApi extends SendbirdSDK
{
    public static function post(
        ScheduleAnAnnouncementRequest|null $body = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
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
