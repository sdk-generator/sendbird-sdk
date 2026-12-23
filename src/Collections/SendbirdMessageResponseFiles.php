<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTO\SendbirdFile;
use \TypedArray\TypedCollection;

final class SendbirdMessageResponseFiles extends TypedCollection
{
    protected SendbirdFile $type;
}
