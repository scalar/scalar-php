<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\TeamsContract;
use ScalarSdk\Services\Teams\InvitesService;
use ScalarSdk\Services\Teams\MembersService;
use ScalarSdk\Teams\Team;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class TeamsService implements TeamsContract
{
    /**
     * @api
     */
    public TeamsRawService $raw;

    /**
     * @api
     */
    public MembersService $members;

    /**
     * @api
     */
    public InvitesService $invites;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new TeamsRawService($client);
        $this->members = new MembersService($client);
        $this->invites = new InvitesService($client);
    }

    /**
     * @api
     *
     * List all available teams
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Team>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }
}
