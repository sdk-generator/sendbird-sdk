<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateSpecificUserMetadataRequest extends DTO
{
    #[Required]
    public string $value;
}
