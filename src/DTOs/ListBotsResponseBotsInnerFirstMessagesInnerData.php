<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class ListBotsResponseBotsInnerFirstMessagesInnerData extends DTO
{
    public Strings $suggested_replies;
}
