<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class UpdateAChannelMetadataRequest extends DTO
{
    #[Required, NullableField]
    public ?stdClass $metadata;

    public bool $upsert;
}
