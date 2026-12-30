<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams;

/**
 * When a build a dependency caused goes live: `automatic` on its own, `manual` when `rollbackDocsPublish` sets it live. A value equal to the team's policy for production is not stored, so the project keeps following the team.
 */
enum Promotion: string
{
    case AUTOMATIC = 'automatic';

    case MANUAL = 'manual';
}
