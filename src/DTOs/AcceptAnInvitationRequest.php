<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AcceptAnInvitationRequest extends DTO
{
    public ?string $access_code;

    #[Required]
    public string $user_id;
}
