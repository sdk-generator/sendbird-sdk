<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ViewNumberOfChannelsWithUnreadMessagesResponse extends DTO
{
    public int $unread_count;
}
