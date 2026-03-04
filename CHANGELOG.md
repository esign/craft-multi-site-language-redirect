# Changelog

All notable changes to the MultiSite Language Redirect plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.4] - 2026-03-04

### Changed
- Updated README.md
- Updated icon.svg

## [1.0.3] - 2026-02-17

### Fixed
- Fixed settings page crash when a site or site group is deleted while still referenced in plugin settings
- Added automatic cleanup of stale site and site group references in settings on load
- Fixed `getEnabledSites()` to handle null `disabledSitesByGroupId` gracefully
- Fixed `findPrimarySiteForGroup()` to verify the site still belongs to the expected group
- Fixed integer type casting for disabled site IDs in `LocalizationService`
- Fixed settings template to handle site groups with no enabled sites

### Changed
- Settings template now shows a "No enabled sites in this group" message for empty site groups

## [1.0.2] - 2025-10-13

### Fixed
- Fixed issue with disabled site redirection not working properly

## [1.0.1] - 2025-10-13

### Fixed
- Fixed license configuration in composer.json

## [1.0.0] - 2025-09-03

### Added
- Initial release of MultiSite Language Redirect plugin
- Automatic redirection based on browser language detection
- Support for previously selected language preferences
- Multi-site language configuration
- Craft CMS 5.0+ compatibility

---

[Unreleased]: https://github.com/esign/craft-multi-site-language-redirect/compare/1.0.3...HEAD
[1.0.3]: https://github.com/esign/craft-multi-site-language-redirect/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/esign/craft-multi-site-language-redirect/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/esign/craft-multi-site-language-redirect/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/esign/craft-multi-site-language-redirect/releases/tag/1.0.0