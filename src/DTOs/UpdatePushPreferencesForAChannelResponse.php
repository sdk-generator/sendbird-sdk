<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\SendbirdPushTriggerOption;

final class UpdatePushPreferencesForAChannelResponse extends DTO
{
    public bool $enable;

    public string $push_sound;

    public SendbirdPushTriggerOption $push_trigger_option;
}
