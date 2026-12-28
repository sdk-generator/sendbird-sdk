<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScheduleAnAnnouncementRequestCreateChannelOptions extends DTO
{
    public string $cover_url;

    public string $custom_type;

    public string $data;

    public bool $distinct;

    public string $name;
}
