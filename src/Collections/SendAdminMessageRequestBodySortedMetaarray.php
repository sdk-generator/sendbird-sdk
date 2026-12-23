<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdSortedMetaarrayInner;
use \TypedArray\TypedCollection;

final class SendAdminMessageRequestBodySortedMetaarray extends TypedCollection
{
    protected SendbirdSortedMetaarrayInner $type;
}
