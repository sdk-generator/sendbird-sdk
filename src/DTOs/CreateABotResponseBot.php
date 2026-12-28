<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateABotResponseBot extends DTO
{
    public string $ai_agent_type;

    public stdClass $bot_metadata;

    public string $bot_nickname;

    public string $bot_profile_url;

    public bool $bot_require_auth_for_profile_image;

    public string $bot_token;

    public string $bot_type;

    #[Required]
    public string $bot_userid;

    public bool $feedback;
}
