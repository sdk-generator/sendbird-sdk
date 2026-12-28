<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\MarkChannelMessagesAsReadRequest;
use \TypedArray\TypedCollection;

final class RemoveARegistrationOrDeviceTokenFromAnOwnerResponse extends TypedCollection
{
    protected MarkChannelMessagesAsReadRequest $type;
}
