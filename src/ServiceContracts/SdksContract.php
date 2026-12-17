<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Sdk;
use ScalarSdk\Sdks\SdkBuildResponse;
use ScalarSdk\Sdks\SdkCreateParams\Language;
use ScalarSdk\Sdks\SdkListResponse;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface SdksContract
{
    /**
     * @api
     *
     * @param list<Language|value-of<Language>> $languages Languages to create. Defaults to the targets declared by config.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $apiUID,
        ?string $className = null,
        ?string $config = null,
        ?array $languages = null,
        ?string $slug = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): Sdk;

    /**
     * @api
     *
     * @param mixed $apiVersion Removed. A request that carries it is refused with a 400.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        ?string $apiUID = null,
        mixed $apiVersion = null,
        ?string $config = null,
        ?bool $isPrivate = null,
        ?string $slug = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): null;

    /**
     * @api
     *
     * @param string $cursor the `nextCursor` of the previous page, to continue after it
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        ?int $limit = null,
        ?string $namespace = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): SdkListResponse;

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
    ): null;

    /**
     * @api
     *
     * @param list<\ScalarSdk\Sdks\SdkBuildParams\Language|value-of<\ScalarSdk\Sdks\SdkBuildParams\Language>> $languages
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function build(
        string $uid,
        ?string $config = null,
        ?string $customCodeRef = null,
        ?array $languages = null,
        ?string $version = null,
        RequestOptions|array|null $requestOptions = null,
    ): SdkBuildResponse;
}
