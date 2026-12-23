<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class UnhideAChannelQuery extends QueryParams
{
    public bool $should_unhide_all;

    #[Required]
    public string $user_id;
}
