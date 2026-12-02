<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\AccessGroups;

use ScalarSdk\AccessGroups\Domains\DomainCreateParams;
use ScalarSdk\AccessGroups\Domains\DomainDeleteParams;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface DomainsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|DomainCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        array|DomainCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|DomainDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        array|DomainDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
