<?php
declare(strict_types=1);

namespace SendbirdSDK\Enums;

enum Order2: string
{
    case MemberNicknameAlphabetical = 'member_nickname_alphabetical';
    case OperatorThenMemberAlphabetical = 'operator_then_member_alphabetical';
}
