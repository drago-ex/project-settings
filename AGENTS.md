# Agent Guide

`drago-ex/project-settings` (type drago-tools-resource, PHP >=8.3 <9): application settings (name → value) in the
database, edited in the administration and passed to templates. The workspace rules are in `../AGENTS.md`;
dependencies are in `composer.json`.

## Layout
- `migrations/001_settings.sql`: `settings(name VARCHAR(100) PK, value VARCHAR(255))`, utf8mb4, no seed rows
  (`bin/project-setup` of drago-ex/project inserts `website` and `description`).
- `resources/app/Core/Settings`: `Settings`, `SettingsEntity`, `SettingsRepository`, `SettingsRequire` (trait).
- `resources/app/Presentation/Backend/Settings`: `SettingsPresenter`, `default.latte`, `SettingsMenu` (the `MenuProvider` of drago-ui, item `settings`, section `system`, order 20), `acl.neon`,
  `Translate/cs.neon`.
- `resources/brand/@brand.latte`: the brand of the layouts.

## How it works
- Other packages may add their own rows in their migrations with `INSERT … WHERE NOT EXISTS` (they run after
  this package's default priority 100).
- `SettingsRepository::getSettings()` reads all rows; `SettingsRequire` (in `BasePresenter`, because the brand of
  every layout reads the settings) puts them into templates as `Settings` (`BaseTemplate` needs `public Settings $settings`,
  else PHP reports a dynamic property; README shows both steps, project-preset replaces `BasePresenter` and `BaseTemplate` with both). It does not catch errors:
  a failed read shows its own exception instead of a missing `$settings` later.
- Templates read settings directly (`$settings->get('website')`), without `isset`/`has()` conditions: the `website`
  and `description` rows are required (README, project-setup), and a package that reads settings requires
  project-settings. `get()` throws for a missing setting.
- The administration edits every row as a text field of at most 255 characters. Setting names may contain
  characters a control name may not, so the controls are named by position (`setting0`, …) and
  `SettingsPresenter::$settingNames` maps them back; the template lists exactly the controls of the form.
  The form shows the settings of `SettingsPresenter::First` (`website`, `description`) first, the others as the database returns them. A setting is
  one row of the Bootstrap grid: its name on the left (`col-sm-4 col-form-label`), its field on the right (`col-sm-8 form-error`, where the
  validation message goes), under each other on a phone; the rows keep `col-xl-8` of the box and the button stands at their right end.
- The website name belongs to this package: `resources/brand/@brand.latte` is installed by `replace`
  (`replace-once`, priority 250, above the 200 of drago-ui, so it wins when both install in one run) over
  `app/Presentation/Accessory/Widget/@brand.latte`, the static brand of drago-ui (blocks `brand-name`, `brand-logo`, `brand`), which every layout
  imports (administration, sign-in, account, website); the blocks stay the same, only `brand-name` prints `$settings->get('website')`.

## Commands
```bash
composer phpstan
composer tester
```
