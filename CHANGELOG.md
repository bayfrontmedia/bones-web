# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `[Unreleased]` for upcoming features.
- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [5.2.0] - 2026.12.25

### Changed

- Updated to work with Bones `v5.5`

## [5.1.0] - 2026.12.22

### Added

- Tested up to PHP v8.5
- Added optional Bones `v5.4` values to the app config file
- Added `locale.cookie.path`, `locale.cookie.domain`, `locale.cookie.secure`, `locale.cookie.http_only` and `locale.cookie.same_site` values to the web app config file. 
These are set to their default value
- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow
- Added `.gitattributes` file

### Changed

- Updated to work with Bones `v5.4`
- Updated the minimum PHP version to `8.2`, which was already required by Bones
- Updated all Composer dependencies
- Updated all npm dependencies. `webpack-cli` now requires Node.js `20.9` or newer
- Denied the unused `@parcel/watcher` npm install script
- `deploy:app` console command ensures the Git target exists before entering maintenance mode
- `deploy:app` console command can be run from any directory
- Updated the DigitalOcean deploy build command
- GitHub Actions workflow ensures `composer.lock` can be installed on each supported PHP version
- Updated documentation

### Fixed

- Fixed the 404 page being sent with a `200` HTTP status code
- Fixed `deploy:app` console command continuing, and returning a successful exit code, when a step failed. 
The deployment now stops, and remains in maintenance mode if already entered
- Fixed `deploy:app` console command failing to update the cache when a cached class no longer exists
- Fixed `composer.lock` containing a dependency which required PHP `8.4`

### Security

- `deploy:app` console command escapes the target argument
- Messages of 5xx exceptions are hidden when not in debug mode (see `app.hide_exception_messages`). 
The maintenance mode message is still returned
- Removed the `X-Application-Version` response header, which exposed the installed Bones version
- `APP_KEY` is encrypted when using the DigitalOcean deploy template

## [5.1.0] - Unreleased

### Changed

- Updated to work with Bones `v5.5`

## [5.0.0] - 2025.11.05

### Added

- Added Skin Tailwind library and updated views as needed
- Added `app:update` npm script

### Changed

- Added cache bust variable to css and js assets
- Updated Tailwind to v4

## [4.0.2] - 2025.03.25

### Changed

- Updated dependencies

### Fixed

- Added missing data in Veil views

## [4.0.1] - 2025.03.07

### Changed

- Updated dependencies

## [4.0.0] - 2025.01.10

### Added

- Added `bones-service-webapp`

### Removed

- Removed Monolog library
- Removed Flysystem library
- Removed Scheduler service
- Removed `app.version` config value
- Removed `@route:` template tag filter
- Removed `@say:` template tag filter

## [3.1.0] - 2024.12.25

### Changed

- Renamed default events and filters
- Updated all dependencies

## [3.0.2] - 2024.12.24

### Added

- Tested up to PHP v8.4

### Changed

- Updated all dependencies

## [3.0.1] - 2024.09.16

### Changed

- Updated all dependencies

## [3.0.0] - 2024.09.04

### Changed

- Updated to work with Bones `v5.0`
- Updated Skin to `v2.0`
- Updated GitHub issue templates
- Updated all dependencies

## [2.1.1] - 2024.04.06

### Changed

- Updated DigitalOcean deploy template

### Removed

- Removed deployment backup paths

## [2.1.0] - 2024.04.03

## Changed

- Updated to work with Bones `v4.2`

## [2.0.1] - 2024.03.17

### Changed

- Updated dependencies
- Updated file permissions of Monolog files

## [2.0.0] - 2024.02.03

### Changed

- Updated to work with Bones `v4.0`
- Moved deploy config to `config/deploy.php`

## [1.0.2] - 2023.08.10

### Changed

- Cleaned up deploy console commands
- Fixed `.gitignore` bugs

## [1.0.1] - 2023.05.06

### Added

- Added additional installation instructions

### Changed

- Updated the default functionality of the `deploy:app` console command

## [1.0.0] - 2023.04.06

### Added

- Initial release