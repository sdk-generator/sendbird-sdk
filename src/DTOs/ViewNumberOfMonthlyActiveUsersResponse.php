<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ViewNumberOfMonthlyActiveUsersResponse extends DTO
{
    public int $mau;
}
