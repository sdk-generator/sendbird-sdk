<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class SendbirdReaction extends DTO
{
    public string $key;

    public int $updated_at;

    public Strings $user_ids;
}
