<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTO\ListBotsResponseBotsInner;
use \TypedArray\TypedCollection;

final class ListBotsResponseBots extends TypedCollection
{
    protected ListBotsResponseBotsInner $type;
}
