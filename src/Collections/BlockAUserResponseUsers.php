<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdUser;
use \TypedArray\TypedCollection;

final class BlockAUserResponseUsers extends TypedCollection
{
    protected SendbirdUser $type;
}
