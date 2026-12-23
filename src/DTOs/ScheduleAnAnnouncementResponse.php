<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScheduleAnAnnouncementResponse extends DTO
{
    public string $announcement_group;

    public string $cease_at;

    public int $completed_at;

    public bool $create_channel;

    public ScheduleAnAnnouncementRequestCreateChannelOptions $create_channel_options;

    public bool $enable_push;

    public int $end_at;

    public bool $mark_as_read;

    public ScheduleAnAnnouncementResponseMessage $message;

    public int $open_count;

    public float $open_rate;

    public string $priority;

    public string $resume_at;

    public int $scheduled_at;

    public bool $send_to_frozen_channels;

    public int $sent_channel_count;

    public int $sent_user_count;

    public string $status;

    public string $target_at;

    public int $target_channel_count;

    public string $target_channel_type;

    public string $target_custom_type;

    public int $target_user_count;

    public string $unique_id;
}
