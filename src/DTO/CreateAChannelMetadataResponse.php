<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class CreateAChannelMetadataResponse extends DTO
{
    public int $include_ts;

    public stdClass $metadata;
}
