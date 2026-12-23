<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\CountPreference;

final class ViewCountPreferenceOfAChannelResponse extends DTO
{
    public CountPreference $count_preference;
}
