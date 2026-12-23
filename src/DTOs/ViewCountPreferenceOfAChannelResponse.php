<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\ViewCountPreferenceOfAChannelResponseCountPreference;

final class ViewCountPreferenceOfAChannelResponse extends DTO
{
    public ViewCountPreferenceOfAChannelResponseCountPreference $count_preference;
}
