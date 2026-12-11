<?php

declare(strict_types=1);

namespace SendbirdSDK\Collections\Sendbird\Message;

/** @extends \TypedArray\TypedArray<\SendbirdSDK\DTOs\Sendbird\Message\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendbirdSDK\DTOs\Sendbird\Message\Response::class;
}
