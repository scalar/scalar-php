<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\Rules\Rule;
use ScalarSdk\ServiceContracts\RulesContract;
use ScalarSdk\UID;

/**
 * Rules.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RulesService implements RulesContract
{
    /**
     * @api
     */
    public RulesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new RulesRawService($client);
    }

    /**
     * @api
     *
     * Create a rule in a namespace.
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
    ): UID {
        $params = Util::removeNulls([
            'document' => $document,
            'slug' => $slug,
            'title' => $title,
            'description' => $description,
            'isPrivate' => $isPrivate,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createRuleset(
            $namespace,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Grant an access group to a rule.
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
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createRulesetAccessGroup(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a rule by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteRuleset(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['namespace' => $namespace]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteRuleset(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove an access group from a rule.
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
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteRulesetAccessGroup(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List all rulesets in a namespace.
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
    ): array {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listRulesets(
            $namespace,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a rule document by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRulesetDocument(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): string {
        $params = Util::removeNulls(['namespace' => $namespace]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveRulesetDocument(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update rule metadata by slug.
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
    ): mixed {
        $params = Util::removeNulls([
            'pathnamespace' => $pathnamespace,
            'description' => $description,
            'isPrivate' => $isPrivate,
            'bodynamespace' => $bodynamespace,
            'slug' => $slug,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateRuleset(
            $slug_,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
