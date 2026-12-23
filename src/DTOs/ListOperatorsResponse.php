<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\ListOperatorsResponseOperators;

final class ListOperatorsResponse extends DTO
{
    public string $next;

    public ListOperatorsResponseOperators $operators;
}
