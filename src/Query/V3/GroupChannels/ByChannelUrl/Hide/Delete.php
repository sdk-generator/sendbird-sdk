<?php
declare(strict_types=1);

namespace SendbirdSDK\Query\V3\GroupChannels\ByChannelUrl\Hide;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public bool $should_unhide_all;

    #[Required]
    public string $user_id;
}
