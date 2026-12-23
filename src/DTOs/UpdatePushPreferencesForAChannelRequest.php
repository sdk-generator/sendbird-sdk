<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\PushTriggerOption;

final class UpdatePushPreferencesForAChannelRequest extends DTO
{
    public string $push_sound;

    #[Required]
    public PushTriggerOption $push_trigger_option;
}
