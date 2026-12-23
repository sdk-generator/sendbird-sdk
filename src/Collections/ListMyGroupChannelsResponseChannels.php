<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTO\SendbirdGroupChannel;
use \TypedArray\TypedCollection;

final class ListMyGroupChannelsResponseChannels extends TypedCollection
{
    protected SendbirdGroupChannel $type;
}
