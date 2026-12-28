<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdMemberArray;

final class GroupChannelListMembersResponse extends DTO
{
    #[Required]
    public SendbirdMemberArray $members;

    public string $next;
}
