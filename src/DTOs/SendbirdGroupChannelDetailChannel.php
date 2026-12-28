<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SendbirdGroupChannelDetailChannel extends DTO
{
    public string $channel_url;

    public string $cover_url;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public int $max_length_message;

    public int $member_count;

    public string $name;
}
