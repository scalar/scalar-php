<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Teams;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Teams\InvitesRawContract;
use ScalarSdk\Teams\Invites\InviteMemberParams;
use ScalarSdk\Teams\Invites\Role;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class InvitesRawService implements InvitesRawContract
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
     * Withdraw an invite that has not been accepted.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function cancel(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/teams/invites/%1$s', $uid],
            options: $requestOptions,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Invite someone to the current team by email.
     *
     * @param array{
     *   email: string, role: Role|value-of<Role>
     * }|InviteMemberParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function member(
        array|InviteMemberParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = InviteMemberParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/teams/invites',
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Send the invite email again.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function resend(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/teams/invites/%1$s', $uid],
            options: $requestOptions,
            convert: 'mixed',
        );
    }
}
