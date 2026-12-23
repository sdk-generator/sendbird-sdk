<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListMessagesResponseMessages;

final class ListMessagesResponse extends DTO
{
    public ListMessagesResponseMessages $messages;
}
