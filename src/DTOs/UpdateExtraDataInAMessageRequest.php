<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\UpdateExtraDataInAMessageRequestSortedMetaarray;

final class UpdateExtraDataInAMessageRequest extends DTO
{
    public string $mode;

    public UpdateExtraDataInAMessageRequestSortedMetaarray $sorted_metaarray;

    public bool $upsert;
}
