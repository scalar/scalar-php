<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Teams;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Teams\MembersContract;
use ScalarSdk\Teams\Invites\Role;
use ScalarSdk\Teams\Members\MemberListResponse;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class MembersService implements MembersContract
{
    /**
     * @api
     */
    public MembersRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new MembersRawService($client);
    }

    /**
     * @api
     *
     * Change what a member of the current team is allowed to do.
     *
     * @param Role|value-of<Role> $role
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        Role|string $role,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['role' => $role]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $uid,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List the members of the current team, along with the invites still outstanding.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): MemberListResponse
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove someone from the current team.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($uid, requestOptions: $requestOptions);

        return $response->parse();
    }
}
