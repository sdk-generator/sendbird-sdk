<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;
use \SendbirdSDK\Enums\SendAMessageRequestMessageType;

final class UpdateAMessageRequest extends DTO
{
    public string $custom_type;

    public string $data;

    public string $mention_type;

    public Strings $mentioned_user_ids;

    public string $message;

    #[Required]
    public SendAMessageRequestMessageType $message_type;

    public string $url;
}
