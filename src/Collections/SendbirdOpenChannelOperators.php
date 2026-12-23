<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdBasicUserInfo;
use \TypedArray\TypedCollection;

final class SendbirdOpenChannelOperators extends TypedCollection
{
    protected SendbirdBasicUserInfo $type;
}
