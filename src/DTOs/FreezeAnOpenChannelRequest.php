<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FreezeAnOpenChannelRequest extends DTO
{
    #[Required]
    public bool $freeze;
}
