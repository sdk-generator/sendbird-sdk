<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListBlockedUsersResponseUsers;

final class ListBlockedUsersResponse extends DTO
{
    public string $next;

    public ListBlockedUsersResponseUsers $users;
}
