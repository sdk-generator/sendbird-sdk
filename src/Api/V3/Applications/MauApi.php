<?php
declare(strict_types=1);

namespace SendbirdSDK\Api\V3\Applications;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendbirdSDK\SendbirdSDK;
use \SendbirdSDK\DTOs\ViewNumberOfMonthlyActiveUsersResponse;
use \SendbirdSDK\Headers\V3\Applications\Mau\Get as MauGet;
use \SendbirdSDK\Query\V3\Applications\Mau\Get;

final class MauApi extends SendbirdSDK
{
    public static function get(
        ?Get $query = null,
        MauGet $headers = new MauGet(),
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
