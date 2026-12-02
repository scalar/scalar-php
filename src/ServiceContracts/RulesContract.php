<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Rules\Rule;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RulesContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createRuleset(
        string $namespace,
        string $document,
        string $slug,
        string $title,
        ?string $description = null,
        ?bool $isPrivate = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createRulesetAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteRuleset(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteRulesetAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Rule>
     *
     * @throws APIException
     */
    public function listRulesets(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): array;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRulesetDocument(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): string;

    /**
     * @api
     *
     * @param string $slug_ Path param
     * @param string $pathnamespace Path param
     * @param string $description Body param
     * @param bool $isPrivate Body param
     * @param string $bodynamespace Body param
     * @param string $slug Body param
     * @param string $title Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateRuleset(
        string $slug_,
        string $pathnamespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $bodynamespace = null,
        ?string $slug = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
