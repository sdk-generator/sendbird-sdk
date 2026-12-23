<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\{CreateAGroupChannelRequestUsers, Strings};

final class CreateAGroupChannelRequest extends DTO
{
    public ?string $access_code;

    public ?bool $block_sdk_user_channel_join;

    public string $channel_url;

    public string|UploadedFileInterface $cover_file;

    public string $cover_url;

    public string $custom_type;

    public string $data;

    public stdClass $hidden_status;

    public stdClass $invitation_status;

    public string $inviter_id;

    public bool $is_distinct;

    public bool $is_ephemeral;

    public bool $is_public;

    public bool $is_super;

    public string $name;

    public Strings $operator_ids;

    public bool $strict;

    public Strings $user_ids;

    #[Required]
    public CreateAGroupChannelRequestUsers $users;
}
