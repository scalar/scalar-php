<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Teams;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Teams\Invites\Role;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface InvitesContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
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
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function resend(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
