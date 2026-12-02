<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\TeamsRawContract;
use ScalarSdk\Teams\Team;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class TeamsRawService implements TeamsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}

    /**
     * @api
     *
     * List all available teams
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<Team>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/teams',
            options: $requestOptions,
            convert: new ListOf(Team::class),
        );
    }
}
