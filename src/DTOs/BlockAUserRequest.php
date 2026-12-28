<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class BlockAUserRequest extends DTO
{
    public string $target_id;

    public Strings $user_ids;
}
