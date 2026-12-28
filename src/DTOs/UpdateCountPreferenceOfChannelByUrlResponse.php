<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\SendbirdGroupChannelCountPreference;

final class UpdateCountPreferenceOfChannelByUrlResponse extends DTO
{
    public SendbirdGroupChannelCountPreference $count_preference;
}
