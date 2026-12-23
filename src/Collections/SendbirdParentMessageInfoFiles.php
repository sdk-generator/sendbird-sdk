<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdFile;
use \TypedArray\TypedCollection;

final class SendbirdParentMessageInfoFiles extends TypedCollection
{
    protected SendbirdFile $type;
}
