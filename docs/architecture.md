# Architecture

Sunday World Deploy Manager uses a modular, service-oriented architecture.

## Core principles

- Deployment logic remains separate from WordPress presentation code.
- Security verification occurs before any package processing.
- Every deployment must be logged.
- Existing plugin files must be backed up before replacement.
- Failed deployments must be eligible for automatic rollback.
- GitHub does not require repository credentials to be stored in WordPress.

## Planned request flow

1. GitHub Actions builds the plugin package.
2. GitHub Actions calculates a SHA-256 digest.
3. GitHub Actions signs the deployment request.
4. WordPress validates the timestamp and signature.
5. WordPress verifies repository and branch permissions.
6. WordPress receives the package.
7. The existing plugin is backed up.
8. The new package is validated and installed.
9. Health checks run.
10. Failed deployments trigger rollback.
