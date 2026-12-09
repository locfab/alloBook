<?php

namespace App\Enums;

enum FriendshipStatus: int
{
    case Pending = 0;
    case Accepted = 1;
    case Denied = 2;
    case Blocked = 3;
}
