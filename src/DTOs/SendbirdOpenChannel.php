<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdOpenChannelOperators;

final class SendbirdOpenChannel extends DTO
{
    #[Required]
    public string $channel_url;

    public string $cover_url;

    public int $created_at;

    public string $custom_type;

    public string $data;

    public bool $freeze;

    public bool $is_dynamic_partitioned;

    public bool $is_ephemeral;

    public int $max_length_message;

    public ?stdClass $metadata;

    public string $name;

    public SendbirdOpenChannelOperators $operators;

    public int $participant_count;
}
