<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class CreateAChannelMetadataRequest extends DTO
{
    public bool $include_ts;

    #[Required, NullableField]
    public ?stdClass $metadata;
}
