<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\UpdatePushPreferencesRequestDndSchedulesInnerTimeWindows;
use \SendbirdSDK\Enums\DayOfWeek;

final class UpdatePushPreferencesRequestDndSchedulesInner extends DTO
{
    public DayOfWeek $day_of_week;

    public UpdatePushPreferencesRequestDndSchedulesInnerTimeWindows $time_windows;
}
