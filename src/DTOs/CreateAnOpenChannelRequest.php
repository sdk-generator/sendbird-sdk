<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class CreateAnOpenChannelRequest extends DTO
{
    public string $channel_url;

    public string|UploadedFileInterface $cover_file;

    public string $cover_url;

    public string $custom_type;

    public string $data;

    public bool $is_dynamic_partitioned;

    public bool $is_ephemeral;

    public string $name;

    public Strings $operator_ids;
}
