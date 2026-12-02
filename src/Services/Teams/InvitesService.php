<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Teams;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Teams\InvitesContract;
use ScalarSdk\Teams\Invites\Role;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class InvitesService implements InvitesContract
{
    /**
     * @api
     */
    public InvitesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new InvitesRawService($client);
    }

    /**
     * @api
     *
     * Withdraw an invite that has not been accepted.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancel($uid, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Invite someone to the current team by email.
     *
     * @param Role|value-of<Role> $role
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function member(
        string $email,
        Role|string $role,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['email' => $email, 'role' => $role]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->member(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Send the invite email again.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function resend(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->resend($uid, requestOptions: $requestOptions);

        return $response->parse();
    }
}
