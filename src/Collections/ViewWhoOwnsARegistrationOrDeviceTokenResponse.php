<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTOs\MarkChannelMessagesAsReadRequest;
use \TypedArray\TypedCollection;

final class ViewWhoOwnsARegistrationOrDeviceTokenResponse extends TypedCollection
{
    protected MarkChannelMessagesAsReadRequest $type;
}
