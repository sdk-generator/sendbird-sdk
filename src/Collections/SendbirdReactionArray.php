<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\SendbirdReaction;
use \TypedArray\TypedCollection;

final class SendbirdReactionArray extends TypedCollection
{
    protected SendbirdReaction $type;
}
