<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\Strings;

final class SendbirdSortedMetaarrayInner extends DTO
{
    public string $key;

    public Strings $value;
}
