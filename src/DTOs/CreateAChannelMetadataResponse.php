<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class CreateAChannelMetadataResponse extends DTO
{
    public int $include_ts;

    public stdClass $metadata;
}
