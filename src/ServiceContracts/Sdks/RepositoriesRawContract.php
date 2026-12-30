<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Sdks;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams;
use ScalarSdk\Sdks\Repositories\RepositoryLinkResponse;
use ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams;
use ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RepositoriesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|RepositoryLinkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepositoryLinkResponse>
     *
     * @throws APIException
     */
    public function link(
        string $uid,
        array|RepositoryLinkParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param Language|value-of<Language> $language
     * @param array<string,mixed>|RepositoryUnlinkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function unlink(
        Language|string $language,
        array|RepositoryUnlinkParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|value-of<\ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language> $language Path param
     * @param array<string,mixed>|RepositoryUpdatePublishingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function updatePublishing(
        \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|string $language,
        array|RepositoryUpdatePublishingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
