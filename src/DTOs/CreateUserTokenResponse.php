<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CreateUserTokenResponse extends DTO
{
    public int $expires_at;

    public string $token;
}
