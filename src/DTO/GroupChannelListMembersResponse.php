<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\GroupChannelListMembersResponseMembers;

final class GroupChannelListMembersResponse extends DTO
{
    #[Required]
    public GroupChannelListMembersResponseMembers $members;

    public string $next;
}
