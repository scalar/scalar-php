<?php

declare(strict_types=1);

namespace ScalarSdk\ManagedDocVersion;

enum EmbedStatus: string
{
    case COMPLETE = 'complete';

    case FAILED = 'failed';
}
