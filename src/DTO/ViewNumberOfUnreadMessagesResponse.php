<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ViewNumberOfUnreadMessagesResponse extends DTO
{
    public int $unread_count;
}
