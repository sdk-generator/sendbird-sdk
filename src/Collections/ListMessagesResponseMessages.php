<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdMessageResponse;
use \TypedArray\TypedCollection;

final class ListMessagesResponseMessages extends TypedCollection
{
    protected SendbirdMessageResponse $type;
}
