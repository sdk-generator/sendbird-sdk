<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\MigrateMessagesRequestMessages;

final class MigrateMessagesRequest extends DTO
{
    public MigrateMessagesRequestMessages $messages;

    public bool $rewind_read_ts;

    public bool $update_read_ts;
}
