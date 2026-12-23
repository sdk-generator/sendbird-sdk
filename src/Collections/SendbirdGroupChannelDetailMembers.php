<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdMember;
use \TypedArray\TypedCollection;

final class SendbirdGroupChannelDetailMembers extends TypedCollection
{
    protected SendbirdMember $type;
}
