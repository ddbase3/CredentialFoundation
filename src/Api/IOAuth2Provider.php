<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

/** Standard renewable OAuth2 provider with provider-specific account verification. */
interface IOAuth2Provider extends IOAuth2GrantProvider {
	/**
	 * Verify the token represents the intended account, not merely a valid grant.
	 * @param string $handle Configured intended remote account.
	 * @param string $token Private user access token.
	 * @return string Stable remote subject ID.
	 * @throws \RuntimeException If the identity cannot be verified.
	 */
	public function verifyIdentity(string $handle, #[\SensitiveParameter] string $token): string;
}
