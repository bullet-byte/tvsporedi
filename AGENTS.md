# AGENTS.md

Guidance for coding agents working in this repository.

## Project Snapshot

- Legacy PHP MVC application for TV schedule content (`controllers/`, `models/`, `views/`).
- Entrypoints live in `hosts/spored.tv/` (`index.php` for HTTP, `cli.php` + `cli.sh` for CLI actions).
- Frontend assets are plain JS + jQuery (`js/`) and Sass (`css/`), with generated/cached assets served from host static paths.
- Composer is only present in `libs/composer.json` for limited dependencies (not a modern full app toolchain).

## Rule Files Check (Cursor / Copilot)

- `.cursorrules`: not found.
- `.cursor/rules/`: not found.
- `.github/copilot-instructions.md`: not found.
- Therefore: no repository-specific Cursor/Copilot policy files were discovered.

## Repository Layout (High Value Paths)

- `controllers/`: HTTP, admin, cron, crawler, deploy, and CLI-oriented controllers.
- `models/`: DB access + domain logic (`timetable`, `movies`, `stations`, etc.).
- `views/`: PHP templates (`*.tpl.php`) used by `View` objects.
- `helpers/`: utility classes, e.g., `spored` helper methods.
- `libs/`: framework glue + vendor libs.
- `js/`: source JS files used by templates and cache builders.
- `css/`: source Sass styles.
- `hosts/spored.tv/`: runtime host entrypoint scripts + static/public files.

## Build, Lint, and Test Commands

Important: this repository does not currently include a first-party automated test suite or lint config.

### Environment / Runtime

- HTTP front controller: `hosts/spored.tv/index.php`.
- CLI front controller: `hosts/spored.tv/cli.php`.
- Wrapper script for CLI actions: `hosts/spored.tv/cli.sh`.

### Core CLI Action Pattern

- General form:
  - `./cli.sh <CODENV> action <Controller>/<Action> [extra-arg]`
- Example from code comments:
  - `./cli.sh www action crawler_TimeTableProPlus/StartCrawlers`

### Build Commands (From Deploy Controller)

Run in `hosts/spored.tv/`.

- Build JS cache (all keys):
  - `./cli.sh www action Deploy/BuildJsCache`
- Build JS cache (specific key list, comma-separated):
  - `./cli.sh www action Deploy/BuildJsCache General`
- Build CSS cache (all keys):
  - `./cli.sh www action Deploy/BuildCssCache`
- Build CSS cache (specific key list):
  - `./cli.sh www action Deploy/BuildCssCache General`
- Clear config cache:
  - `./cli.sh www action Deploy/ClearConfigCache`

### Sass / Asset Local Checks

- Dev Sass compile path is hardcoded in code as `/usr/local/bin/sass`.
- Example compile one Sass file manually:
  - `/usr/local/bin/sass css/general.sass /tmp/general.css -t compressed`

### Lint Commands

No official lint config found (`phpcs`, `eslint`, `stylelint`, etc. not configured in repo).

- Minimum safe PHP syntax check (single file):
  - `php -l controllers/Default.php`
- Batch syntax check (example):
  - `find controllers models helpers libs -name '*.php' -print0 | xargs -0 -n1 php -l`

### Test Commands

No project test directory or test runner config was found (`tests/`, `phpunit.xml`, etc. missing).

- Current status: there is no runnable first-party automated test suite.
- If adding PHPUnit tests later, typical commands would be:
  - Run all tests: `php vendor/bin/phpunit`
  - Run one test file: `php vendor/bin/phpunit tests/SomeFeatureTest.php`
  - Run a single test method: `php vendor/bin/phpunit --filter testMethodName tests/SomeFeatureTest.php`

### Manual Verification (Current Reality)

- Trigger relevant CLI action for changed crawler/deploy logic.
- Load affected HTTP page(s) through host entrypoint and confirm no PHP warnings.
- Check JS behavior in browser for modified `js/*.js` interactions.
- Rebuild CSS/JS caches when changing asset sources used in production mode.

## Code Style Guidelines

This codebase uses legacy conventions; preserve existing style in touched files.

### PHP Conventions

- Keep class naming pattern: `<scope>_<Name>_Controller` and `<scope>_<Name>_Model`.
- Method action naming: `<ActionName>Action` for routable actions.
- Brace style: opening brace on next line for classes/methods in legacy files.
- Spacing follows existing style in most legacy PHP files:
  - `if ( $x )` and `FunctionName ( $arg )` patterns are common.
- Arrays use `Array (...)` in legacy code; do not mass-convert to `[]` in unrelated edits.
- Preserve existing casing of built-in function calls in touched file (many are mixed-case).
- Prefer small, incremental edits; avoid broad style-only rewrites.

### Imports / Dependencies

- There are no modern namespace imports in core app code.
- Use framework loaders where existing code does (`Core::LoadModel`, `Core::LoadThirdPartyLib`).
- Use `Config::Get(...)`, `Registry::Set/Get(...)` patterns rather than introducing new global config systems.
- Do not add new external dependencies unless explicitly requested.

### Typing and Data Handling

- Code is mostly untyped PHP; keep signatures compatible with existing call sites.
- Maintain defensive null/empty checks before using arrays/objects from external sources.
- Preserve DB parameterized query patterns already used (`Array ( 'i', $id )`, etc.).
- Be careful with implicit string/number casting that existing logic depends on.

### Naming

- Match local naming conventions in each file (often PascalCase variables in legacy PHP, camelCase in JS).
- Keep route/controller names stable; they are called from cron/scripts and comments.
- Avoid renaming public methods/actions unless all call sites are updated.

### Error Handling

- Follow existing fail-fast patterns in request handlers (`Die()`, early returns) where established.
- For external fetches/parsing (XML/HTTP), check for false/null before use.
- Keep existing fallback behavior intact (e.g., mail notification in crawler failures).
- Do not leak secrets or credentials in new logs/errors.

### Frontend JS Guidelines

- Existing code mixes legacy jQuery and modern vanilla JS; keep consistency per file.
- Prefer guard clauses for missing DOM elements before binding logic.
- Avoid introducing build-step-only JS syntax unless the file is already transpiled/minified by existing process.
- Preserve behavior of mobile menu/search toggles and schedule expand/collapse interactions.

### Template (`*.tpl.php`) Guidelines

- Keep PHP/HTML interleaving style consistent with neighboring template blocks.
- Escape user-controlled content appropriately (`htmlentities`, etc.) where needed.
- Do not change URL builder usage patterns (`$this->c->url`, `$this->c->urlConfig`) without reason.
- Preserve ad/analytics/script placeholders unless explicitly asked to modify.

### Sass/CSS Guidelines

- Source styles are Sass (`.sass`, indented syntax).
- Reuse existing variables/mixins where possible.
- Keep naming conventions and structure aligned with existing files (BEM-like blocks are present in newer templates/styles).
- Validate compiled output path/behavior when changing source styles.

## Change Safety Checklist

- Confirm whether change affects HTTP path, CLI path, or both.
- For crawler changes: run relevant crawler action manually in a safe environment.
- For deploy/build changes: run the corresponding `Deploy/*` action and inspect output.
- Run `php -l` on every changed PHP file.
- Avoid editing vendored files under `libs/vendor/` unless explicitly requested.

## Agent Behavior Expectations

- Prefer minimal, targeted diffs over broad refactors.
- Respect legacy conventions in each touched file.
- Document assumptions when environment-dependent commands cannot run locally.
- When tests are absent, provide clear manual verification steps tied to the changed area.
