<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

use Base3\CredentialFoundation\Dto\OAuth2Application;
use Base3\CredentialFoundation\Dto\OAuth2DelegatedGrant;

/**
 * Provider-specific remote exchange of a user authorization code for a
 * verified delegated resource token without a refresh-token grant.
 * State, actor authorization, locking and persistence remain the connection
 * service's responsibility. Implementations neither store tokens nor start
 * their own authorization flow.
 */
interface IOAuth2DelegatedGrantProvider extends IOAuth2GrantProvider {
	/**
	 * Exchange the consumed code, verify scopes and bind the actual remote
	 * resource to the intended account. No raw remote response may escape.
	 * @param OAuth2Application $app Trusted authorized application configuration.
	 * @param string $callback Exact redirect URI bound to the code.
	 * @param string $code Single-use authorization code.
	 * @param string|null $verifier PKCE verifier when the provider requires it.
	 * @return OAuth2DelegatedGrant A verified, usable resource grant.
	 * @throws \RuntimeException On denial, incomplete scopes or unconfirmed exchange.
	 */
	public function exchangeDelegatedGrant(OAuth2Application $app, string $callback,
		#[\SensitiveParameter] string $code, #[\SensitiveParameter] ?string $verifier): OAuth2DelegatedGrant;

	/**
	 * Revoke the remote authorization represented by the grant. May revoke
	 * other resource tokens of the same authorization; document this effect.
	 * Called only after local grant removal.
	 * @param OAuth2Application $app Bound confidential client configuration.
	 * @param OAuth2DelegatedGrant $grant Previously verified grant.
	 * @return void
	 * @throws \RuntimeException If remote revocation cannot be confirmed.
	 */
	public function revokeDelegatedGrant(OAuth2Application $app, OAuth2DelegatedGrant $grant): void;
}
