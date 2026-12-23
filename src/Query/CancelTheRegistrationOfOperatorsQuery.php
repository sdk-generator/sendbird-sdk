<?php
declare(strict_types=1);

namespace SendbirdSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class CancelTheRegistrationOfOperatorsQuery extends QueryParams
{
    public bool $delete_all;

    #[Required]
    public string $operator_ids;
}
