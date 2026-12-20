# Contributing to IrTime

Thank you for considering contributing to IrTime! Contributions of every kind are welcome: bug reports, feature ideas, documentation and code.

## How to Contribute

1. **Fork** the repository and create your branch from `main`:
   ```bash
   git checkout -b feat/my-feature
   ```
2. **Make your changes** with a clear, focused scope — one feature or fix per pull request.
3. **Test your changes** against PocketMine-MP 5 (API `5.0.0`) on PHP 8.1+.
4. **Commit** with a descriptive message following the existing style:
   ```
   feat(api): add getServerTicks() to IrTimeAPI
   fix(form): prevent double refresh on rapid clicks
   ```
5. **Open a Pull Request** and describe what changed and why.

## Code Guidelines

- Target **PocketMine-MP API 5** and **PHP 8.1+** with `declare(strict_types=1)`.
- Keep the codebase **comment-free and self-documenting**: expressive names over prose.
- No new external dependencies; the plugin stays zero-dependency.
- Calendar math must be verified against known reference dates (Nowruz, leap years) before a PR is merged.
- Every user-facing string must be in **English**.

## Reporting Bugs

Open an issue using the bug report template and include:

- PocketMine-MP server version and PHP version
- IrTime version
- Steps to reproduce, expected and actual behavior

## Feature Requests

Open an issue with the feature request template. Explain the use case, not just the solution.

## License

By contributing, you agree that your contributions are licensed under the [MIT License](LICENSE).

---

This document is also available in **Persian**: [CONTRIBUTING.fa.md](CONTRIBUTING.fa.md)
