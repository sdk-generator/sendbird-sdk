<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\CountPreference;

final class UpdateCountPreferenceOfChannelByUrlResponse extends DTO
{
    public CountPreference $count_preference;
}
