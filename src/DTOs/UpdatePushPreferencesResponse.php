<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{Strings, UpdatePushPreferencesRequestDndSchedulesInnerArray};
use \SendbirdSDK\Enums\SendbirdPushTriggerOption;

final class UpdatePushPreferencesResponse extends DTO
{
    public bool $block_push_from_bots;

    public UpdatePushPreferencesRequestDndSchedulesInnerArray $dnd_schedules;

    public bool $do_not_disturb;

    public bool $enable_push_for_replies;

    public int $end_hour;

    public int $end_min;

    public Strings $push_blocked_bot_ids;

    public string $push_sound;

    public SendbirdPushTriggerOption $push_trigger_option;

    public bool $snooze_enabled;

    public int $snooze_end_ts;

    public int $snooze_start_ts;

    public int $start_hour;

    public int $start_min;

    public string $timezone;
}
