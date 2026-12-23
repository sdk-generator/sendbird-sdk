<?php
declare(strict_types=1);

namespace SendbirdSDK\Collections;

use \SendbirdSDK\DTO\MarkChannelMessagesAsReadRequest;
use \TypedArray\TypedCollection;

final class ViewWhoOwnsARegistrationOrDeviceTokenResponse extends TypedCollection
{
    protected MarkChannelMessagesAsReadRequest $type;
}
