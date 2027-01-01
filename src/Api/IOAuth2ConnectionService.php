<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

use Base3\CredentialFoundation\Dto\OAuth2Application;
use Base3\CredentialFoundation\Dto\OAuth2AccessToken;

/**
 * Trusted server-side OAuth2 grants. Host callers must authorize the
 * resource and actor before every call. No method is an Internet-facing API.
 */
interface IOAuth2ConnectionService {
	/** @param OAuth2Application $app Authorized current configuration. @return bool Whether a usable local grant is recorded. @throws \RuntimeException On storage failure. */
	public function connected(OAuth2Application $app): bool;
	/**
	 * Start a single ten-minute attempt, replacing an earlier pending attempt for this resource.
	 * @param OAuth2Application $app Authorized configuration.
	 * @param string $actor Trusted initiating actor identity.
	 * @param string $callback Exact host-owned HTTPS callback.
	 * @return array{state:string,url:string} Browser handoff; no verifier or credentials.
	 * @throws \RuntimeException If setup or storage fails.
	 */
	public function begin(OAuth2Application $app, string $actor, string $callback): array;
	/**
	 * Consume the bound attempt at most once; null code cancels without changing the existing grant.
	 * @param OAuth2Application $app Current authorized configuration.
	 * @param string $actor Trusted current actor.
	 * @param string $callback Exact original callback.
	 * @param string $state Opaque returned state.
	 * @param string|null $code Single-use authorization code or cancellation.
	 * @param callable():void $authorizeAgain Host rechecks resource, actor and configuration before persistence.
	 * @return void
	 * @throws \RuntimeException On mismatch, denial, or unconfirmed exchange.
	 */
	public function complete(OAuth2Application $app, string $actor, string $callback, string $state, #[\SensitiveParameter] ?string $code, callable $authorizeAgain): void;
	/** @param OAuth2Application $app Authorized current configuration. @return OAuth2AccessToken In-process grant; refreshes if supported and necessary, otherwise expired grants require reauthorization. @throws \RuntimeException On absent, invalid or failed grant. */
	public function credentials(OAuth2Application $app): OAuth2AccessToken;
	/** @param OAuth2Application $app Authorized current configuration. @return void Remove local grant and pending attempt before attempting remote revocation. @throws \RuntimeException On storage failure or unconfirmed remote revocation (local grant stays removed). */
	public function disconnect(OAuth2Application $app): void;
}
