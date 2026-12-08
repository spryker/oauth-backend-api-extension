<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin;

/**
 * Use this plugin to provide the identity providers that users can sign in with through the Backend API.
 * An identity provider adapter implements this interface together with {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface} and {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface}.
 */
interface UserIdentityProviderPluginInterface
{
    /**
     * Specification:
     * - Returns the identity providers that are enabled for the Backend API.
     * - Sets `name`, `linkText` and `redirectUris` on each identity provider. `redirectUris` are the approved redirect URIs.
     * - Returns an empty array when no identity provider is enabled.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
     */
    public function getIdentityProviders(): array;
}
