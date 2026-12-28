<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\ListBotsResponseBotsInner;
use \TypedArray\TypedCollection;

final class ListBotsResponseBotsInnerArray extends TypedCollection
{
    protected ListBotsResponseBotsInner $type;
}
