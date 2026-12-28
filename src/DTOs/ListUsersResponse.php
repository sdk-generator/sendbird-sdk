<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdUserArray;

final class ListUsersResponse extends DTO
{
    public string $next;

    public SendbirdUserArray $users;
}
