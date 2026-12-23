<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Enums\Name;

final class ChooseAPushNotificationContentTemplateRequest extends DTO
{
    #[Required]
    public Name $name;
}
