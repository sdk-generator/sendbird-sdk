<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdUser;
use \TypedArray\TypedCollection;

final class SendbirdUserArray extends TypedCollection
{
    protected SendbirdUser $type;
}
