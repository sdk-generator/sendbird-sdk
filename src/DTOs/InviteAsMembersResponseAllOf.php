<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\InviteAsMembersResponseOperators;

final class InviteAsMembersResponseAllOf extends DTO
{
    public InviteAsMembersResponseOperators $operators;
}
