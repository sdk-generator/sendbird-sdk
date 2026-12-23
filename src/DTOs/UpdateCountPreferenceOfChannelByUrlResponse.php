<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\UpdateCountPreferenceOfChannelByUrlResponseCountPreference;

final class UpdateCountPreferenceOfChannelByUrlResponse extends DTO
{
    public UpdateCountPreferenceOfChannelByUrlResponseCountPreference $count_preference;
}
