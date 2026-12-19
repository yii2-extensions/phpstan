# Testing

This package provides a consistent set of [Composer](https://getcomposer.org/) scripts for local validation.

Tool references:

- [Actionlint](https://github.com/rhysd/actionlint) for GitHub Actions workflow linting.
- [Codespell](https://github.com/codespell-project/codespell) for spelling checks.
- [Composer Require Checker](https://github.com/maglnet/ComposerRequireChecker) for dependency definition checks.
- [Easy Coding Standard (ECS)](https://github.com/easy-coding-standard/easy-coding-standard) for coding standards.
- [EditorConfig Checker](https://github.com/editorconfig-checker/editorconfig-checker) for EditorConfig compliance.
- [Gitleaks](https://github.com/gitleaks/gitleaks) for secret scanning.
- [Markdownlint-cli2](https://github.com/DavidAnson/markdownlint-cli2) for Markdown linting.
- [ParaTest](https://github.com/paratestphp/paratest) for parallel PHPUnit execution.
- [PHPStan](https://phpstan.org/) for static analysis.
- [PHPUnit](https://phpunit.de/) for unit tests.
- [Prettier](https://prettier.io/) for Markdown and YAML formatting checks.
- [Rector](https://github.com/rectorphp/rector) for automated refactoring.
- [Yamllint](https://github.com/adrienverge/yamllint) for YAML linting.
- [Zizmor](https://github.com/zizmorcore/zizmor) for GitHub Actions security audits.

## Automated refactoring (Rector)

Run Rector to apply automated code refactoring. This command modifies files.

```bash
composer rector
```

Preview the refactoring without modifying files.

```bash
composer rector-check
```

## Coding standards (ECS)

Check coding standards without modifying files.

```bash
composer ecs-check
```

Apply coding standard fixes. Review the changes before keeping them.

```bash
composer ecs
```

## Dependency definition check

Verify that runtime dependencies are correctly declared in `composer.json`.

```bash
composer check-dependencies
```

## Repository quality checks

CI runs actionlint, codespell, EditorConfig Checker, markdownlint-cli2, Prettier and yamllint through the shared
[yii2-framework/actions](https://github.com/yii2-framework/actions) quality workflow. The repository's formatting rules
stay in `.editorconfig`.

Make actionlint and ShellCheck available on `PATH` to lint workflows locally.

```bash
composer actionlint
```

## Static analysis (PHPStan)

Run static analysis with the Web application configuration (`phpstan.neon`).

```bash
composer static
```

Run static analysis with the console application configuration (`phpstan-console.neon`), matching the second CI job.

```bash
composer static-console
```

Static analysis targets PHP 8.3 and runs on PHP 8.3, 8.4, 8.5 and 8.6 in CI, with both configurations.

## Unit tests (PHPUnit)

Run the full type inference suite. The script runs PHPUnit through ParaTest, one worker process per CPU core, without a
PHP memory limit.

```bash
composer tests
```

Limit the number of worker processes when needed.

```bash
composer tests -- --processes=4
```

Run a single test file with PHPUnit directly.

```bash
vendor/bin/phpunit tests/ServiceMapTest.php
```

## Workflow security checks

CI runs zizmor and Gitleaks through the shared security workflow. Gitleaks uses its default rules and the allowlist in
`.github/linters/.gitleaks.toml`. The Gitleaks scan requires `GITLEAKS_LICENSE` in the workflow.

Make zizmor available on `PATH` to audit the workflows locally with the same pedantic persona.

```bash
composer zizmor
```

Zizmor needs GitHub API access for its online audits. Use the offline flag to run without API access.

```bash
composer zizmor -- --offline
```

Report hosted CI execution and its PHP/OS matrix separately from these local commands. Keep generated reports in ignored
`internal/`.

## Passing extra arguments

Composer scripts support forwarding additional arguments using `--`.

Run the suite with code coverage report generation.

```bash
composer tests -- --coverage-html internal/coverage
```

Run PHPStan with a different memory limit.

```bash
composer static -- --memory-limit=512M
```

## Install and audit

Install the development dependencies in a source checkout and record the installed versions:

```bash
composer install
composer validate --strict
composer audit
composer show yiisoft/yii2
vendor/bin/phpstan --version
```

The library ignores its lockfile. The PHPUnit jobs resolve dependencies for Yii 2.0.56 and Yii 22 on PHP 8.3, 8.4, 8.5
and 8.6. Only the PHP 8.6 jobs pass `--ignore-platform-reqs` to Composer.

## Package checks

PHPUnit compares inferred types through `PHPStan\Testing\TypeInferenceTestCase`, including configuration and cache
dependency cases. Both static configurations matter because `Yii::$app` has one configured application type per
analysis, so run both `composer static` and `composer static-console`.

The logger resolver includes the Yii 22 `yii\log\PsrMessage` class only when reflection finds it. The test bootstrap
sets the expected payload type for the installed Yii version. PHPStan 2.4.0 prints the ordered tuple as `list{...}` in
bleeding edge mode and `array{...}` in stable mode. PHPUnit checks the stable spelling and the list constraint. To check
the same fixture directly, run the following command from the package root.

```bash
vendor/bin/phpstan analyse --memory-limit=-1 -l max -c tests/support/extension-test.neon -a tests/support/bootstrap.php \
  tests/data/type/LoggerMessagesExpressionTypeResolver.php
```

When upgrading PHPStan, run the trait property cache tests on PHP 8.5 or later. They exercise the adapter for hooks
declared on traits that redeclare inherited properties. The adapter uses internal PHPStan APIs. Review the specific
compatibility checks in `phpstan-compatibility.neon` if these APIs change.

When checking an isolated consumer, preserve its `composer.json` and configured vendor directory together. PHPStan uses
that manifest to recognize dependency stubs; copying only the vendor tree can trigger project-stub validation.

## Verify documented application setups

Adapt the [usage recipes](examples.md) to the application and inspect the affected types. Run both Web and console
analyses when relevant, and verify runtime behavior attachments or database/HTTP integration when they change.

For client discovery and activation, see [AI assistance](agents.md).

[Back to documentation](../README.md#documentation)
