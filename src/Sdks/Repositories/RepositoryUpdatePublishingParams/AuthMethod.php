<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams;

enum AuthMethod: string
{
    case OIDC = 'oidc';

    case ACCESS_TOKEN = 'access-token';
}
