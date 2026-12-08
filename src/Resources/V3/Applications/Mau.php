<?php

declare(strict_types=1);

namespace SendbirdSDK\Resources\V3\Applications;

final class Mau extends \SendbirdSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/applications/mau',
        'responseType' => '\\SendbirdSDK\\DTOs\\View\\NumberOfMonthlyActiveUsers\\Response',
    ];

    /**
     * View number of monthly active users
     *
     * ## View number of monthly active users
     *
     * Retrieves the number of monthly active users of an application.
     *
     * > **Note**: This metric is scheduled to be calculated every 30 minutes, starting at 00:00 UTC, with the first update at 00:30 UTC.
     *
     *
     * [https://sendbird.com/docs/chat/platform-api/v3/statistics/daus-and-maus/get-number-of-monthly-active-users#1-get-number-of-monthly-active-users](https://sendbird.com/docs/chat/platform-api/v3/statistics/daus-and-maus/get-number-of-monthly-active-users#1-get-number-of-monthly-active-users)
     */
    public function get(?\SendbirdSDK\Params\Query\V3\Applications\Mau\Get $query = null, ?\SendbirdSDK\Headers\V3\Applications\Mau\Get $headers = null): \SendbirdSDK\DTOs\View\NumberOfMonthlyActiveUsers\Response
    {
        /** @var \SendbirdSDK\DTOs\View\NumberOfMonthlyActiveUsers\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
