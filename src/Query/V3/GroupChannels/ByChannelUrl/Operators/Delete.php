<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Operators;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public bool $delete_all;

    #[Required]
    public string $operator_ids;
}
