<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Dto;

/** Code-owned endpoints and required scopes for renewable confidential PKCE clients. */
final class OAuth2ProviderDefinition {
	/** @param list<string> $scopes Required user scopes. */
	public function __construct(
		public readonly string $authorizationUrl, public readonly string $tokenUrl,
		public readonly array $scopes, public readonly ?string $revocationUrl = null
	) {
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
