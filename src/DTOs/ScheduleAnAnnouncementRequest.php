<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class ScheduleAnAnnouncementRequest extends DTO
{
    public string $announcement_group;

    public bool $assign_sender_as_channel_inviter;

    public string $cease_at;

    public bool $create_channel;

    public ScheduleAnAnnouncementRequestCreateChannelOptions $create_channel_options;

    public bool $enable_push;

    public int $end_at;

    public bool $keep_channel_hidden_for_sender;

    public bool $mark_as_read;

    public ScheduleAnAnnouncementRequestMessage $message;

    public string $resume_at;

    public int $scheduled_at;

    public bool $send_to_frozen_channels;

    public string $target_at;

    public string $target_channel_type;

    public string $target_custom_type;

    public Strings $target_list;

    public string $unique_id;
}
