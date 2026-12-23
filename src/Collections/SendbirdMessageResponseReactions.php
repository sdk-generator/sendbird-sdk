<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdReaction;
use \TypedArray\TypedCollection;

final class SendbirdMessageResponseReactions extends TypedCollection
{
    protected SendbirdReaction $type;
}
