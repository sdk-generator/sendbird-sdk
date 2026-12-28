<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdMessageResponseArray;

final class ListMessagesResponse extends DTO
{
    public SendbirdMessageResponseArray $messages;
}
