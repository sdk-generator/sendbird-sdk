<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateUserMetadataRequest extends DTO
{
    #[Required]
    public stdClass $metadata;
}
