<?php

declare(strict_types=1);

namespace SendbirdSDK\Collections\Sendbird;

/** @extends \TypedArray\TypedArray<\SendbirdSDK\DTOs\Sendbird\Member> */
final class MemberArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendbirdSDK\DTOs\Sendbird\Member::class;
}
