<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\SendbirdSortedMetaarrayInnerArray;

final class UpdateExtraDataInAMessageResponse extends DTO
{
    public SendbirdSortedMetaarrayInnerArray $sorted_metaarray;
}
