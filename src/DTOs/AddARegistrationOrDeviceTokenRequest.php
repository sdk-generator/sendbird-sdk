<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AddARegistrationOrDeviceTokenRequest extends DTO
{
    public string $apns_device_token;

    public string $gcm_reg_token;

    public string $huawei_device_token;
}
