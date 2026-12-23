<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdOpenChannel;
use \TypedArray\TypedCollection;

final class ListOpenChannelsResponseChannels extends TypedCollection
{
    protected SendbirdOpenChannel $type;
}
