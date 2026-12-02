<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams;

enum Access: string
{
    case PUBLIC = 'public';

    case RESTRICTED = 'restricted';
}
