<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendABotMessageResponse extends DTO
{
    public SendbirdMessageResponse $message;
}
