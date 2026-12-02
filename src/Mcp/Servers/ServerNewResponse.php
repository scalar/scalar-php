<?php

declare(strict_types=1);

namespace ScalarSdk\Mcp\Servers;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type McpServerShape from \ScalarSdk\Mcp\Servers\McpServer
 *
 * @phpstan-type ServerNewResponseShape = array{server: McpServer|McpServerShape}
 */
final class ServerNewResponse implements BaseModel
{
    /** @use SdkModel<ServerNewResponseShape> */
    use SdkModel;

    #[Required]
    public McpServer $server;

    /**
     * `new ServerNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServerNewResponse::with(server: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServerNewResponse)->withServer(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param McpServer|McpServerShape $server
     */
    public static function with(McpServer|array $server): self
    {
        $self = new self();

        $self['server'] = $server;

        return $self;
    }

    /**
     * @param McpServer|McpServerShape $server
     */
    public function withServer(McpServer|array $server): self
    {
        $self = clone $this;
        $self['server'] = $server;

        return $self;
    }
}
