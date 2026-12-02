<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\ServiceContracts\McpContract;
use ScalarSdk\Services\Mcp\ServersService;

final class McpService implements McpContract
{
    /**
     * @api
     */
    public McpRawService $raw;

    /**
     * @api
     */
    public ServersService $servers;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new McpRawService($client);
        $this->servers = new ServersService($client);
    }
}
