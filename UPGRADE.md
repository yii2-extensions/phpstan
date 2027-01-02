# Upgrade Guide

Each release lists first what every application has to do, then the cases that apply only to some applications. When
upgrading across several releases, apply them in order, oldest first.

## 0.7.0

### Every application (0.7.0)

1. Update the extension together with PHPStan and, on Yii `2.0.x`, Yii:

   ```bash
   composer require yiisoft/yii2:~2.0.56 --no-update
   composer require --dev yii2-extensions/phpstan:^0.7 phpstan/phpstan:^2.4 -W
   ```

   An application on Yii 22 runs only the second command.

### Only if the application does one of these (0.7.0)

- **Reads one header with `HeaderCollection::get()` on Yii `2.0.x`.** Its type includes `false`, besides `string` and
  `null`. Handle it.

## 0.6.1

### Only if the application does one of these (0.6.1)

- **Ignores the error of `Yii::$app = null` in `ignoreErrors` or a baseline.** Remove the entry; the assignment is no
  longer reported.

## 0.6.0

### Only if the application does one of these (0.6.0)

- **Sets `phpstan.application_type`.** It must name `yii\base\Application` or a class that extends it and that PHPStan
  can discover. Any other value stops the analysis with an internal error.
- **Analyzes console code with a web configuration, or the other way around.** A receiver such as
  `yii\console\Application $app` no longer has the components of the web application. Analyze those paths with
  [their own configuration](docs/configuration.md#web-console-and-custom-applications).

## 0.5.0

### Every application (0.5.0)

1. Upgrade PHP to `8.3` or later, also in `config.platform.php` of `composer.json` and in CI, and Yii to `~2.0.55` or
   `^22.0@dev`. Then update the extension together with PHPStan:

   ```bash
   composer require --dev yii2-extensions/phpstan:^0.5 phpstan/phpstan:^2.3 -W
   ```

2. Run the analysis, and update the annotations and the baseline that relied on the earlier types. The
   [table of types](docs/migration.md#inferred-type-changes) lists every change. The most common ones:

   | Code                                          | Before              | After                                  |
   | --------------------------------------------- | ------------------- | -------------------------------------- |
   | `Model::find()->all()`                        | `array<int, Model>` | `array<Model>`                         |
   | `one()` of a custom query class               | `mixed`             | The model, or `null`                   |
   | `$container->get($id)`, `Yii::$app->get($id)` | `mixed`             | `object`                               |
   | `Yii::$app->get(User::class)`                 | `User`              | `object`; use `Yii::$container->get()` |
   | A relation in a row of `asArray()`            | The model           | An optional key with an array          |

### Only if the application does one of these (0.5.0)

- **Reads a relation of an `asArray()` row, such as `$row['comments']`.** Guard it with `??` or `isset()`.
- **Checks with `is_array()` or `instanceof` the result of `one()` or `all()` of a custom query class.** Remove only the
  checks that PHPStan reports as `function.impossibleType` or `instanceof.alwaysTrue`.
- **Registers extension classes in its PHPStan configuration.** Remove `StubFilesExtension`,
  `type\ActiveRecordDynamicMethodReturnTypeExtension` and `type\ActiveRecordDynamicStaticMethodReturnTypeExtension`.
- **Calls or instantiates classes of the extension.** Replace `ServiceMap::getComponentDefinitionByClassName()` with
  `ServiceMap::getComponentDefinitionById()`, which takes the component ID instead of the class name and returns `[]`
  instead of `null` for a component that isn't configured. Replace `ComponentPropertyReflection::getType()` with
  `getReadableType()`. For the constructors, see [removed and changed API](docs/migration.md#removed-and-changed-api).
- **Includes `extension.neon` from outside the Composer `vendor` directory.** If PHPStan reports `class.notFound` for
  the application class in `stubs/yii.stub`, declare that class in a stub file of your project and add it to
  `stubFiles`.
