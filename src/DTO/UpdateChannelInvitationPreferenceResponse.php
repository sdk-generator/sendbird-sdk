<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateChannelInvitationPreferenceResponse extends DTO
{
    public bool $auto_accept;
}
