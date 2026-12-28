<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class SendbirdSmsFallback extends DTO
{
    public Strings $exclude_user_ids;

    public int $wait_seconds;
}
