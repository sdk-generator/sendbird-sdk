<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdThumbnail;
use \TypedArray\TypedCollection;

final class SendbirdFileThumbnails extends TypedCollection
{
    protected SendbirdThumbnail $type;
}
