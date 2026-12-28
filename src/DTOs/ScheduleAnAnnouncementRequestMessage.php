<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScheduleAnAnnouncementRequestMessage extends DTO
{
    public string $content;

    public string $custom_type;

    public string $data;

    public string $type;

    public string $user_id;
}
