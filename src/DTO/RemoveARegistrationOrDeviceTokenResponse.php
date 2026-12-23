<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RemoveARegistrationOrDeviceTokenResponse extends DTO
{
    public string $token;

    public SendbirdBasicUserInfo $user;
}
