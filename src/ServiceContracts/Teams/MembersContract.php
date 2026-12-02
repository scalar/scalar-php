<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Teams;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Teams\Invites\Role;
use ScalarSdk\Teams\Members\MemberListResponse;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface MembersContract
{
    /**
     * @api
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
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): MemberListResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
