<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetAGroupChannelResponseAllOf extends DTO
{
    public SendbirdGroupChannelDetailChannel $channel;
}
