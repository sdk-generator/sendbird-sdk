<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdParentMessageInfoFiles;

final class SendbirdParentMessageInfo extends DTO
{
    public string $custom_type;

    public SendbirdFile $file;

    public SendbirdParentMessageInfoFiles $files;

    public string $message;

    public int $ts;

    public string $type;

    public SendbirdUser $user;
}
