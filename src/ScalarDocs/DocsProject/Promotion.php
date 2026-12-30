<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\DocsProject;

/**
 * When a build a dependency caused goes live: the project's own setting, else the team's policy for production. `manual` holds it until `rollbackDocsPublish` sets it live.
 */
enum Promotion: string
{
    case AUTOMATIC = 'automatic';

    case MANUAL = 'manual';
}
