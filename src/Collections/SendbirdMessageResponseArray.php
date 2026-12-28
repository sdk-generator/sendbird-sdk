<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdMessageResponse;
use \TypedArray\TypedCollection;

final class SendbirdMessageResponseArray extends TypedCollection
{
    protected SendbirdMessageResponse $type;
}
