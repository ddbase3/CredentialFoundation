<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CredentialFoundation for BASE3 Framework.
 *
 * CredentialFoundation defines reusable credential and encryption contracts.
 * It supplies DTOs and stateless signing support for BASE3 integrations.
 * Credential storage and management belong to implementation plugins.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de
 * https://github.com/ddbase3/CredentialFoundation
 **********************************************************************/

namespace Base3\CredentialFoundation\Dto;

/** Code-owned endpoints and required scopes for confidential authorization-code clients. */
final class OAuth2ProviderDefinition {
	/**
	 * @param list<string> $scopes Required user scopes.
	 * @param bool $allowOmittedScope Allow a successful token response to omit scope
	 * only when the provider follows RFC 6749 section 5.1 (unchanged requested scope).
	 * Explicitly returned scopes must always include every required scope.
	 * @param string $clientAuthentication Standard confidential client authentication method at the token endpoint.
	 * @param bool $revokesEntireGrant Revoking the refresh token revokes the associated authorization and all its tokens.
	 * @param bool $usePkce Use S256 PKCE; false only for a documented confidential code protocol without PKCE.
	 */
	public function __construct(
		public readonly string $authorizationUrl, public readonly string $tokenUrl,
		public readonly array $scopes, public readonly ?string $revocationUrl = null,
		public readonly bool $allowOmittedScope = false,
		public readonly string $clientAuthentication = 'client_secret_basic',
		public readonly bool $revokesEntireGrant = false,
		public readonly bool $usePkce = true
	) {
		if ($revokesEntireGrant && $revocationUrl === null) throw new \InvalidArgumentException('Missing OAuth2 revocation endpoint.');
		if (!in_array($clientAuthentication, ['client_secret_basic', 'client_secret_post'], true)) {
			throw new \InvalidArgumentException('Invalid OAuth2 client authentication method.');
		}
		foreach (array_filter([$authorizationUrl,$tokenUrl,$revocationUrl], static fn($url) => $url !== null) as $url) {
			$p = parse_url($url);
			if (!$p || ($p['scheme'] ?? '') !== 'https' || empty($p['host']) ||
				isset($p['user']) || isset($p['pass']) || isset($p['query']) || isset($p['fragment'])) {
				throw new \InvalidArgumentException('Invalid OAuth2 endpoint.');
			}
		}
		if ($scopes === [] || count(array_unique($scopes)) !== count($scopes)) throw new \InvalidArgumentException('Invalid OAuth2 scopes.');
		foreach ($scopes as $scope) if (!is_string($scope) || !preg_match('/^[\x21\x23-\x5b\x5d-\x7e]+$/D',$scope)) throw new \InvalidArgumentException('Invalid OAuth2 scope.');
	}
}
