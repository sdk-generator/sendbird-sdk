<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\AddExtraDataToAMessageResponseSortedMetaarray;

final class AddExtraDataToAMessageResponse extends DTO
{
    public AddExtraDataToAMessageResponseSortedMetaarray $sorted_metaarray;
}
