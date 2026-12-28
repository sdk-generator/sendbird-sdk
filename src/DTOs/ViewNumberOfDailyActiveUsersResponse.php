<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ViewNumberOfDailyActiveUsersResponse extends DTO
{
    public int $dau;
}
