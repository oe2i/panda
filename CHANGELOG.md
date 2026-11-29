# Changelog

All notable changes to **Panda** (`oe2i/panda`) will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed
- Renamed `ao:*` Composer scripts and documentation references to `oe:*`.
- Pinned `actions/checkout` (`v7.0.1`) and `actions/setup-node` (`v7.1.0`) to commit SHAs in `.github/workflows/ci.yml`.

## [1.0.2] - 2026-11-29

### Added
- GitHub Actions release workflow (`.github/workflows/release.yml`) supporting automatic PR-merge releases via `[release:patch|minor|major]` markers, manual `workflow_dispatch` releases, and an optional `DEPLOY_WEBHOOK_URL` deploy trigger.

## [1.0.1] - 2026-11-29

### Added
- Initial `oe2i/panda` starter kit configuration and `README.md`.
- Automated semver release script (`scripts/release.php`) with `composer release`.
- Git commit template (`.gitmessage`) and commit convention guide (`docs/commits.md`).
- `composer push:spartan` workflow, CI documentation (`docs/ci.md`), and `ao:*` Composer convenience scripts.
- Automatic `.githooks/pre-commit` Pint formatting hook installed via Composer.

### Changed
- Pinned `laravel/ai` to `^1.4` and added `--memory-limit=2G` to `composer types:check`.
- Updated `.env.example` defaults and scoped GitHub Actions CI to releases and pull requests targeting `main`.
- Refined `composer.json` scripts (`view:clear`, `boost:update --no-interaction`, `@ao:coverage` in `ao:care`), pinned `phpstan/phpstan: ^2.2` and `pestphp/pest-plugin-phpstan: ^5.2`, and documented optional `main` + `spartan` Git initialization in `README.md`.

### Removed
- Abandoned `laravel/vet` package, `vet.json`, and `composer vet:trust` script.
