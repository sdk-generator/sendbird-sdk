<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class LeaveMyGroupChannelsRequest extends DTO
{
    public string $custom_type;
}
