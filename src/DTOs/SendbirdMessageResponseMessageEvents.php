<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SendbirdMessageResponseMessageEvents extends DTO
{
    public string $send_push_notification;

    public bool $update_last_message;

    public bool $update_mention_count;

    public bool $update_unread_count;
}
