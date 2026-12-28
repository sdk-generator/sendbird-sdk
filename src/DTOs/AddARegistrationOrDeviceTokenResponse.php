<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AddARegistrationOrDeviceTokenResponse extends DTO
{
    public string $token;

    public string $type;

    public SendbirdBasicUserInfo $user;
}
