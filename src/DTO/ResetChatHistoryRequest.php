<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResetChatHistoryRequest extends DTO
{
    public bool $reset_all;

    #[Required]
    public string $user_id;
}
