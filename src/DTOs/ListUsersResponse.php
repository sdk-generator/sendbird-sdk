<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListUsersResponseUsers;

final class ListUsersResponse extends DTO
{
    public string $next;

    public ListUsersResponseUsers $users;
}
