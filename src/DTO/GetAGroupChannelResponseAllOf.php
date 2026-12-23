<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetAGroupChannelResponseAllOf extends DTO
{
    public SendbirdGroupChannelDetailChannel $channel;
}
