<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Teams\Team;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface TeamsContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Team>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array;
}
