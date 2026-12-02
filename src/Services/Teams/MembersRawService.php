<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Teams;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Teams\MembersRawContract;
use ScalarSdk\Teams\Invites\Role;
use ScalarSdk\Teams\Members\MemberListResponse;
use ScalarSdk\Teams\Members\MemberUpdateParams;

/**
 * Teams.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class MembersRawService implements MembersRawContract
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
     * Change what a member of the current team is allowed to do.
     *
     * @param array{role: Role|value-of<Role>}|MemberUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        array|MemberUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemberUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/teams/members/%1$s', $uid],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * List the members of the current team, along with the invites still outstanding.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MemberListResponse>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/teams/members',
            options: $requestOptions,
            convert: MemberListResponse::class,
        );
    }

    /**
     * @api
     *
     * Remove someone from the current team.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/teams/members/%1$s', $uid],
            options: $requestOptions,
            convert: 'mixed',
        );
    }
}
