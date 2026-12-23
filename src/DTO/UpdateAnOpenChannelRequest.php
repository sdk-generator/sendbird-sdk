<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class UpdateAnOpenChannelRequest extends DTO
{
    public string|UploadedFileInterface $cover_file;

    public string $cover_url;

    public string $custom_type;

    public string $data;

    public string $name;

    public Strings $operator_ids;
}
