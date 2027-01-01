# CredentialFoundation Privacy and Data Processing

This document describes the data-processing boundary of CredentialFoundation itself. CredentialFoundation is an implementation-neutral contract plugin. It defines interfaces, DTOs and a stateless HMAC request signer but does not provide a credential store, HTTP endpoint, persistence backend, logging backend, message transport, or administration interface.

This document is technical documentation and is not a legal privacy notice.

## Scope

CredentialFoundation provides shared contracts for:

- credential identity checks
- bearer and HMAC authentication
- service-grant authorization
- discoverable credential service definitions
- normalized authentication and identity results

The plugin does not decide how long data is stored, where credentials are stored, which users may create credentials, which transport is used, or whether a concrete deployment sends data to another system.

## Data that can pass through the contracts

Although the foundation does not persist data, its public DTOs and interfaces can carry security-sensitive and potentially personal data.

### Credential identity data

Successful result DTOs can contain:

- a credential identifier
- a user identifier (legacy credentials) or a separate verified service-subject identifier
- a service identifier
- an expiration timestamp

A user identifier is personal data when it can be related to an identifiable person or account.

### Failure information

Failure results can contain stable codes such as `expired`, `revoked`, `invalid_signature`, or `service_not_granted`. These codes describe credential state and should be exposed publicly only when the consuming API intentionally wants to reveal that level of detail.

### HMAC request material

`HmacAuthenticationRequest` can hold:

- the full credential token
- HTTP method
- path
- raw query string
- timestamp
- nonce
- signature
- raw request body

The request body and query string can contain arbitrary application data, including personal or confidential information. The credential token and signature are authentication secrets or authentication material and require stronger protection than ordinary request metadata.

## Persistence

CredentialFoundation itself does not persist any of the data described above.

It contains no:

- database repository
- migration provider
- file storage
- settings storage
- state storage
- cache storage
- session storage

Persistence behavior is entirely determined by the active credential implementation and the consuming application.

## Logging

CredentialFoundation contains no logger usage and does not log tokens, signatures, request bodies, identities, service ids, or result objects.

Consumers should take care when using the `toArray()` methods on `CredentialIdentityResult` and `CredentialAuthenticationResult`. Those arrays may contain credential ids and user ids and can become personal or security-relevant log data if written to logs.

`HmacAuthenticationRequest` intentionally has no `toArray()` method. This reduces the risk of accidentally serializing the full token, signature, nonce, and raw body as one generic structure.

## Network communication

CredentialFoundation performs no network requests and does not contact external providers.

Any network handling occurs in the consumer endpoint, access-control implementation, credential implementation, or surrounding host runtime.

## Authentication secrets

The foundation does not generate, hash, encrypt, decrypt, rotate, or store credential secrets. It only defines method parameters through which a token or HMAC request can be presented to an implementation.

A concrete implementation must define how secrets are generated, protected at rest, compared, rotated, and destroyed.

## Request identity state

`ICredentialAccess` defines the pre-existing request-oriented identity boundary. `ICredentialOperationAccess` is an optional extension providing exact-operation grant checks for service subjects. An implementation may hold the currently authenticated credential identity between `identifyBearer()` or `identifyHmac()` and a subsequent `authorizeService()` call.

CredentialFoundation does not provide that stateful implementation. The lifecycle and isolation of this current-request state are the responsibility of the active implementation.

## Service metadata

`CredentialServiceDefinition` carries:

- technical service id
- label
- description
- declared operation identifiers (exact method names, not stored permissions)

These values are normally technical metadata and are not inherently personal data. A provider should still avoid embedding secrets or user-specific data into service labels or descriptions.

## Data minimization guidance for consumers

Consumers should normally:

- avoid logging full credential tokens
- avoid logging HMAC signatures and nonces unless a concrete diagnostic purpose requires it
- avoid logging raw request bodies by default
- expose only the result fields needed by the caller
- map detailed failure codes to generic public responses where appropriate
- keep stable service ids technical rather than user-specific
- apply domain authorization after credential authentication where required

## Retention and deletion

CredentialFoundation defines no retention policy because it stores no runtime data.

Retention and deletion must be documented by the concrete implementation for any persisted credential records, replay state, logs, audit records, messages, or other operational data.

## External providers and international transfers

CredentialFoundation has no external provider integration and therefore introduces no external transfer on its own.

A concrete deployment may add external systems around credential-protected APIs, but those data flows are outside this plugin and must be documented where they are implemented.

## Security boundary

CredentialFoundation separates three concerns:

1. Establish whether a credential identity is valid.
2. Check whether that credential is granted a stable logical service.
3. Leave application-specific authorization to the consuming application.

The foundation should therefore not be treated as a complete authorization policy for the application domain.

## Operator checklist

When selecting a concrete credential implementation, document at least:

- credential storage location
- secret protection method
- key rotation behavior
- revocation behavior
- HMAC replay protection and state retention
- logging behavior
- management and administration permissions
- credential deletion behavior
- notification behavior, if any
- service-grant administration
- backup and restore handling for secret-related data

Those items are not implemented by CredentialFoundation itself.


## Managed encryption contracts

CredentialFoundation now also declares neutral contracts and DTOs for discovering
configured encryption profile IDs and retrieving a managed encryption key. It does
not implement a key store, persist profiles, resolve key sources, log secret
material or expose a browser administration interface. Actual retention and
secret processing belong to the KeyHarbor implementation or another selected
`IEncryptionProfileService` implementation, and to the consuming plugins.

## Service-subject extension

`CredentialSubject` includes a principal type and stable identifier. For a service subject this identifies a technical system and may reveal internal infrastructure naming; it is not inherently anonymous or harmless. It never stores passwords or secrets. The foundation still persists nothing and uses no subprocess or external provider. A service subject must not be mapped to an issuer's `userId` or included in a human session. Service operation grants are technical security metadata and should not be included in logs, public error messages or analytics unless needed for a documented purpose. The host owns retention, deletion and access controls.

## Stateless HMAC signing

`Security/HmacRequestSigner.php` computes canonical request strings, HMAC-SHA-256 signatures and constant-time signature verification using caller-supplied material. The secret, token and raw body remain in memory for the duration of the call. This helper creates no log, network request or storage; the caller and credential backend own their own transport, retention and access policies.

## Optional HTTP publication metadata (2026-11-07)

`CredentialHttpEndpointDefinition` introduces metadata for the public HTTP
method, route path, operation identifier or operation parameter and whether a
credential or a technical credential is required. This metadata has no token,
secret, principal identity, raw request body or query value. The existing
`CredentialServiceDefinition` can include this metadata in `toArray()` for
catalog UIs and integration diagnostics. CredentialFoundation remains a
stateless contract package and introduces no HTTP handler, network traffic,
additional persistence, log, new recipient or independent retention schedule.
Whether an implementation records requests or reveals personally identifiable
content is determined by its active transport and deployment, not this DTO.


## Identity semantics and HTTP request examples (2026-11-07)

The existing `getUserId()` fields in credential result DTOs refer to the
native host user primary key (`User::$id`). They do not assert that the active
host accesscontrol session uses the same identifier. For example, XRM uses the
current login (`User::$userid`) as its session authentication key; mapping
requires a native `IUsermanager::getUserById()` lookup in the host integration.
This contract plugin performs no lookup, persistence or logging itself.

`CredentialHttpEndpointDefinition` can also carry an optional example JSON
request body as public provider metadata. It is serialized for the existing
credential catalog and displayed by the owning KeyHarbor UI; examples must
contain neither real user data nor credentials. The foundation itself sends
no HTTP requests, retains no examples or secrets and creates no logs.

## Host-provided CORS for credential-protected HTTP services (2026-11-08)

`CredentialHttpEndpointDefinition` provides public method/path and operation
metadata. CredentialFoundation neither inspects browser Origin headers nor
emits CORS response headers, starts sessions, persists Origin lists or grants
access to credentials. The XRM host may read this metadata through the existing
KeyHarbor service catalog to negotiate CORS for an explicitly configured
Origin. No new token, user mapping, credential store or external recipient is
created by this contract. Operators must separately assess any approved web
client as a recipient of responses it is already authorized to read and verify
actual HTTP request logging/retention. See
`docs/http-service-publication-and-cors.md` for the ownership boundary.

## Outbound OAuth 2.0 contracts

The DTOs carry application secrets and access tokens in memory only. They
disallow serialization and redact debug metadata. Host authorization and
retention, external recipient selection and encrypted persistence belong to
the implementing plugins; this foundation persists nothing.

The OAuth2 provider definition selects one confidential client authentication
method and documents whether the provider omits unchanged scopes in its token
response. Neither behavior adds a recipient or persists secrets.

Whole-authorization revocation is a provider contract rather than a new
credential store or scope. Providers such as DeviantArt can revoke all
tokens belonging to the same application/user authorization.

Delegated resource grants carry the provider's verified resource identity,
token, optional expiry and revocation subject in memory. The DTO prevents
serialization and redacts debug information. It adds no storage or endpoints.
Providers may exchange a user grant for a resource token without retaining
the original user token. KeyHarbor owns persistent grant records and withdrawal.

## Provider-issued login configurations

OAuth2Application may contain a provider-issued non-secret configuration ID.
OAuth2ProviderDefinition declares its authorization parameter name and any
fixed provider options. The connection service sends the configuration
instead of an independently constructed scope query; providers must still
verify all required permissions. The configuration ID becomes part of the
grant binding, so changing it requires fresh authorization. Applications
without a configuration preserve their existing binding. These DTOs do not
persist grants or add another authorization route.
