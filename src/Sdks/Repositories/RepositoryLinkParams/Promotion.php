<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories\RepositoryLinkParams;

/**
 * Controls when a build becomes current and syncs to GitHub. Omit to preserve the saved policy.
 */
enum Promotion: string
{
    case AUTOMATIC = 'automatic';

    case MANUAL = 'manual';
}
