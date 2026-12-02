<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Mcp;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Mcp\Servers\ServerCreateParams;
use ScalarSdk\Mcp\Servers\ServerListResponseItem;
use ScalarSdk\Mcp\Servers\ServerNewResponse;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface ServersRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ServerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServerNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|ServerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<ServerListResponseItem>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse;
}
