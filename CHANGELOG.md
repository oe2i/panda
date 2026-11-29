# Changelog

All notable changes to **Panda** (`oe2i/panda`) will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Initial `oe2i/panda` starter kit configuration and `README.md`.
- Automated semver release script (`scripts/release.php`) with `composer release`.
- Git commit template (`.gitmessage`) and commit convention guide (`docs/commits.md`).
- `composer push:spartan` workflow, CI documentation (`docs/ci.md`), and `ao:*` Composer convenience scripts.
- Automatic `.githooks/pre-commit` Pint formatting hook installed via Composer.

### Changed
- Pinned `laravel/ai` to `^1.4` and added `--memory-limit=2G` to `composer types:check`.
- Updated `.env.example` defaults and scoped GitHub Actions CI to releases and pull requests targeting `main`.

### Deprecated

### Removed
- Abandoned `laravel/vet` package, `vet.json`, and `composer vet:trust` script.

### Fixed

### Security
