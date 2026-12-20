# Changelog

All notable changes to `masilia/ibexa-ai` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/) (before 1.0, a minor version may contain breaking changes).

## [Unreleased]

## [3.3.0] - 2026-12-20

### Added
- The SEO metas field under its new identifier `masilia_seo_metas` (`masilia:seo:migrate-field-type` of masilia/ibexa-seo moves a project to it): the assistant reads and writes it like `novaseometas` (same shape for the model, same conversion, targeted by the AI).

### Fixed
- The assistant could no longer write the SEO metas of a content once the project used `masilia/ibexa-seo` instead of `novactive/ezseobundle`: the input adapter looked for the classes of the old bundle, found none, and was removed from the container. It now uses the contracts of `masilia/ibexa-seo` and is registered when that package is installed.

### Changed
- The shared CI and release workflows are pinned to `ibexa-dev-tools` 1.0.7 (the check of backward compatibility runs on PHP 8.4).
- **`NovaSeoMetasInput` is registered when `masilia/ibexa-seo` is installed, no longer when `novactive/ezseobundle` is**: a project that still has only the Nova SEO bundle must move to `masilia/ibexa-seo` (it keeps the field type `novaseometas`) for the assistant to write its SEO metas. `masilia/ibexa-seo` is suggested in place of `novactive/ezseobundle`.

## [3.2.1] - 2026-12-11

### Fixed
- The classes of the embedding provider follow the code style of the shared presets (imports, `readonly`); no change in behaviour. 3.2.0 did not pass the style check of the CI.
- The tests of the draft conflict build real `VersionInfo` values, so they pass with the oldest `ibexa/admin-ui` 5.0 as well as the newest.
- The CI ignores the eight advisories of `api-platform/core` 4.1 (the line that `ibexa/rest` pins) and nothing else; the shared workflows are pinned to `masilia/ibexa-dev-tools` 1.0.5.

## [3.2.0] - 2026-12-11

### Added
- **An embedding provider for Ibexa's semantic search**: the provider `masilia_ai` (tag `ibexa.embedding_provider`), which turns a text into a vector with the embeddings of OpenAI, Gemini, Mistral or Ollama. It is configured by the new block `masilia_ibexa_ai.embeddings` (`provider`, `model`, `dimensions`, and optionally `api_key` and `api_url`; without them the key and the URL are those of the provider of the same kind saved in the admin, still encrypted there). Declare the model in `ibexa.system.<scope>.embedding_models` with `embedding_provider: masilia_ai` (see the README). A vector whose size is not `dimensions` is refused, and a text longer than the tokens asked for is cut. Nothing changes until the block has a provider: it is optional and additive.
 - 2026-12-06

### Added
- `AbstractCapability::flag($arguments, $key, $default)`: reads an argument that is a flag (a boolean, or what says so: "true", "false", "yes", "no", 1, 0), the default for anything else. The capabilities of this package use it where they used PHP truthiness.

### Changed
- The classes outside `src/contracts` (those of `src/lib` and `src/bundle`) are marked `@internal`: what a project can rely on is the contracts, the configuration, the console commands, the routes and the Twig functions, as it always was. Nothing changes at run time. A tool that compares versions by their classes (`roave/backward-compatibility-check`) reports these classes as changed; they are not API. Two internal signatures changed with it: `ReasoningFilteredAGUIAdapter::reset()` (nothing called it) is gone and the constructor of `OsSelftestCommand` takes the `UserService`.
- Requires `masilia/ibexa-admin-kit` `^1.0` (it was `^0.2`) and PHP `^8.3` (it was `>=8.3`, which also allowed PHP 9). Update the kit together with this package: `composer update masilia/ibexa-ai masilia/ibexa-admin-kit`, then rebuild the admin (`php bin/console ibexa:encore:compile`) and hard-reload the page. The admin scripts import the kit from its entry points; nothing changes on the page.
- PHPStan refuses an import of a class of another Masilia package (the rule of the layers of `masilia/ibexa-dev-tools`): a package uses another through its contracts.
- The code is formatted by PHP CS Fixer and refactored by Rector with the presets of `masilia/ibexa-dev-tools` (`@Symfony`, PHP 8.3, typed constants, attributes of Symfony), and the CI checks both. No behaviour changes.
- PHPStan runs at level 8 with the strict rules (the shared configuration of `masilia/ibexa-dev-tools`, a development dependency), with no baseline. What stays is in `phpstan.neon.dist`, each with its reason: the Ibexa classes that are marked `@internal` and that the admin itself uses (the copy limit of a subtree, the meta fields of a content type, the rich text extractor), and the Doctrine entities.
- `os:selftest` loads its user with the user service instead of building Ibexa's internal `UserReference`; the command takes the `UserService` (autowired).
- A content type with no name in the language is shown under its identifier.
- The tools, the chat and the audit no longer cast what the API already types (user ids, names).
- The tools of the CI come from Packagist (`masilia/ibexa-dev-tools` `^1.0`: no `repositories` entry is left), the shared workflows are pinned to a tag, the tests of the admin scripts run against the kit that Composer resolves (not a clone of it) and the imports of the kit are checked. The comparison with the previous version (`roave/backward-compatibility-check`) now stops a release that breaks without saying so.

### Fixed
- The chat run narrows the `threadId` of a request to a string before it uses it (a newer PHPStan no longer takes it from `ThreadId::isValid()`). No change in behaviour.
- `role.describe` no longer fails on an assignment that is neither to a user nor to a group: it lists it without a name. It called `getUser()` on any assignment that was not to a group.
- `access.policy.update` and `access.policy.remove` find the policy of a role draft by its original id only on a draft of a policy (the property exists on `PolicyDraft` only).
- `access.assignment.add` refuses a limitation that cannot limit a role assignment, with a message (it was a `TypeError`).
- `structure.field.remove` and `structure.field.reorder` say that the type has no such field (it was a `TypeError`).
- `content.trash` says that the content has no location when it has none (it was a `TypeError`).
- `content.load` leaves out a field whose definition is missing.
- The AG-UI encoder skips what is not a protocol event instead of failing on it; a text chunk without an id keeps an empty one.
- A connection without an API key for a provider that needs none is no longer passed as `null` where a string is expected.
- The dead `reset()` of `ReasoningFilteredAGUIAdapter` is gone: nothing called it, and the Neuron AI that is installed has no `reset()` to call.

## [3.0.0] - 2026-11-26

### Changed
- **Breaking:** requires `masilia/ibexa-admin-kit` `^0.2` (it was `^0.1`); update the two together, see [UPGRADE.md](UPGRADE.md). Packages built on the OS allow `^3.0` of this package.
- The entries of the **Admin** menu are **AI Assistant settings** (was "AI Assistant") and **AI Assistant capabilities** (was "What the assistant can do"); in French, "Paramètres de l'assistant IA" and "Capacités de l'assistant IA". The titles of the two pages (heading, breadcrumb and browser tab) are the same: "AI Assistant settings" (was "AI Assistant Settings", in French "Paramètres" instead of "Réglages") and "AI Assistant capabilities" (was "What the assistant can do").
- Admin: the settings and capabilities pages are built on the components and the page template of `masilia/ibexa-admin-kit` (alerts, the buttons of the filter bar, the providers, the page skeleton), and the copies of the kit's helpers in `shared/` (`ids`, `icons`, `notify`, `admin`) are gone: the chat widget imports the kit's, with `csrfHeaders` for the requests that carried only the token. Two changes show: the "Clear the search" button of the providers list is the design system's tertiary button (it was a ghost button), and the first breadcrumb is the admin's own "Admin" (it was "Administration" in French). It needs `masilia/ibexa-admin-kit` `^0.2`.

## [2.4.4] - 2026-11-22

### Added
- Labels (English and French, domain `forms`) for the policies of the module `masilia_ai` in Admin > Roles: `role.policy.masilia_ai` and its functions. Before, the role editor showed the raw keys.

### Changed
- Docs (the agent skill): clear every cache pool (`cache:pool:clear --all`) after restoring a database or changing the SQL by hand.

## [2.4.3] - 2026-11-20

### Added
- Docs: a *Stay informed* section in the README: how to be told of new releases (GitHub Watch, the releases feed, `composer outdated`, Dependabot) and where to read what changes.

### Fixed
- The admin builds on a project that does not have the npm packages of the chat (`@ag-ui/client`, `@assistant-ui/*`, `remark-gfm`), which Composer cannot install: the build failed with "contains a reference to the file @assistant-ui/react", so Composer ended in error and the instructions of the recipes were not printed. The chat is now left out of the build when those packages are missing (no launcher in the admin; the build says which packages to `yarn add`), and built as before when they are there.

## [2.4.2] - 2026-11-20

### Fixed
- The coverage of the admin routes knows `ibexa.content.download.field_id.filename`, a file download added by ibexa/core 5.0.11: `masilia:ai:os:coverage --strict` no longer reports it as unmapped.

## [2.4.1] - 2026-11-20

### Changed
- The pages **AI Assistant** and **What the assistant can do** are no longer wrapped in the `container ibexa-container` section (2.4.0 added it): they are back to the root of the React application in the content block.

## [2.4.0] - 2026-11-20

### Fixed
- The pages **AI Assistant** and **What the assistant can do** are wrapped in the `container ibexa-container` section that every Ibexa admin list uses, so that they have the margins of the other pages.

### Added
- A migration (`Version20261120000000`) installs the providers of the assistant and their current models (OpenAI, Anthropic, Gemini, Qwen, Kimi, MiniMax, MiMo; Mistral and Ollama without models), as of 2026-11-20: a missing provider is created without an API key, a missing model is added, and the active chat (and image) model is set for the providers it creates. It never changes or removes a row that exists, and can be run again without duplicates. The admin onboarding for an empty project no longer shows: the providers exist, each waiting for its key.

## [2.3.5] - 2026-11-19

### Added
- Docs: a *With Symfony Flex* section in the README and in the skill: the Masilia recipes (`MasiliaLabs/recipes`) enable the bundle and write its route and config files on `composer require`.

## [2.3.4] - 2026-11-19

### Fixed
- `masilia:ai:os:selftest` no longer fails on a blank project: the type is named in a second language only when the repository has one (it assumed `fre-FR`), and "what is under B was not copied" ignores the copy itself (the subtree of a location contains the location), so it only fails when a real child was copied.

### Changed
- README and agent skill: the npm packages the chat needs (`@ag-ui/client`, `@assistant-ui/react`, `@assistant-ui/react-ag-ui`, `@assistant-ui/react-markdown`, `remark-gfm`) are listed in the install steps, and the admin build is `php bin/console ibexa:encore:compile` (`yarn encore dev --config-name ibexa` does not exist).

## [2.3.3] - 2026-11-19

### Fixed
- A blank project can install the package: a migration now creates `app_ai_provider`, `app_ai_model`, `app_ai_provider_siteaccess` and `app_ai_request_log`, which no migration created before (the next migration failed with "Table app_ai_provider doesn't exist"). It is additive and idempotent: a database that already has the tables is left as it is.

## [2.3.2] - 2026-11-19

### Added
- An agent skill, `skills/masilia-ibexa-ai`, for AI coding agents that work with the package; the README says how to install it.

## [2.3.1] - 2026-11-19

### Added
- The summary of an earlier conversation (a message that starts with "## Previous conversation summary:") shows its Markdown rendered, in the bubble of the message, instead of raw text.

### Fixed
- `ibexa_author` fields (the sender and recipients of a form, the authors of an article) are filled: the assistant gives "Name <email>", an e-mail address or `{name, email}`; before, a plain text was refused by Ibexa and no form block could be created.
- A content that Ibexa refuses to create says which field and why (`Field "recipients" (eng-GB): …`), as the validation before the approval already did; the type creation names the field definitions it refused. The model can correct the field instead of repeating the call.
- The on-demand chunk of the chat has a content hash in its file name: a browser can no longer pair a cached older copy of it with the scripts of the page ("Cannot find module" error, a launcher that does not change after an update).

### Changed
- The launcher of the chat is a chatty speech bubble (SVG, outlined, in the primary colour of the admin): its three dots keep typing, a spark badge pulses, and the label "Ask the assistant" is typed above it once when the page opens, then fades. The animated robot (`AssistantMark.tsx`) is kept as another look. Motion follows the reduced-motion preference.

## [2.3.0] - 2026-11-17

### Added
- The engine refresh button of the AI Assistant page turns while the status is checked.
- The active chat and image models are shown in the notice of the AI engine header.

### Changed
- Requires `masilia/ibexa-admin-kit` `^0.1.1`, and declares the dependencies the code uses directly.
- Examples and test fixtures are neutral (no project names).

### Fixed
- No rule between the AI engine header and the tabs.

## [2.2.0] - 2026-11-15

### Added
- A siteaccess is answered by one provider: assigning it takes it from the others.
- The **What the assistant can do** page and the **AI Assistant** page are rebuilt on `masilia/ibexa-admin-kit` (tabs, filter bar, sections, tables, dialogs); siteaccesses are chosen in a multiple dropdown.

### Fixed
- The provider of a siteaccess is chosen by name, as the settings page shows it.
- An image API refusal says why.

## [2.1.0] - 2026-11-14

### Added
- The chat is for whoever the role lets use the assistant (`masilia_ai/use`), not only administrators; its button only shows for them.
- What the role does not allow (create under a parent, edit or trash a content) is refused before the approval card, not after.

### Fixed
- `ChatAccessConfig` keeps its admin config tag.

## [2.0.0] - 2026-11-14

### Added
- The admin pages and menu are translated (domain `masilia_ibexa_ai`, English and French).

### Changed
- **Breaking:** `content.trash` is the admin's trash and nothing more; unlinking the contents that point at it is the explicit `relations.unlink`.
- The OS is generic: no project identifier in its examples, comments or tests, and a test that keeps it so.
- `NovaSeoMetasInput` keeps the content of a meta as given and is only registered when Nova SEO is installed.

## [1.0.0] - 2026-11-14

The AI OS: a registry of capabilities that mirror the Ibexa admin.

### Added
- The rest of the admin's editing behaviour: drafts, translations from a language, users, draft conflicts, trash warnings.
- Each field says what value to give, and the prompt's list of formats comes from the same table.

### Changed
- **Breaking:** one writer of contents, in place of the two classes of the previous package.

### Fixed
- The call budget: a refusal the model can read, not an exception that ends the turn.

## [0.5.0] - 2026-11-13

### Added
- The admin page **What the assistant can do**.
- Access capabilities: roles, policies, assignments and users (off by default).
- Packages built on the OS can add steps to `masilia:ai:os:selftest`.

### Changed
- The OS no longer knows how a site is built: extension points for the packages built on it.

### Fixed
- A list that a model wraps in an object is still the list.

## [0.4.3] - 2026-11-12

### Changed
- Ibexa value objects are read through their accessors; three latent bugs fixed.

## [0.4.2] - 2026-11-12

### Fixed
- The fallback stringifier is registered; silent drops are guarded against.

## [0.4.1] - 2026-11-12

### Fixed
- Field settings are read through `getFieldSettings()`.

## [0.4.0] - 2026-11-12

### Added
- Provider API keys are encrypted at rest (`masilia:ai:encrypt-keys`, `AI_ENCRYPTION_KEY`).

## [0.3.0] - 2026-11-12

### Changed
- The settings and usage screens are rebuilt in TypeScript and React.

## [0.2.0] - 2026-11-12

### Added
- The suggestion modal is rebuilt in TypeScript and React with IDS components; suggestions are streamed as named, versioned events with keep-alive.

## [0.1.1] - 2026-11-12

### Changed
- MiMo is listed among the providers of the connection setting.

## [0.1.0] - 2026-11-12

First release: the assistant for Ibexa 5 on Neuron AI, with a provider layer, content suggestions, and an agent with an approval flow.

[Unreleased]: https://github.com/MasiliaLabs/ibexa-ai/compare/3.3.0...HEAD
[3.3.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/3.2.1...3.3.0
[3.2.1]: https://github.com/MasiliaLabs/ibexa-ai/compare/3.2.0...3.2.1
[3.2.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/3.1.0...3.2.0
[3.1.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/3.0.0...3.1.0
[3.0.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.4.4...3.0.0
[2.4.4]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.4.3...2.4.4
[2.4.3]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.4.2...2.4.3
[2.4.2]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.4.1...2.4.2
[2.4.1]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.4.0...2.4.1
[2.4.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.5...2.4.0
[2.3.5]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.4...2.3.5
[2.3.4]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.3...2.3.4
[2.3.3]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.2...2.3.3
[2.3.2]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.1...2.3.2
[2.3.1]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.3.0...2.3.1
[2.3.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.2.0...2.3.0
[2.2.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.1.0...2.2.0
[2.1.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/2.0.0...2.1.0
[2.0.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/1.0.0...2.0.0
[1.0.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.5.0...1.0.0
[0.5.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.4.3...0.5.0
[0.4.3]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.4.2...0.4.3
[0.4.2]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.4.1...0.4.2
[0.4.1]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.4.0...0.4.1
[0.4.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.3.0...0.4.0
[0.3.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.2.0...0.3.0
[0.2.0]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.1.1...0.2.0
[0.1.1]: https://github.com/MasiliaLabs/ibexa-ai/compare/0.1.0...0.1.1
[0.1.0]: https://github.com/MasiliaLabs/ibexa-ai/releases/tag/0.1.0
