# Change Log

You can see the changes made via the [commit log](https://github.com/themehybrid/hybrid-view/commits/master) for the latest release.

## [3.0.0-alpha.1] - 2026-12-23

To install the alpha in a project whose `minimum-stability` is `stable`, allow
the alpha of each Hybrid package it pulls in:

```sh
composer require "themehybrid/hybrid-view:~3.0@alpha" "themehybrid/hybrid-core:~8.0@alpha" "themehybrid/hybrid-contracts:~3.0@alpha" "themehybrid/hybrid-filesystem:~2.0@alpha" "themehybrid/hybrid-tools:~3.0@alpha" "themehybrid/hybrid-events:~2.0@alpha" --with-all-dependencies
```

### Breaking

- **PHP 8.3 is the minimum version.**
  - **You'll notice:** Composer refuses to install on PHP 8.2.
  - **Fix:** run PHP 8.3 or newer.
  - **Why:** Laravel 13, which this release tracks, requires PHP 8.3.
- **Requires Hybrid Core 8.0, Hybrid Contracts 3.0, Hybrid Filesystem 2.0 and
  Hybrid Tools 3.0.**
  - **You'll notice:** Composer refuses to install next to Hybrid Core 7.
  - **Fix:** upgrade those packages together with this one.
  - **Why:** they all move to Laravel 13 in the same release.

- **`Engine`, `Factory`, `View` and `ViewCompilationException` move to
  `Hybrid\View\Contracts`.**
  - **You'll notice:** `Interface "Hybrid\Contracts\View\Factory" not found` or
    `Class "Hybrid\Contracts\View\ViewCompilationException" not found` once
    `hybrid-contracts` 3.0 is installed. The old names were in
    `hybrid-contracts` 2.x. 3.0 drops them with no alias.
  - **Fix:** change `Hybrid\Contracts\View\{name}` to
    `Hybrid\View\Contracts\{name}`, in imports and in container lookups. The
    methods are unchanged.
  - **Why:** `hybrid-contracts` now holds only the contracts Hybrid Core needs
    to boot. A package's own contracts ship with it.

  Before:

  ```php
  use Hybrid\Contracts\View\Factory;
  ```

  After:

  ```php
  use Hybrid\View\Contracts\Factory;
  ```

- **Some argument names change.**
  - **You'll notice:** `Unknown named parameter $name`, only if you pass these
    arguments by name. `FileViewFinder::find()` takes `$view` instead of `$name`.
    `View::offsetExists()`, `offsetGet()`, `offsetSet()` and `offsetUnset()`
    take `$offset` instead of `$key`.
  - **Fix:** use the new name, or pass the argument by position.
  - **Why:** Laravel 13 uses these names.

### Changed

- sync with https://github.com/illuminate/view/releases/tag/v13.45.0
- `FileViewFinder::addNamespace()`, `prependNamespace()` and
  `replaceNamespace()` store each hint path through `realpath()`, so
  `getHints()` returns resolved paths. A path that does not exist is kept as
  given.

## [2.0.3] - 2026-06-02

### Changed

- sync with https://github.com/illuminate/view/releases/tag/v12.58.0
- sync with https://github.com/illuminate/support/releases/tag/v12.58.0
- sync with https://github.com/laravel/framework/releases/tag/v12.58.0
- Update copyright date
- Lint php
- Requires PHP 8.2 as minimum version

## [2.0.2] - 2024-08-01

### Changed

- sync with https://github.com/illuminate/view/releases/tag/v11.18.1
- sync with https://github.com/illuminate/support/releases/tag/v11.18.1
- sync with https://github.com/laravel/framework/releases/tag/v11.18.1
- Add composer minimum-stability to "dev"
- Add composer prefer-stable to true
- Add composer sort-packages configuration
- Update copyright date
- Update lint php

## [2.0.1] - 2023-11-07

### Changed

- sync with https://github.com/illuminate/view/releases/tag/v10.25.1
- sync with https://github.com/illuminate/support/releases/tag/v10.25.1

## [2.0.0] - 2023-08-23

## [2.0.0-alpha.2] - 2023-06-08

### Changed

- Bump dependencies to none dev versions.
- Bump PHP to >=8.0
- lint php files

## [2.0.0-alpha.1] - 2023-02-01

### Added

- Views: [v9.24.0](https://github.com/illuminate/views/tree/v9.24.0)

## [1.0.1] - 2023-08-01

### Changed

- Update copyright year
- Update copyright author
- Bump php version from 5.6 -> 7.4
- Update attributes link
- Lint php files
- Lint composer.json

## [1.0.0] - 2021-08-01

### Added

- Launch.  Everything's new!
