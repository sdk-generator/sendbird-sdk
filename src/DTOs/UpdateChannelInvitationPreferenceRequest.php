<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateChannelInvitationPreferenceRequest extends DTO
{
    public bool $auto_accept;
}
