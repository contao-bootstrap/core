
Changelog
=========

3.4.0 (2026-12-15)
------------------

### Changed

 - `bs_preview_child()` renders elements, which are no preview containers, with their real backend preview instead of
   a placeholder with type and headline. Preview containers beyond the maximum depth are still summarized.
 - The template `backend/bs_preview_leaf` renders both: the variable `container` replaces `summary`. It always gets
   `type`, `label`, `headline` and `childCount`; `content` is the backend preview of an element and `null` for a
   summarized container. Adjust overridden templates accordingly.

3.3.0 (2026-12-11)
------------------

### Added

 - Add extension points for a schematic backend preview of nested containers: `PreviewMode`, `PreviewContainerRegistry`
   and `SchemaDepth`
 - Register preview containers with the `#[AsPreviewContainer]` attribute or the `contao_bootstrap.preview_container`
   service tag
 - Add the Twig function `bs_preview_child` which renders nested containers recursively and summarizes other elements
 - Add the bundle configuration `contao_bootstrap.preview.max_depth` (1-10, default 3)
 - Add shared backend preview styles based on the Contao backend variables (dark mode support)

### Changed

 - Conflict with `terminal42/escargot` 1.6.0

3.2.1 (2026-12-07)
------------------

### Changed

 - Require PHP ^8.3

3.2.0 (2026-12-07)
------------------

### Added

 - Add compatibility with Contao 6, Symfony 8 and contao-toolkit 5
 - Initialize the bootstrap environment for modern layouts using the `LayoutEvent` (Contao 5.7.1+)

### Changed

 - Register hooks using `#[AsHook]` attributes instead of the `@Hook` annotations removed in Contao 6
 - Use Contao's `ScopeMatcher` instead of the toolkit `RequestScopeMatcher` removed in contao-toolkit 5
 - Remove `symfony/routing` dependency

### Deprecated

 - `ModuleDcaListener::pagePicker()` is deprecated and throws an exception as the required route does not exist
   since Contao 5.0. Use the native DCA picker via `'eval' => ['dcaPicker' => true]` instead.

3.1.2 (2026-06-24)
------------------

 - Remove old backend css

3.1.1 (2026-06-08)
------------------

 - Replace deprecated DBAL schema methods
 - Reuse config instance when generating the layout meta palette

3.1.0 (2026-06-02)
------------------

 - Add support for the modern layout type

3.0.1 (2024-01-26)
------------------

### Added

 - Add compatibility with Contao 5.3

3.0.0 (2023-06-07)
------------------

### Added

 - Rewrite configuration system: bundle configuration are used now
 - Provide backend assets system

### Breaking

 - Use event class name as event name
 - Use public properties in message and context objects
 - Drop support for multi column wizard
 - Do not allow string based config paths


2.1.0 (2022-04-20)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.5...2.1.0)

### Added

 - Add support for `contao_bootstrap.yaml` configuration files

### Changed

 - Bump minimum PHP version to 7.4
 - Bump Symfony requirements to ^4.4 or ^5.4
 - Bump Contao requirements to ^4.9 or ^4.13
 - Changed coding standard

### Removed

 - Drop support for stylepicker4ward
 - Removed field `tl_content.bootstrap_dataAttributes`


2.0.5 (2021-02-25)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.4...2.0.5)

 - Define dependencies of the symfony components

2.0.4 (2018-08-27)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.3...2.0.4)

 - Remove doctrine/doctrine-bundle dependency but rely on doctrine/dbal instead

2.0.3 (2018-08-27)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.2...2.0.3)

 - Add Contao 4.6 to the build matrix
 - Remove leftover template modifier, marked as being removed in 2.0.0
 - Update readme (2.0.2)
 - Drop leftover fields and
 - Cleanu

2.0.2 (2018-08-24)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.1...2.0.2)

 - Make environment public temporary.

2.0.1 (2018-07-24)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.0...2.0.1)

 - Update translations
 - Fix incompatibility with PHP 7.0
 - Fix theme context was never entered
 - Add Contao 4.5 to the build matrix
 - Update project files


2.0.0 (2018-01-05)
------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.0-beta2...2.0.0)

 - Support Metapalettes 2.0


2.0.0-beta2 (2017-12-01)
------------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.0-beta1...2.0.0-beta2)

Bugfixes:

 - Mark listeners services as public. Contao requires it.

2.0.0-beta1 (2017-09-29)
------------------------

[Full Changelog](https://github.com/contao-bootstrap/core/compare/2.0.0-alpha5...2.0.0-beta1)

Implemented enhancements:

 - Added template pre and post render filters
 - Deprecate Modifiers. Get removed in 2.0.0.
 - Update readme and add changelog.
