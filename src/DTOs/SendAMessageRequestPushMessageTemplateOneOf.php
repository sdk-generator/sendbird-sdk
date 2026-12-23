<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SendAMessageRequestPushMessageTemplateOneOf extends DTO
{
    public string $body;

    public string $title;
}
