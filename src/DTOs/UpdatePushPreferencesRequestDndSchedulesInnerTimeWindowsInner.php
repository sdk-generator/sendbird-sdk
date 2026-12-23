<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdatePushPreferencesRequestDndSchedulesInnerTimeWindowsInner extends DTO
{
    public int $end_hour;

    public int $end_min;

    public int $start_hour;

    public int $start_min;
}
