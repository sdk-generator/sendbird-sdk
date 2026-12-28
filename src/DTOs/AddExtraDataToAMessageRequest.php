<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdSortedMetaarrayInnerArray;

final class AddExtraDataToAMessageRequest extends DTO
{
    #[Required]
    public SendbirdSortedMetaarrayInnerArray $sorted_metaarray;
}
