<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Mcp;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Mcp\Servers\ServerListResponseItem;
use ScalarSdk\Mcp\Servers\ServerNewResponse;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface ServersContract
{
    /**
     * @api
     *
     * @param list<string> $projectUIDs
     * @param list<string> $versionUIDs
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        ?array $projectUIDs = null,
        ?string $slug = null,
        ?array $versionUIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ServerNewResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<ServerListResponseItem>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array;
}
