<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\CountPreference;

final class UpdateCountPreferenceOfAChannelRequest extends DTO
{
    #[Required]
    public CountPreference $count_preference;
}
