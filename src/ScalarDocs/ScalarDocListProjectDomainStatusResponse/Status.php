<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse;

enum Status: string
{
    case VERIFIED = 'verified';

    case PENDING = 'pending';

    case MISCONFIGURED = 'misconfigured';
}
