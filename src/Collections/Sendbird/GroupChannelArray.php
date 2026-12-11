<?php

declare(strict_types=1);

namespace SendbirdSDK\Collections\Sendbird;

/** @extends \TypedArray\TypedArray<\SendbirdSDK\DTOs\Sendbird\GroupChannel> */
final class GroupChannelArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendbirdSDK\DTOs\Sendbird\GroupChannel::class;
}
