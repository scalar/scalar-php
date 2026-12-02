<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Invites;

enum Role: string
{
    case OWNER = 'owner';

    case ADMIN = 'admin';

    case EDITOR = 'editor';

    case VIEWER = 'viewer';
}
