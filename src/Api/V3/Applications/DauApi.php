<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Applications;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfDailyActiveUsersResponse;
use \SendbirdSDK\Headers\V3\Applications\Dau\Get as DauGet;
use \SendbirdSDK\Query\V3\Applications\Dau\Get;

final class DauApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        DauGet $headers = new DauGet(),
        ?Connector $connector = null,
    ): ViewNumberOfDailyActiveUsersResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/applications/dau',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ViewNumberOfDailyActiveUsersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
