<?php
declare(strict_types=1);

namespace SendbirdSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendbirdSDK\Collections\NullableMixeds;

final class ListBotsResponseBotsInnerSafeguard extends DTO
{
    public NullableMixeds $banned_phrases;

    public bool $enabled;

    public string $message;

    public bool $pii_masking;
}
