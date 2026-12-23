<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\BlockAUserResponseUsers;

final class BlockAUserResponse extends DTO
{
    public string $next;

    public BlockAUserResponseUsers $users;
}
