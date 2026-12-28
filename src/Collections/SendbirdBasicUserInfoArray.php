<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdBasicUserInfo;
use \TypedArray\TypedCollection;

final class SendbirdBasicUserInfoArray extends TypedCollection
{
    protected SendbirdBasicUserInfo $type;
}
