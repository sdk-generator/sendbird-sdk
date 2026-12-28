<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class ListRegistrationOrDeviceTokensResponse extends DTO
{
    public Strings $token;

    public Strings $tokens;

    public string $type;

    public SendbirdBasicUserInfo $user;
}
