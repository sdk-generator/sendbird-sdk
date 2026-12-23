<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTO\SendbirdReaction;
use \TypedArray\TypedCollection;

final class SendbirdMessageResponseReactions extends TypedCollection
{
    protected SendbirdReaction $type;
}
