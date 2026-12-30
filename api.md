# Scalar PHP API

Complete reference of every operation, grouped by resource. See [the README](./README.md) for usage and configuration.

## Contents

- [`Registry`](#registry)
  - [List all API Documents](#list-all-api-documents)
  - [List API Documents in a namespace](#list-api-documents-in-a-namespace)
  - [Create API Document](#create-api-document)
  - [Update API Document metadata](#update-api-document-metadata)
  - [Delete API Document](#delete-api-document)
  - [Get API Document](#get-api-document)
  - [Update API Document version](#update-api-document-version)
  - [Delete API Document version](#delete-api-document-version)
  - [Get API Document version metadata](#get-api-document-version-metadata)
  - [Create API Document version](#create-api-document-version)
  - [Add access group](#add-access-group)
  - [Remove access group](#remove-access-group)
- [`Schemas`](#schemas)
  - [List all shared components](#list-all-shared-components)
  - [Create a shared component](#create-a-shared-component)
  - [Update shared component metadata](#update-shared-component-metadata)
  - [Delete a shared component](#delete-a-shared-component)
  - [`Schemas Version`](#schemas-version)
    - [Get a shared component document](#get-a-shared-component-document)
    - [Delete a shared component version](#delete-a-shared-component-version)
    - [Create a shared component version](#create-a-shared-component-version)
  - [`Schemas AccessGroup`](#schemas-accessgroup)
    - [Add shared component access group](#add-shared-component-access-group)
    - [Remove shared component access group](#remove-shared-component-access-group)
- [`LoginPortals`](#loginportals)
  - [Get a login portal](#get-a-login-portal)
  - [Update portal metadata](#update-portal-metadata)
  - [Delete a login portal](#delete-a-login-portal)
  - [Create a portal](#create-a-portal)
  - [List all portals](#list-all-portals)
- [`AccessGroups`](#accessgroups)
  - [Create an access group](#create-an-access-group)
  - [Get an access group](#get-an-access-group)
  - [Update an access group](#update-an-access-group)
  - [Delete an access group](#delete-an-access-group)
  - [`AccessGroups Domains`](#accessgroups-domains)
    - [Add an allowed email domain](#add-an-allowed-email-domain)
    - [Remove an allowed email domain](#remove-an-allowed-email-domain)
- [`Rules`](#rules)
  - [List all rules](#list-all-rules)
  - [Create a rule](#create-a-rule)
  - [Update rule metadata](#update-rule-metadata)
  - [Delete a rule](#delete-a-rule)
  - [Get a rule](#get-a-rule)
  - [Add rule access group](#add-rule-access-group)
  - [Remove rule access group](#remove-rule-access-group)
- [`Themes`](#themes)
  - [List all themes](#list-all-themes)
  - [Create a theme](#create-a-theme)
  - [Update theme metadata](#update-theme-metadata)
  - [Update theme document](#update-theme-document)
  - [Delete a theme](#delete-a-theme)
  - [Get a theme](#get-a-theme)
- [`Teams`](#teams)
  - [List teams](#list-teams)
  - [`Teams Members`](#teams-members)
    - [List team members](#list-team-members)
    - [Change a member role](#change-a-member-role)
    - [Remove a member](#remove-a-member)
  - [`Teams Invites`](#teams-invites)
    - [Invite a member](#invite-a-member)
    - [Resend an invite](#resend-an-invite)
    - [Cancel an invite](#cancel-an-invite)
- [`ScalarDocs`](#scalardocs)
  - [List all projects](#list-all-projects)
  - [Create a project](#create-a-project)
  - [Publish a project](#publish-a-project)
  - [List all docs projects](#list-all-docs-projects)
  - [Create a docs project](#create-a-docs-project)
  - [Get a docs project](#get-a-docs-project)
  - [Update a docs project](#update-a-docs-project)
  - [Delete a docs project](#delete-a-docs-project)
  - [Publish a docs project](#publish-a-docs-project)
  - [Read the site config](#read-the-site-config)
  - [Write the site config](#write-the-site-config)
  - [Get the site domains](#get-the-site-domains)
  - [Check domain DNS](#check-domain-dns)
- [`Namespaces`](#namespaces)
  - [List namespaces](#list-namespaces)
- [`Authentication`](#authentication)
  - [Exchange token](#exchange-token)
  - [Get current user](#get-current-user)
- [`Sdks`](#sdks)
  - [List all SDKs](#list-all-sdks)
  - [Create an SDK](#create-an-sdk)
  - [Get an SDK](#get-an-sdk)
  - [Update an SDK](#update-an-sdk)
  - [Delete an SDK](#delete-an-sdk)
  - [Build an SDK](#build-an-sdk)
  - [`Sdks Versions`](#sdks-versions)
    - [Create an SDK version](#create-an-sdk-version)
    - [Delete an SDK version](#delete-an-sdk-version)
  - [`Sdks Repositories`](#sdks-repositories)
    - [Link a repository](#link-a-repository)
    - [Unlink a repository](#unlink-a-repository)
    - [Update publishing settings](#update-publishing-settings)
- [`Mcp`](#mcp)
  - [`Mcp Servers`](#mcp-servers)
    - [List all MCP servers](#list-all-mcp-servers)
    - [Create an MCP server](#create-an-mcp-server)

## Setup

```php
<?php

use ScalarSdk\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);
```

## `Registry`

Registry

### List all API Documents

List all API documents across every namespace the caller can access.

```php
$response = $client->registry->listAllAPIDocuments();

var_dump($response);
```

### List API Documents in a namespace

List API documents in a namespace.

```php
$response = $client->registry->listAPIDocuments('acme');

var_dump($response);
```

### Create API Document

Create an API document.

| Direction | Type |
| --- | --- |
| Request | [`RegistryCreateAPIDocumentParams`](././src/Registry/RegistryCreateAPIDocumentParams.php) |

```php
$response = $client->registry->createAPIDocument(
    'acme',
    document: '{"openapi":"3.1.0","info":{"title":"Acme API","version":"1.2.0"},"paths":{}}',
    slug: 'acme-api',
    title: 'Acme API',
    version: '1.2.0',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
    ruleset: 'extends: ["spectral:oas"]',
);

var_dump($response);
```

### Update API Document metadata

Update metadata for an API document.

| Direction | Type |
| --- | --- |
| Request | [`RegistryUpdateAPIDocumentParams`](././src/Registry/RegistryUpdateAPIDocumentParams.php) |

```php
$response = $client->registry->updateAPIDocument(
    'acme-api',
    namespace: 'acme',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
    ruleset: 'extends: ["spectral:oas"]',
    title: 'Acme API',
);

var_dump($response);
```

### Delete API Document

Delete an API document and all versions.

| Direction | Type |
| --- | --- |
| Request | [`RegistryDeleteAPIDocumentParams`](././src/Registry/RegistryDeleteAPIDocumentParams.php) |

```php
$response = $client->registry->deleteAPIDocument('acme-api', namespace: 'acme');

var_dump($response);
```

### Get API Document

Get a specific API document version.

| Direction | Type |
| --- | --- |
| Request | [`RegistryRetrieveAPIDocumentVersionParams`](././src/Registry/RegistryRetrieveAPIDocumentVersionParams.php) |

```php
$response = $client->registry->retrieveAPIDocumentVersion(
    '1.2.0',
    namespace: 'acme',
    slug: 'acme-api',
);

var_dump($response);
```

### Update API Document version

Update the registry file content for an API document version.

| Direction | Type |
| --- | --- |
| Request | [`RegistryUpdateAPIDocumentVersionParams`](././src/Registry/RegistryUpdateAPIDocumentVersionParams.php) |

```php
$response = $client->registry->updateAPIDocumentVersion(
    '1.2.0',
    namespace: 'acme',
    slug: 'acme-api',
    document: '{"openapi":"3.1.0","info":{"title":"Acme API","version":"1.2.0"},"paths":{}}',
);

var_dump($response);
```

### Delete API Document version

Delete a specific API document version.

| Direction | Type |
| --- | --- |
| Request | [`RegistryDeleteAPIDocumentVersionParams`](././src/Registry/RegistryDeleteAPIDocumentVersionParams.php) |

```php
$response = $client->registry->deleteAPIDocumentVersion(
    '1.2.0',
    namespace: 'acme',
    slug: 'acme-api',
);

var_dump($response);
```

### Get API Document version metadata

Get metadata (uid, content shas, version sha, tags) for a specific API document version.

| Direction | Type |
| --- | --- |
| Request | [`RegistryListAPIDocumentVersionMetadataParams`](././src/Registry/RegistryListAPIDocumentVersionMetadataParams.php) |

```php
$response = $client->registry->listAPIDocumentVersionMetadata(
    '1.2.0',
    namespace: 'acme',
    slug: 'acme-api',
);

var_dump($response);
```

### Create API Document version

Create a new API document version.

| Direction | Type |
| --- | --- |
| Request | [`RegistryCreateAPIDocumentVersionParams`](././src/Registry/RegistryCreateAPIDocumentVersionParams.php) |

```php
$response = $client->registry->createAPIDocumentVersion(
    'acme-api',
    namespace: 'acme',
    document: '{"openapi":"3.1.0","info":{"title":"Acme API","version":"1.2.0"},"paths":{}}',
    version: '1.2.0',
    force: false,
    isCurrent: true,
);

var_dump($response);
```

### Add access group

Add an access group to an API document.

| Direction | Type |
| --- | --- |
| Request | [`RegistryCreateAPIDocumentAccessGroupParams`](././src/Registry/RegistryCreateAPIDocumentAccessGroupParams.php) |

```php
$response = $client->registry->createAPIDocumentAccessGroup(
    'acme-api',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

### Remove access group

Remove an access group from an API document.

| Direction | Type |
| --- | --- |
| Request | [`RegistryDeleteAPIDocumentAccessGroupParams`](././src/Registry/RegistryDeleteAPIDocumentAccessGroupParams.php) |

```php
$response = $client->registry->deleteAPIDocumentAccessGroup(
    'acme-api',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

## `Schemas`

Schemas

### List all shared components

List schemas in a namespace.

```php
$response = $client->schemas->list('acme');

var_dump($response);
```

### Create a shared component

Create a schema in a namespace.

| Direction | Type |
| --- | --- |
| Request | [`SchemaCreateParams`](././src/Schemas/SchemaCreateParams.php) |

```php
$response = $client->schemas->create(
    'acme',
    document: '{"type":"object","properties":{"name":{"type":"string","examples":["Acme"]}}}',
    slug: 'customer',
    title: 'Customer',
    version: '1.2.0',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
);

var_dump($response);
```

### Update shared component metadata

Update schema metadata.

| Direction | Type |
| --- | --- |
| Request | [`SchemaUpdateParams`](././src/Schemas/SchemaUpdateParams.php) |

```php
$response = $client->schemas->update(
    'customer',
    namespace: 'acme',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
    title: 'Customer',
);

var_dump($response);
```

### Delete a shared component

Delete a schema and all related versions.

| Direction | Type |
| --- | --- |
| Request | [`SchemaDeleteParams`](././src/Schemas/SchemaDeleteParams.php) |

```php
$response = $client->schemas->delete('customer', namespace: 'acme');

var_dump($response);
```

### `Schemas Version`

Schemas

#### Get a shared component document

Get a specific schema version document.

| Direction | Type |
| --- | --- |
| Request | [`VersionRetrieveParams`](././src/Schemas/Version/VersionRetrieveParams.php) |

```php
$response = $client->schemas->version->retrieve(
    '1.2.0',
    namespace: 'acme',
    slug: 'customer',
);

var_dump($response);
```

#### Delete a shared component version

Delete a schema version.

| Direction | Type |
| --- | --- |
| Request | [`VersionDeleteParams`](././src/Schemas/Version/VersionDeleteParams.php) |

```php
$response = $client->schemas->version->delete(
    '1.2.0',
    namespace: 'acme',
    slug: 'customer',
);

var_dump($response);
```

#### Create a shared component version

Create a schema version.

| Direction | Type |
| --- | --- |
| Request | [`VersionCreateParams`](././src/Schemas/Version/VersionCreateParams.php) |

```php
$response = $client->schemas->version->create(
    'customer',
    namespace: 'acme',
    document: '{"type":"object","properties":{"name":{"type":"string","examples":["Acme"]}}}',
    version: '1.2.0',
    force: false,
);

var_dump($response);
```

### `Schemas AccessGroup`

Schemas

#### Add shared component access group

Add an access group to a schema.

| Direction | Type |
| --- | --- |
| Request | [`AccessGroupCreateParams`](././src/Schemas/AccessGroup/AccessGroupCreateParams.php) |

```php
$response = $client->schemas->accessGroup->create(
    'customer',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

#### Remove shared component access group

Remove an access group from a schema.

| Direction | Type |
| --- | --- |
| Request | [`AccessGroupDeleteParams`](././src/Schemas/AccessGroup/AccessGroupDeleteParams.php) |

```php
$response = $client->schemas->accessGroup->delete(
    'customer',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

## `LoginPortals`

Login Portals

### Get a login portal

Get a login portal by slug.

```php
$response = $client->loginPortals->retrieve('acme-login');

var_dump($response);
```

### Update portal metadata

Update metadata for a login portal.

| Direction | Type |
| --- | --- |
| Request | [`LoginPortalUpdateParams`](././src/LoginPortals/LoginPortalUpdateParams.php) |

```php
$response = $client->loginPortals->update(
    'acme-login',
    title: 'Acme Private Documentation',
);

var_dump($response);
```

### Delete a login portal

Delete a login portal.

```php
$response = $client->loginPortals->delete('acme-login');

var_dump($response);
```

### Create a portal

Create a login portal for the current team.

| Direction | Type |
| --- | --- |
| Request | [`LoginPortalCreateParams`](././src/LoginPortals/LoginPortalCreateParams.php) |

```php
$response = $client->loginPortals->create(
    email: [
        'logo' => '',
        'logoSize' => '100',
        'buttonText' => 'Login',
        'message' => 'Click to access private documentation hosted by scalar.com',
        'title' => 'Private Docs',
        'mainColor' => '#2a2f45',
        'mainBackground' => '#f6f6f6',
        'cardColor' => '#2a2f45',
        'cardBackground' => '#fff',
        'buttonColor' => '#fff',
        'buttonBackground' => '#0f0f0f',
    ],
    page: [
        'title' => 'Scalar Private Docs',
        'description' => 'Login to access your documentation',
        'head' => '',
        'script' => '',
        'theme' => '',
        'companyName' => '',
        'logo' => '',
        'logoUrl' => '',
        'favicon' => '',
        'termsLink' => '',
        'privacyLink' => '',
        'formTitle' => 'Scalar Private Docs',
        'formDescription' => 'Login to access your documentation',
        'formImage' => '',
    ],
    slug: 'acme-login',
    title: 'Acme Private Documentation',
);

var_dump($response);
```

### List all portals

List all login portals for the current team.

```php
$response = $client->loginPortals->list();

var_dump($response);
```

## `AccessGroups`

Access Groups

### Create an access group

Create a group for the current team. Requires docs edit permission and the access groups billing feature. Domains are exact email domains, without wildcards or implicit subdomain matching.

| Direction | Type |
| --- | --- |
| Request | [`AccessGroupCreateParams`](././src/AccessGroups/AccessGroupCreateParams.php) |

```php
$response = $client->accessGroups->create(
    allowedDomains: 'example.com',
    name: 'Engineering',
    slug: 'acme-api',
);

var_dump($response);
```

### Get an access group

Get a group and its email and domain allowlists by slug.

```php
$response = $client->accessGroups->retrieve('acme-api');

var_dump($response);
```

### Update an access group

Update group metadata. Requires docs edit permission. After changing the slug, use the new slug in subsequent requests.

| Direction | Type |
| --- | --- |
| Request | [`AccessGroupUpdateParams`](././src/AccessGroups/AccessGroupUpdateParams.php) |

```php
$response = $client->accessGroups->update(
    'acme-api',
    name: 'Engineering',
    slug: 'acme-api',
);

var_dump($response);
```

### Delete an access group

Delete a group and remove its project assignments. Requires docs edit permission.

```php
$response = $client->accessGroups->delete('acme-api');

var_dump($response);
```

### `AccessGroups Domains`

Access Groups

#### Add an allowed email domain

Allow an exact email domain in a group. Requires docs edit permission. A group supports up to 1000 domains.

| Direction | Type |
| --- | --- |
| Request | [`DomainCreateParams`](././src/AccessGroups/Domains/DomainCreateParams.php) |

```php
$response = $client->accessGroups->domains->create(
    'acme-api',
    domain: 'example.com',
);

var_dump($response);
```

#### Remove an allowed email domain

Remove an exact email domain from a group. Requires docs edit permission. Other allowed domains and emails are preserved.

| Direction | Type |
| --- | --- |
| Request | [`DomainDeleteParams`](././src/AccessGroups/Domains/DomainDeleteParams.php) |

```php
$response = $client->accessGroups->domains->delete(
    'acme-api',
    domain: 'example.com',
);

var_dump($response);
```

## `Rules`

Rules

### List all rules

List all rulesets in a namespace.

```php
$response = $client->rules->listRulesets('acme');

var_dump($response);
```

### Create a rule

Create a rule in a namespace.

| Direction | Type |
| --- | --- |
| Request | [`RuleCreateRulesetParams`](././src/Rules/RuleCreateRulesetParams.php) |

```php
$response = $client->rules->createRuleset(
    'acme',
    document: 'extends: ["spectral:oas"]
rules:
  info-contact: warn
',
    slug: 'acme-rules',
    title: 'Acme API Rules',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
);

var_dump($response);
```

### Update rule metadata

Update rule metadata by slug.

| Direction | Type |
| --- | --- |
| Request | [`RuleUpdateRulesetParams`](././src/Rules/RuleUpdateRulesetParams.php) |

```php
$response = $client->rules->updateRuleset(
    'acme-rules',
    pathnamespace: 'acme',
    description: 'API for managing Acme products and orders.',
    isPrivate: false,
    bodynamespace: 'acme',
    slug: 'acme-rules',
    title: 'Acme API Rules',
);

var_dump($response);
```

### Delete a rule

Delete a rule by slug.

| Direction | Type |
| --- | --- |
| Request | [`RuleDeleteRulesetParams`](././src/Rules/RuleDeleteRulesetParams.php) |

```php
$response = $client->rules->deleteRuleset('acme-rules', namespace: 'acme');

var_dump($response);
```

### Get a rule

Get a rule document by slug.

| Direction | Type |
| --- | --- |
| Request | [`RuleRetrieveRulesetDocumentParams`](././src/Rules/RuleRetrieveRulesetDocumentParams.php) |

```php
$response = $client->rules->retrieveRulesetDocument(
    'acme-rules',
    namespace: 'acme',
);

var_dump($response);
```

### Add rule access group

Grant an access group to a rule.

| Direction | Type |
| --- | --- |
| Request | [`RuleCreateRulesetAccessGroupParams`](././src/Rules/RuleCreateRulesetAccessGroupParams.php) |

```php
$response = $client->rules->createRulesetAccessGroup(
    'acme-rules',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

### Remove rule access group

Remove an access group from a rule.

| Direction | Type |
| --- | --- |
| Request | [`RuleDeleteRulesetAccessGroupParams`](././src/Rules/RuleDeleteRulesetAccessGroupParams.php) |

```php
$response = $client->rules->deleteRulesetAccessGroup(
    'acme-rules',
    namespace: 'acme',
    accessGroupSlug: 'acme-api',
);

var_dump($response);
```

## `Themes`

Themes

### List all themes

List all team themes.

```php
$response = $client->themes->list();

var_dump($response);
```

### Create a theme

Create a team theme.

| Direction | Type |
| --- | --- |
| Request | [`ThemeCreateParams`](././src/Themes/ThemeCreateParams.php) |

```php
$response = $client->themes->create(
    document: ':root { --scalar-color-1: #1f2937; }',
    name: 'Acme Theme',
    slug: 'acme-theme',
    description: 'API for managing Acme products and orders.',
);

var_dump($response);
```

### Update theme metadata

Update theme metadata.

| Direction | Type |
| --- | --- |
| Request | [`ThemeUpdateParams`](././src/Themes/ThemeUpdateParams.php) |

```php
$response = $client->themes->update(
    'acme-theme',
    description: 'API for managing Acme products and orders.',
    name: 'Acme Theme',
);

var_dump($response);
```

### Update theme document

Replace the theme document.

| Direction | Type |
| --- | --- |
| Request | [`ThemeReplaceDocumentParams`](././src/Themes/ThemeReplaceDocumentParams.php) |

```php
$response = $client->themes->replaceDocument(
    'acme-theme',
    document: ':root { --scalar-color-1: #1f2937; }',
);

var_dump($response);
```

### Delete a theme

Delete a theme by slug.

```php
$response = $client->themes->delete('acme-theme');

var_dump($response);
```

### Get a theme

Get the theme document by slug.

```php
$response = $client->themes->retrieve('acme-theme');

var_dump($response);
```

## `Teams`

Teams

### List teams

List all available teams

```php
$response = $client->teams->list();

var_dump($response);
```

### `Teams Members`

Teams

#### List team members

List the members of the current team, along with the invites still outstanding.

```php
$response = $client->teams->members->list();

var_dump($response);
```

#### Change a member role

Change what a member of the current team is allowed to do.

| Direction | Type |
| --- | --- |
| Request | [`MemberUpdateParams`](././src/Teams/Members/MemberUpdateParams.php) |

```php
$response = $client->teams->members->update(
    'UakgbKJ5m9gl0JDMbcJqL',
    role: 'owner',
);

var_dump($response);
```

#### Remove a member

Remove someone from the current team.

```php
$response = $client->teams->members->delete('UakgbKJ5m9gl0JDMbcJqL');

var_dump($response);
```

### `Teams Invites`

Teams

#### Invite a member

Invite someone to the current team by email.

| Direction | Type |
| --- | --- |
| Request | [`InviteMemberParams`](././src/Teams/Invites/InviteMemberParams.php) |

```php
$response = $client->teams->invites->member(
    email: 'alex@example.com',
    role: 'owner',
);

var_dump($response);
```

#### Resend an invite

Send the invite email again.

```php
$response = $client->teams->invites->resend('UakgbKJ5m9gl0JDMbcJqL');

var_dump($response);
```

#### Cancel an invite

Withdraw an invite that has not been accepted.

```php
$response = $client->teams->invites->cancel('UakgbKJ5m9gl0JDMbcJqL');

var_dump($response);
```

## `ScalarDocs`

Scalar Docs

### List all projects

List all guide projects.

```php
$response = $client->scalarDocs->listGuides();

var_dump($response);
```

### Create a project

Create a guide project.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocCreateGuideParams`](././src/ScalarDocs/ScalarDocCreateGuideParams.php) |

```php
$response = $client->scalarDocs->createGuide(
    allowedDomains: [],
    allowedUsers: [],
    isPrivate: false,
    name: 'Acme Documentation',
    slug: 'acme-api',
);

var_dump($response);
```

### Publish a project

Start a new publish process.

```php
$response = $client->scalarDocs->publishGuide('acme-docs');

var_dump($response);
```

### List all docs projects

List the docs projects on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocListProjectsParams`](././src/ScalarDocs/ScalarDocListProjectsParams.php) |

```php
$response = $client->scalarDocs->listProjects();

var_dump($response);
```

### Create a docs project

Create a docs project. Omit `provider` to have Scalar host the repository.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocCreateProjectParams`](././src/ScalarDocs/ScalarDocCreateProjectParams.php) |

```php
$response = $client->scalarDocs->createProject(
    name: 'Acme Documentation',
    provider: 'forgejo',
    bitbucketRepository: [
        'workspaceUuid' => '{12345678-1234-4234-8234-123456789abc}',
        'repoUuid' => '{abcdef01-1234-4234-8234-123456789abc}',
    ],
    blank: true,
    githubRepository: ['installationId' => 84, 'repoId' => 123456789],
    gitlabRepository: ['id' => 278964],
    isPrivate: false,
    slug: 'acme-api',
);

var_dump($response);
```

### Get a docs project

Get a single docs project by its slug.

```php
$response = $client->scalarDocs->retrieveProject('acme-docs');

var_dump($response);
```

### Update a docs project

Update project settings. Set `isPrivate` with `accessGroups` to put the site behind a login.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocUpdateProjectParams`](././src/ScalarDocs/ScalarDocUpdateProjectParams.php) |

```php
$response = $client->scalarDocs->updateProject(
    'acme-docs',
    accessGroups: ['xxxxx'],
    activeThemeID: 'UakgbKJ5m9gl0JDMbcJqL',
    agentEnabled: true,
    analyticsEnabled: true,
    isPrivate: false,
    loginPortalUID: 'xxxxx',
    name: 'Acme Documentation',
    promotion: 'manual',
);

var_dump($response);
```

### Delete a docs project

Delete a docs project, its deploys, its publish records and its cached builds.

```php
$response = $client->scalarDocs->deleteProject('acme-docs');

var_dump($response);
```

### Publish a docs project

Start a build and deploy of the tracked branch, of `commitSha`, or of the archive uploaded as `uploadUid`. The returned `publishUid` identifies the publish record.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocPublishProjectParams`](././src/ScalarDocs/ScalarDocPublishProjectParams.php) |

```php
$response = $client->scalarDocs->publishProject(
    'acme-docs',
    commitSha: '',
    configPath: 'scalar.config.json',
    preview: false,
    uploadUID: 'x',
);

var_dump($response);
```

### Read the site config

Read `scalar.config.json` straight from the project repository, without cloning it. `baseToken` is the compare-and-swap handle for a later write.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocListProjectConfigParams`](././src/ScalarDocs/ScalarDocListProjectConfigParams.php) |

```php
$response = $client->scalarDocs->listProjectConfig('acme-docs');

var_dump($response);
```

### Write the site config

Commit `scalar.config.json` straight to the project repository. Pass the `baseToken` from the read this edit was based on; a conflict means the file moved underneath it.

| Direction | Type |
| --- | --- |
| Request | [`ScalarDocUpdateProjectConfigParams`](././src/ScalarDocs/ScalarDocUpdateProjectConfigParams.php) |

```php
$response = $client->scalarDocs->updateProjectConfig(
    'acme-docs',
    content: '{"name":"Acme Documentation"}',
    baseToken: 'example-edit-token',
    message: 'Update documentation configuration',
    path: 'scalar.config.json',
    ref: 'main',
);

var_dump($response);
```

### Get the site domains

The domains the project serves on — the Scalar-hosted one and the custom one, when set.

```php
$response = $client->scalarDocs->listProjectDomain('acme-docs');

var_dump($response);
```

### Check domain DNS

Whether the project custom domain points at Scalar yet. `expected` is the CNAME record to create; `found` is what resolves today. A project with no custom domain reports `verified` with no expected record, because Scalar serves its own subdomain directly.

```php
$response = $client->scalarDocs->listProjectDomainStatus('acme-docs');

var_dump($response);
```

## `Namespaces`

Namespaces

### List namespaces

Get all namespaces for the current team

```php
$response = $client->namespaces->list();

var_dump($response);
```

## `Authentication`

Authentication

### Exchange token

Exchange an API key for an access token.

| Direction | Type |
| --- | --- |
| Request | [`AuthenticationExchangePersonalTokenParams`](././src/Authentication/AuthenticationExchangePersonalTokenParams.php) |

```php
$response = $client->authentication->exchangePersonalToken(
    personalToken: 'scalar_example_personal_token',
);

var_dump($response);
```

### Get current user

Get the authenticated user, including their available teams and theme, and the team and role this token acts with.

```php
$response = $client->authentication->listCurrentUser();

var_dump($response);
```

## `Sdks`

SDKs

### List all SDKs

List the SDKs on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one. `namespace` and `slug` narrow the list to the SDKs that have them. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.

| Direction | Type |
| --- | --- |
| Request | [`SdkListParams`](././src/Sdks/SdkListParams.php) |

```php
$response = $client->sdks->list();

var_dump($response);
```

### Create an SDK

Create an SDK from an existing API document on the team. Its current version must have content. Send languages or a config declaring targets; omit languages to derive them from config. SDK and target counts must fit the team plan. Config is a JSON string.

| Direction | Type |
| --- | --- |
| Request | [`SdkCreateParams`](././src/Sdks/SdkCreateParams.php) |

```php
$response = $client->sdks->create(
    apiUID: 'UakgbKJ5m9gl0JDMbcJqL',
    className: 'Acme',
    config: '{"targets":{"typescript":{"packageName":"@acme/sdk"}}}',
    languages: ['typescript'],
    slug: 'acme-api',
    title: 'Acme SDK',
);

var_dump($response);
```

### Get an SDK

Get a single SDK by its uid. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.

```php
$response = $client->sdks->retrieve('UakgbKJ5m9gl0JDMbcJqL');

var_dump($response);
```

### Update an SDK

Update SDK metadata, its linked API, or its JSON-string config. Targets using native GitHub delivery need separate repositories; delivery writes each package at the repository root. Sharing a repository across language targets in this SDK and using reserved promote branches are rejected before config saves. A `config` replaces the whole saved one, so send it complete: a language sent without its `destinations`, `promotion` and `publish` is unlinked from its repository, takes the team's policy for production and is no longer published.

| Direction | Type |
| --- | --- |
| Request | [`SdkUpdateParams`](././src/Sdks/SdkUpdateParams.php) |

```php
$response = $client->sdks->update(
    'UakgbKJ5m9gl0JDMbcJqL',
    apiUID: 'UakgbKJ5m9gl0JDMbcJqL',
    apiVersion: [],
    config: '{"targets":{"typescript":{"packageName":"@acme/sdk"}}}',
    isPrivate: false,
    slug: 'acme-api',
    title: 'Acme SDK',
);

var_dump($response);
```

### Delete an SDK

Delete an SDK and every version it holds.

```php
$response = $client->sdks->delete('UakgbKJ5m9gl0JDMbcJqL');

var_dump($response);
```

### Build an SDK

Start a build with the SDK's saved config, or with the `config` sent. Every input is optional: `version` is the version of the linked API description to build (default: its latest version), `customCodeRef` the branch, tag or commit each language merges as custom code (default: each language's `scalar-next` branch), `languages` the languages to build (default: every language the config declares), and `config` a JSON-string config to build once in place of the saved one, without saving it. Git destinations in a sent `config` are ignored: each language keeps the one in the saved config, if any. A language the SDK does not have yet is not built from a sent `config`: add it to the saved config with `updateSdk` first. A successful build of a sent `config` ships like any other: for each language the saved config declares it becomes the version's active build, and unless that language's policy is `manual` (its saved `promotion`, else the team's policy for production) it can also become the current build and sync to the linked repository. An SDK whose config comes from a linked git repository refuses `config` with a 403. The response names the version built and `buildUid`, the build's uid in the SDK's history. A 503 means the custom code could not be read from GitHub and nothing was built; try again.

| Direction | Type |
| --- | --- |
| Request | [`SdkBuildParams`](././src/Sdks/SdkBuildParams.php) |

```php
$response = $client->sdks->build(
    'UakgbKJ5m9gl0JDMbcJqL',
    config: '{"targets":{"typescript":{"packageName":"@acme/sdk"}}}',
    customCodeRef: 'scalar-next',
    languages: ['typescript'],
    version: '1.2.0',
);

var_dump($response);
```

### `Sdks Versions`

SDKs

#### Create an SDK version

Create a version label from a version of the SDK's API document and start its build. The label is the document version, and it becomes `latestVersion` when it is the highest.

| Direction | Type |
| --- | --- |
| Request | [`VersionCreateParams`](././src/Sdks/Versions/VersionCreateParams.php) |

```php
$response = $client->sdks->versions->create(
    'UakgbKJ5m9gl0JDMbcJqL',
    version: '1.2.0',
    apiVersion: [],
);

var_dump($response);
```

#### Delete an SDK version

Permanently delete one version label of an SDK and its builds. A label that is the current build of any language promoting manually is refused with 409 and nothing is deleted; promote or roll back to another build for that language first. Each other language whose current build was of that label moves to the active build of the highest remaining label that has one for the language, and has no current build when none has; `currentVersion` shows the result. Each language that moved to another build syncs it to its linked repository unless the repository already holds it. When it was `latestVersion`, that tag moves to the highest remaining label holding an active build. An SDK's last version cannot be deleted.

| Direction | Type |
| --- | --- |
| Request | [`VersionDeleteParams`](././src/Sdks/Versions/VersionDeleteParams.php) |

```php
$response = $client->sdks->versions->delete(
    '1.2.0',
    uid: 'UakgbKJ5m9gl0JDMbcJqL',
);

var_dump($response);
```

### `Sdks Repositories`

SDKs

#### Link a repository

Link an existing language target to a GitHub repository accessible through the Scalar GitHub App. Requires team edit permission and a paid SDK automation plan. Native delivery writes at the repository root; use a separate repository for each target. Directory fields are unsupported. Linking can immediately sync the current build under an automatic policy; pass promotion: manual to hold it back. If GitHub access is missing, connect GitHub and grant the App access in Scalar Dashboard before retrying.

| Direction | Type |
| --- | --- |
| Request | [`RepositoryLinkParams`](././src/Sdks/Repositories/RepositoryLinkParams.php) |

```php
$response = $client->sdks->repositories->link(
    'UakgbKJ5m9gl0JDMbcJqL',
    language: 'typescript',
    repositoryID: 123456789,
    baseBranch: 'main',
    prereleaseType: 'beta',
    promotion: 'automatic',
);

var_dump($response);
```

#### Unlink a repository

Unlink one language target from its repository.

| Direction | Type |
| --- | --- |
| Request | [`RepositoryUnlinkParams`](././src/Sdks/Repositories/RepositoryUnlinkParams.php) |

```php
$response = $client->sdks->repositories->unlink(
    'typescript',
    uid: 'UakgbKJ5m9gl0JDMbcJqL',
);

var_dump($response);
```

#### Update publishing settings

Toggle publish-on-merge and the release settings for a linked target.

| Direction | Type |
| --- | --- |
| Request | [`RepositoryUpdatePublishingParams`](././src/Sdks/Repositories/RepositoryUpdatePublishingParams.php) |

```php
$response = $client->sdks->repositories->updatePublishing(
    'typescript',
    uid: 'UakgbKJ5m9gl0JDMbcJqL',
    publishOnMerge: true,
    access: 'public',
    artifactID: 'scalar-galaxy',
    authMethod: 'oidc',
    cask: true,
    registry: 'npm',
    replaceFormula: false,
    tag: 'latest',
    tapRepo: 'scalar/homebrew-tap',
);

var_dump($response);
```

## `Mcp`

### `Mcp Servers`

MCP

#### List all MCP servers

List every MCP server on the team, each with its environments and the version tag a request that names no version gets there.

```php
$response = $client->mcp->servers->list();

var_dump($response);
```

#### Create an MCP server

Create an MCP server linking the API documents of the named versions and the named docs projects. The server builds from each linked document’s versions, not only the version named.

| Direction | Type |
| --- | --- |
| Request | [`ServerCreateParams`](././src/Mcp/Servers/ServerCreateParams.php) |

```php
$response = $client->mcp->servers->create(
    name: 'Acme MCP',
    projectUIDs: [''],
    slug: 'acme-api',
    versionUIDs: [''],
);

var_dump($response);
```
