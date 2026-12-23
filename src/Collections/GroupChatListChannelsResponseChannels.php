<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdGroupChannel;
use \TypedArray\TypedCollection;

final class GroupChatListChannelsResponseChannels extends TypedCollection
{
    protected SendbirdGroupChannel $type;
}
