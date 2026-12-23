<?php
declare(strict_types=1);

namespace SendbirdSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfMonthlyActiveUsersResponse;
use \SendbirdSDK\Headers\ApiTokenHeaders9d7af650;
use \SendbirdSDK\Query\DateQuery;

final class V3ApplicationsMauApi extends SendbirdSDK
{
    public static function get(
        ?DateQuery $query = null,
        ApiTokenHeaders9d7af650 $headers = new ApiTokenHeaders9d7af650(),
        ?Connector $connector = null,
    ): ViewNumberOfMonthlyActiveUsersResponse {
        return self::call(
            method: Methods::GET,
            uri: '/v3/applications/mau',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => ViewNumberOfMonthlyActiveUsersResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
