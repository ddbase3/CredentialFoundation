<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Dto;

/** Verified resource authorization without a standard OAuth2 refresh token. */
final class OAuth2DelegatedGrant {
	/**
	 * @param string $subject Stable verified resource identity.
	 * @param string $accessToken Private delegated resource token.
	 * @param int|null $expiresAt Earliest provider-confirmed expiry timestamp;
	 * null only when no fixed expiration is reported. Remote withdrawal may occur earlier.
	 * @param string $revocationSubject Provider-verified identity needed to revoke the grant.
	 * @throws \InvalidArgumentException For incomplete or malformed values.
	 */
	public function __construct(
		public readonly string $subject,
		#[\SensitiveParameter] private readonly string $accessToken,
		public readonly ?int $expiresAt,
		#[\SensitiveParameter] private readonly string $revocationSubject
	) {
		foreach ([$subject, $accessToken, $revocationSubject] as $value) {
			if ($value === '' || strlen($value) > 16384 || preg_match('/[\x00-\x20\x7f]/', $value)) {
				throw new \InvalidArgumentException('Invalid delegated grant.');
			}
		}
		if ($expiresAt !== null && $expiresAt <= 0) throw new \InvalidArgumentException('Invalid delegated grant expiry.');
	}

	public function token(): string { return $this->accessToken; }
	public function revocationSubject(): string { return $this->revocationSubject; }
	public function __debugInfo(): array { return []; }
	public function __serialize(): array { throw new \LogicException('OAuth2 grant is not serializable.'); }
	public function __unserialize(array $data): void { throw new \LogicException('OAuth2 grant is not serializable.'); }
}
