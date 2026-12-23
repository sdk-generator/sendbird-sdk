<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\UpdateCountPreferenceOfAChannelRequestCountPreference;

final class UpdateCountPreferenceOfAChannelRequest extends DTO
{
    #[Required]
    public UpdateCountPreferenceOfAChannelRequestCountPreference $count_preference;
}
