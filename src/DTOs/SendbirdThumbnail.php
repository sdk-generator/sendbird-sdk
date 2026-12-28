<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SendbirdThumbnail extends DTO
{
    public int $height;

    public string $plain_url;

    public int $real_height;

    public int $real_width;

    public string $url;

    public int $width;
}
