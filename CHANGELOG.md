# Changelog

## 1.10.12 — 2026-12-23

### Changed

- Simplify German catalogue and search labels, break up long agent prompts and use British English spelling.

## 1.10.11 — 2026-12-20

### Fixed

- On skill detail pages, Markdown checkboxes replace the bullet and align with the first line of text. Wrapped lines start under the text, and ordinary list items keep their markers.

## 1.10.10 — 2026-12-20

### Changed

- Refreshed the catalogue from typo3-skills `6df3224`. Six skills have new last-change dates, including `typo3-security` and `typo3-upgrade-run`. The catalogue now counts 97 evaluation cases for `typo3-upgrade-run` and 10 for `typo3-upgrade-baseline`.

## 1.10.9 — 2026-12-19

### Changed

- The skill catalogue's last-change dates follow typo3-skills e01ccc0, which credits every skill's author and the work it adapts. Owners, origins, upstreams and licences are unchanged.

## 1.10.8 — 2026-12-19

### Changed

- The skill catalogue names the **TYPO3 Association** as the publisher of the seven writing skills adapted from the TYPO3 Content and Marketing Guide, and links each prompt in the guide repository. The facts follow typo3-skills dcfa6ca.

## 1.10.7 — 2026-12-19

### Changed

- The skill catalogue names **Lufox** as the publisher of the 16 skills vendored from Lufox Digital GmbH, formerly Netresearch DTT GmbH, and links their upstream repositories at `github.com/lufox-digital`. Eval counts and last-change dates follow typo3-skills 5e8c107, which re-synced those skills.

## 1.10.6 — 2026-12-19

### Added

- A **Writing and editing** topic groups the eight TYPO3 writing skills, including seven workflows adapted from Mathias Bolt Lesniak's AI-assisted writing guide and the Desiderio authoring skill. The topic is translated into German, Hungarian and Chinese. The catalogue now covers 69 skills in 13 groups.

## 1.10.5 — 2026-12-13

### Fixed

- Follow Markdown links to sections within the same skill, including numbered headings and repeated titles.
- Markdown checkboxes now take their accessible name from the task text. Each nested task has its own name.
- Keyboard users can scroll wide tables and code samples on skill pages. Focusing a control in a collapsed guide opens the guide so the focus stays visible.

## 1.10.4 — 2026-12-09

### Added

- Chinese (`zh`) and Hungarian (`hu`) translations for all 130 units of the skills search and topic catalog (`zh/hu.search.xlf`, `zh/hu.catalog.xlf`).

### Fixed

- Skill search matches two-character Chinese words and marks untranslated skill texts as English; every skill catalog entry requires a group.
- Updated licence, CC-BY-4.0 documentation licence, third-party notices, and non-Packagist installation instructions.

## 1.10.3 — 2026-12-05

### Changed

- nr-llm has no upper limit at all: the constraint is
  `^0.34 || ^0.35 || ^0.41.3 || >=0.51.1` (1.10.2 stopped below 2.0).
  Composer installs every later nr-llm, a 2.x included, without a Skillflow
  release; nothing in Skillflow's code changed. Tested up to 0.55.2.
- CI: `composer validate --strict --no-check-all`. The check for loose
  constraints is off because the open nr-llm constraint is intended;
  `--strict` still fails on every other warning.
- CI: the tooling contracts no longer name the two rule sets Rector 2.9.3
  removed (`SetList::NAMING`, `SetList::EARLY_RETURN`).

## 1.10.2 — 2026-12-05

### Changed

- nr-llm has no upper limit below 2.0 any more: the constraint is
  `^0.34 || ^0.35 || ^0.41.3 || >=0.51.1 <2.0`, so a new nr-llm release no
  longer waits for a Skillflow release. The price: a later nr-llm that changes
  something Skillflow uses is installed without Composer objecting. Tested up
  to 0.55.2, with no code changes needed: every nr-llm class Skillflow uses,
  the skill table and nr-llm's backend routes and icons are unchanged from
  0.51.1 to 0.55.2. PHPStan, Rector, Fractor, the unit tests and the
  functional tests pass against nr-llm 0.55.2 on TYPO3 14.3.12, and the unit
  and functional tests also against 0.52.1, 0.53.0 and 0.54.0. CI adds nr-llm
  0.55 on PHP 8.4 and 8.5.

## 1.10.1 — 2026-11-20

### Changed

- Allow nr-llm 0.51.1 alongside 0.34, 0.35 and 0.41. The functional tests
  run against 0.51 as well.

### Fixed

- From nr-llm 0.43.2 on, a model that uses its whole output limit before it
  answers raises `OutputBudgetExhaustedException` instead of returning an
  empty text. The nr-llm runner now fails such a run with a message that
  names the output budget, Skillflow's `maxTokens` setting and the nr_llm
  configuration whose "Max Tokens" to raise.

## 1.10.0 — 2026-11-08

### Added

- Skills search on the pages of the new site settings `skillflow.search.pages`
  (site theme) and `skillflow.search.typo3Pages` (typo3.org look): results
  while typing from two characters (debounced, cancelled, query in the URL,
  back/forward), `/` and type-anywhere, Esc, arrow keys and Enter, marked
  matches, the matching part of SKILL.md, a count in a polite live region,
  an empty state with spelling suggestions and topics, topics with counts,
  publisher/audience/maintenance/kind/licence filters and the orders best
  match, name, recently updated and superfeatures first; filters, topics and
  paging load in place. Works as plain Solr search without JavaScript.
- Packs: every topic installs with one line; an agent switch writes the
  commands for Claude Code, Codex, Cursor, Gemini CLI or Windsurf.
- Skill catalogues (`Resources/Private/Catalog/*.yaml`, site setting
  `skillflow.catalogs`): topics, showcase skills, audiences, publishers,
  maintained or vendored, evals and last change per skill, indexed into Solr
  fields; the catalogue of github.com/dirnbauer/typo3-skills ships with it,
  refreshed by `Build/Scripts/refresh-skill-catalog.php`.
- typo3.org look: Source Sans 3 (self-hosted, SIL OFL 1.1), Stage Orange and
  Petrol, 1rem cards with layered shadows, colours adjusted to WCAG 2.2 AA.
- Skill detail: Command and Prompt install tabs, how to call the skill per
  agent, SKILL.md with "Show more", facts (topic, publisher, maintenance,
  kind, audience, version, licence, evals, last change, source, upstream),
  copy buttons, related skills of the topic, links to the source and to
  suggest an improvement.
- Labels in English, German, Chinese and Hungarian.

### Changed

- The set's facets, sorting and templates apply to the skills search pages
  only; a general site search keeps its own. List the set after the sets that
  bring EXT:solr's default TypoScript.
- `skillflow.detailPage` site setting for result links (the constant still
  works); result URLs carry no `L` parameter.
- The licence facet writes split licensing as `MIT AND CC-BY-SA-4.0`.
- Best match lifts the superfeature skills a little (`skillSuperfeature_intS:1^4`).
- Install commands wrap instead of scrolling sideways.

### Removed

- The TER look (`Resources/Private/SolrTer/`, `skills-ter.css`) with its
  Bootstrap and Font Awesome from a CDN, and the global `Search/Results.html`
  and `Result/Document.html` overrides.

## 1.9.5 — 2026-10-24

### Changed

- Give local analysis/test processes a bounded 1 GiB PHP memory limit and run Fractor with a cold cache.
- Pin the existing Solr 10.0.0 development image to its verified registry digest.
- Refresh compatible Composer development tools and dependency audit coverage.
- Test the current nr_llm 0.41 line alongside the retained 0.34 and 0.35 lines.
- Pin current CI action releases and patched MariaDB images; require PHP 8.4 and 8.5 checks.

## [1.9.4] - 2026-10-23

### Changed

- Update Fractor to 1.1 and maintain its complete RuleDocGenerator 11.2.0
  compatibility contracts under `Build/Tooling`, with the original MIT license.
  This development-only package preserves the existing public namespace and API
  while replacing the abandoned upstream dependency with source owned by this
  repository. It adds no site runtime dependency.
- Keep Composer audit enabled and run a cold Fractor dry-run in CI. Add
  behavioral and public API compatibility checks for the contracts on PHP 8.1
  through 8.5. Retain their source, license and package metadata in dist archives
  so the committed local path repository resolves there too.

## [1.9.3] - 2026-10-23

### Changed

- Allow nr-llm 0.41.3 alongside the previously supported releases.
- Declare the Install Tool package explicitly for the functional test runtime.

## 1.9.2 — 2026-10-04

### Fixed

- Search results no longer print the skill file's storage path
  (`2:skills/<name>/SKILL.md`) under the title.
- The typo3.org-style results show the skill's description instead of the
  start of its raw Markdown body, name the source as "by …" in English and
  German, and leave out the free-text license note and empty card footers.
- Facet values are readable: the allowed-tool facet lists tool names
  (`Bash(gh:*)` and `Bash(php:*)` are both Bash, fragments of a rule that
  nr_llm split at a space are dropped) and the license facet lists the
  license expression without its explanatory note. Reindex the catalogue to
  see them.
- A results page without facets has no empty filter column: the
  typo3.org-style results then use the full width, three cards per row, and
  the default results leave out the empty filter block.
- On pages that also load a Tailwind build, the typo3.org-style filter
  sidebar is visible again; Tailwind's `collapse` utility hid it.

## 1.9.1 — 2026-09-24

### Changed

- Backend icons redrawn in the TYPO3 v14 style.

## 1.9.0 — 2026-09-23

### Fixed

- Relative links in a skill body (`references/full-guide.md`,
  `../typo3-structured-data/SKILL.md`, `assets/diagram.png`) resolved below
  the detail page's URL and answered 404. A link to another active skill now
  opens its detail page; any other file opens in the skill's source
  repository (GitHub or GitLab) at the revision the body was synchronised
  from. Paths that leave the repository, and files of sources on other hosts,
  keep their text and lose the link.

### Added

- `<sf:markdown links="…">` and `MarkdownRenderer::toHtml($markdown,
  $headingOffset, $links)` take a `RelativeLinkResolverInterface` that
  rewrites relative links and images. `SkillDocumentLinkResolver` implements
  it for skill bodies; the detail controller assigns one as `{links}`.
- `SkillFinder::findSource()`, `::findAvailableSkillUidsByPath()` and
  `::repositoryPath()`.

## 1.8.1 — 2026-09-23

### Fixed

- The skill detail page has exactly one `<h1>`, the skill title. The Markdown
  body is rendered one level lower (`# Title` → `<h2>`, `##` → `<h3>`, capped
  at `<h6>`); its stylesheet sizes the shifted levels as before.
- Themes that print the page title as an `<h1>` can step aside on skill
  detail pages: `ext_localconf.php` adds an entry to the TypoScript registry
  `lib.pageHeadingOwnedByContent` on every page holding a `skillflow_skilldetail`
  element (read by Desiderio 4.4; no dependency on any theme).
- The backend run report renders the Markdown output from `<h3>` on, below the
  module `<h1>` and the "Report" `<h2>`.

### Added

- `<sf:markdown headingOffset="1">` and `MarkdownRenderer::toHtml($markdown,
  $headingOffset)` move every heading down by the offset (default 0).

## 1.8.0 — 2026-09-23

### Added

- **Abilities contract.** Skills declare the typo3-abilities they need in
  their SKILL.md front matter (`abilities: [news/list, solr/index-queue]`).
  `skillflow:skills:sync` stores the list in
  `tx_nrllm_skill.tx_skillflow_abilities` (read-only on the skill record's
  new "Skillflow abilities" tab); skills synchronized elsewhere are read from
  their front matter.
- The Claude CLI runner derives `--allowedTools` from the declared abilities:
  `mcp__<server>__` plus `AbilityDefinition::mcpToolName()`, for every ability
  the registry knows and exposes to MCP, added to the skill's own
  `allowed-tools`. `allowed-tools: []` still switches the built-in tools off
  but keeps the abilities. New setting `abilitiesMcpServer` (default `typo3`)
  names the server in `mcpConfigJson`.
- `skillflow:skills:check` (alias `skillflow:check`) reports
  `ability_missing` (not registered, or typo3-abilities not active) and
  `ability_denied` (site policy, review required, not exposed to MCP, or a
  scope the running backend user lacks); `--as-user`, `--enabled`, `--json`;
  exit code 1 on findings.
- The Skills module lists the abilities of the page's skills with their
  status for the logged-in user; a run report lists its skill's abilities;
  the skill detail plugin lists the declared abilities.
- typo3-abilities is optional: `SkillAbilityResolver` takes its registry,
  policy and scope services as nullable constructor arguments. Functional
  tests boot with and without the extension (installed but not active).

### Changed

- Default model `claude-sonnet-4-6` → `claude-sonnet-5` (Anthropic runner).
  A configured model is kept.
- Reports name their skill instead of `#<uid>`: the title links to the nr_llm
  skill record for users who may edit it, and a run whose skill was deleted
  shows "Deleted skill" with the name and identifier it ran under. Runs store
  both (`tx_skillflow_run.skill_name`, `skill_identifier`) from now on;
  older runs of a deleted skill show their uid.
- `ClaudeCliRunner` receives `SkillAbilityResolver` (autowired);
  `ClaudeCliRunner::buildCommand()` and `::allowedTools()` build the CLI
  invocation.
- Development: `webconsulting/typo3-abilities` ^1.3 as dev dependency and
  suggestion.

### Upgrade

- Run `vendor/bin/typo3 extension:setup -e skillflow` for the new columns,
  then `skillflow:skills:sync --all` once to store existing declarations.

## 1.7.0 — 2026-09-23

### Added

- The Skills module is a native TYPO3 v14 module: page breadcrumb, automatic
  reload and bookmark buttons, a link to nr_llm's skill sources for
  administrators, `f:be.infobox` notices and an empty state. The run form
  groups the skills into those assigned to the page, to the current backend
  user and all others; a progress note (announced to screen readers) marks
  a running skill and ignores repeated clicks.
- Runs redirect after the `POST` (a reload never repeats a run); a single run
  opens its report.
- Reports list per page (the page and its content elements) or for all pages,
  paginated, with colour-coded status, verdict, score, engine and the target
  record's icon and title.
- The report view renders the output as Markdown (raw HTML escaped, unsafe
  links removed) and keeps the plain text and the structured engine result
  one click away; workspace and stage are shown by name.
- All module, TCA, plugin and catalogue labels in English and German
  (XLIFF, two-space indentation); module labels use the v14
  `skillflow.modules.skills` translation domain.
- The skill detail plugin sets the page title and meta description from the
  skill (core `recordTitle` provider). Its default template shows category,
  source, tags, the skill ID with a copy button, license, version and allowed
  tools, with a small stylesheet that follows the site's theme tokens in light
  and dark mode.
- Translated facet and sorting labels in the `webconsulting/skillflow-solr`
  set and in the search templates.
- `RunStatus` enum, `SkillRunResult::$runUid`, `SkillRunResult::blocked()`,
  `::failed()` and `::runStatus()`.

### Changed

- The Anthropic runner uses the current MCP connector beta
  (`mcp-client-2025-11-20`) and derives the required `mcp_toolset` entries;
  tool allowlists written for the retired 2025-04-04 format are translated.
- The extension configuration is read once into the typed `ExtensionSettings`
  service (with a `RunnerMode` enum) instead of in every runner.
- PHP 8.4 idioms: readonly service classes, typed class constants,
  `#[\Override]`, `new` without parentheses; the backend controller registers
  through `#[AsController]`.
- Development dependencies: PHPUnit 11.5 → 13.3, testing-framework 9.6 → 9.7,
  PHPStan 2.1 → 2.2, phpstan-typo3 3.0 → 3.1, typo3-rector 3.14 → 3.16,
  php-cs-fixer 3.0 → 3.95; `symfony/process` constrained to `^7.4` as TYPO3
  itself requires. Rector now also checks the PHP 8.4 level set; Fractor
  keeps XLIFF at two-space indentation.
- CI runs PHP 8.5 as a required leg and the functional suite against both
  supported nr_llm lines (0.34, 0.35).

### Fixed

- `<sf:markdown>` received HTML-escaped Markdown, so code examples showed
  `&lt;Type&gt;` and `>` quotes became paragraphs on skill detail pages.
- The runner column no longer shows the placeholder `none` for runs that never
  reached a runner.

### Removed

- `Resources/Private/Language/locallang_mod.xlf` (replaced by
  `Modules/skills.xlf`).

## 1.6.3 — 2026-09-20

### Fixed

- The Solr results template no longer prints a hardcoded English "Skills"
  heading. It is registered at `templateRootPaths.200` and so applies to every
  site that resolves the `webconsulting/skillflow-solr` set, including sites
  that reach it only through an optional dependency — which gave those sites a
  second top-level heading, in the wrong language and about the wrong subject.
  The page title supplies the heading instead, and the results region keeps its
  own screen-reader one.

## 1.6.1 — 2026-09-13

### Fixed

- `skillflow:solr:index` no longer fails a multi-site run because some sites
  do not index skills. A site can be Solr-enabled for its own content without
  the `webconsulting/skillflow-solr` site set; those sites are skipped and
  listed instead of raising an error, and the exit code now reflects only the
  sites that actually index skills. An explicitly requested `--site` without
  the set still fails, as does a run in which no site indexes skills at all.

## 1.6.0 — 2026-09-12

### Added

- `skillflow:skills:sync <source>|--all` runs nr_llm's `SkillSyncService` for
  one source (uid or title) or every enabled source and prints the sync
  status with the created / updated / disabled-on-change / orphaned /
  injection-blocked counts. Exit code 1 when a source is unknown or disabled,
  ends in status `error` or is locked by a running sync. nr_llm 0.34 ships no
  CLI for this.
- `skillflow:skills:enable [--source=<uid|title>] [--all] <skills…>` enables
  reviewed skills the way nr_llm's backend toggle does: Extbase update,
  `persistAll()` and an append-only `enabled` row in `tx_nrllm_skill_audit`.
  Orphaned skills are refused (exit code 1 with an explicit list, skipped with
  `--all`). Skills may be given as uid, `<source uid>:<path>` identifier, the
  path alone with `--source`, or a unique name.
- `skillflow:skills:list [--source] [--enabled]` tabulates uid, identifier,
  name, source, enabled, support badge and orphaned state.
- `SkillAdministrationService` as the single place Skillflow touches nr_llm's
  skill API; functional tests run the commands end to end with a fixture
  extension that aliases `GitHubClientInterface` to an in-memory fake.

### Changed

- Requires TYPO3 14.3.7+ (TYPO3-CORE-SA-2026-022), PHP 8.4+, nr_llm 0.34.x,
  EXT:solr 14.0.1+ and CommonMark 2.10+.
- Complete nr_llm ownership of skills: the duplicate import, attachment,
  review and quarantine implementations and their commands/events
  (`skillflow:sync`, `skillflow:import-rules`, `skillflow:check`,
  `AfterSkillsSyncedEvent`) are gone; Skillflow keeps assignments and runs.
- Workflow and detail screens repaired; hidden, disabled and orphaned skills
  are blocked through every execution path.
- Backend page/web-mount and report access enforced; reviews only auto-run
  after successful workspace stage transitions.
- Solr indexing scoped to skills, root records included, incomplete batches
  reported; TYPO3's Schema API and Solr's own search translations are used.
- Flue-era wording removed from the engine seam (`ContextAwareSkillRunnerInterface`,
  `skillflow:run --engine`, `SkillRunResult::externalRef`, `defaultEngine`);
  the seam and the `defaultEngine`/`engineFallback` settings are unchanged.
- Quality baseline: PHPStan level 8 (phpstan-typo3 + phpstan-phpunit, no
  baseline) over `Classes`, `Configuration` and `Tests`; php-cs-fixer with the
  TYPO3 ruleset; PHPUnit configs in `Build/phpunit/`; a single CI workflow
  (`ci.yml`: lint, cgl, phpstan + audit, unit on PHP 8.4 and 8.5 as allowed
  failure, functional on MariaDB 10.11).
- Documentation is a TYPO3 RST manual under `Documentation/` (`guides.xml`);
  the README is condensed to install, configure, use and develop.

### nr_llm coupling (pinned to `^0.34`, verified against v0.34.0)

- Public API used: `Service\Skill\SkillSyncService` (`final`, `sync()`),
  `Service\Skill\SkillAuditService`, `Domain\ValueObject\SyncResult`,
  `Domain\Enum\{SyncStatus,SkillAuditEvent}`, `Domain\Model\{Skill,SkillSource}`.
- `@internal` API used (ADR-127): `Domain\Repository\SkillRepository` and
  `Domain\Repository\SkillSourceRepository`, limited to the base Extbase
  methods (`findAll`, `findByUid`, `update`) and `findBySource()`. Both are
  confined to `SkillAdministrationService`.

## 1.5.0 and earlier

See the Git history; no changelog was kept before 1.6.0.
