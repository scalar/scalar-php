<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories\RepositoryLinkParams;

/**
 * Controls when a build becomes current and syncs to GitHub. The target follows the team's production policy unless it sets its own; a value equal to the team's is not stored. Omit to keep the current setting.
 */
enum Promotion: string
{
    case AUTOMATIC = 'automatic';

    case MANUAL = 'manual';
}
