<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\SendbirdGroupChannelCountPreference;

final class UpdateCountPreferenceOfAChannelRequest extends DTO
{
    #[Required]
    public SendbirdGroupChannelCountPreference $count_preference;
}
