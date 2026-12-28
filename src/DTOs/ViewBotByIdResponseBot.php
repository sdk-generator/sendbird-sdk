<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class ViewBotByIdResponseBot extends DTO
{
    public stdClass $bot_metadata;

    public string $bot_nickname;

    public string $bot_profile_url;

    public string $bot_token;

    public string $bot_type;

    public string $bot_userid;
}
