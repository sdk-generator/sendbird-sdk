<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\UpdateExtraDataInAMessageResponseSortedMetaarray;

final class UpdateExtraDataInAMessageResponse extends DTO
{
    public UpdateExtraDataInAMessageResponseSortedMetaarray $sorted_metaarray;
}
