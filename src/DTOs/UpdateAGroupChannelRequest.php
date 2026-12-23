<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class UpdateAGroupChannelRequest extends DTO
{
    public ?string $access_code;

    public string|UploadedFileInterface $cover_file;

    public string $cover_url;

    public string $custom_type;

    public string $data;

    public bool $is_distinct;

    public bool $is_public;

    public bool $is_super;

    public string $name;

    public Strings $operator_ids;
}
