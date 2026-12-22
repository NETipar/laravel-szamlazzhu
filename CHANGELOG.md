# Changelog

All notable changes to `laravel-szamlazzhu` will be documented in this file.

## Unreleased

### Changed

- Require PHP 8.3 or newer, and Laravel 12 or 13.
- Update the development tools to Pest 4/5, Larastan 3 and PHPStan 2.

### Removed

- Drop support for PHP 8.1 and 8.2, and for Laravel 10. Composer blocks every Laravel 10 release because of security advisories.

### Fixed

- Correct the publish tag of the configuration file in the README: `szamlazzhu-config`.
- Run the tests when no code coverage driver is installed.
