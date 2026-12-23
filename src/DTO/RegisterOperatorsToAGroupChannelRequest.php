<?php
declare(strict_types=1);

namespace SendbirdSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class RegisterOperatorsToAGroupChannelRequest extends DTO
{
    #[Required]
    public Strings $operator_ids;
}
