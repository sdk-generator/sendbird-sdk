<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\UpdatePushPreferencesForAChannelRequestPushTriggerOption;

final class UpdatePushPreferencesForAChannelRequest extends DTO
{
    public string $push_sound;

    #[Required]
    public UpdatePushPreferencesForAChannelRequestPushTriggerOption $push_trigger_option;
}
