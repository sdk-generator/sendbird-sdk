<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\MigrateMessagesRequest\Messages;

final class MigrateMessagesRequest extends DTO
{
    public Messages $messages;

    public bool $rewind_read_ts;

    public bool $update_read_ts;
}
