<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class SendbirdExtendedMessagePayload extends DTO
{
    public stdClass $custom_view;

    public Strings $suggested_replies;
}
