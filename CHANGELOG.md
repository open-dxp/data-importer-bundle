# Changelog

## 1.1.2
- [BUGFIX] Import Asset operator only accepts HTTP and FTP URLs

## 1.1.1
- [SECURITY] [OPENDXP-SA-2026-018] Every action of the import configuration checks the data hub permission. A preview with a configuration from the request needs the update permission for the stored configuration
- [CHORE] Check dependencies, code and commits for security issues

## 1.1.0
- [CHORE] Replace Codeception with Pest and `open-dxp/test-foundation`
- [CHORE] Require `open-dxp/opendxp` ^1.5

## 1.0.1
- [CHORE] Update branding names [#3](https://github.com/open-dxp/data-importer-bundle/pull/3)
- [CHORE] Use requird attribute instead of annotation [#6](https://github.com/open-dxp/data-importer-bundle/pull/6)
- [ENHANCEMENT] Add php 8.5 support [#5](https://github.com/open-dxp/data-importer-bundle/pull/5)

## 1.0.0
- [NEW FEATURE] Initial release
- [CHORE] Fix workflows [#1](https://github.com/open-dxp/data-importer-bundle/pull/1)
- [CHORE] Update cs-fixer config [#2](https://github.com/open-dxp/data-importer-bundle/pull/2)
