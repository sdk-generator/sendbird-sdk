<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\ChooseAPushNotificationContentTemplateRequestName;

final class ChooseAPushNotificationContentTemplateRequest extends DTO
{
    #[Required]
    public ChooseAPushNotificationContentTemplateRequestName $name;
}
