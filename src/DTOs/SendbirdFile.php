<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdFileThumbnails;

final class SendbirdFile extends DTO
{
    public string $file_name;

    public int $file_size;

    public string $file_type;

    public bool $require_auth;

    public SendbirdFileThumbnails $thumbnails;

    public string $url;
}
