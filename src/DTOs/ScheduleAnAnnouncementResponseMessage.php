<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScheduleAnAnnouncementResponseMessage extends DTO
{
    public string $content;

    public string $custom_type;

    public string $data;

    public int $message_retention_hour;

    public string $type;

    public string $user_id;
}
