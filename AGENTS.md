# feb-rms - agent guide

feb-rms (February Results Management System, "FebRMS") is an early, unfinished plain PHP + MySQL prototype of a school results management system. It was written by Al Mamun in February 2019 and has a single commit. Only the database check and the first-admin installer are built; the results features are not.

## Stack

- Plain PHP (no framework, no Composer), `mysqli`, MySQL / MariaDB
- Apache (XAMPP / WAMP style local server)
- Bootstrap 3.3.7, jQuery 3.2.1, jQuery UI 1.12.1, Font Awesome 4.7.0, WOW.js (all vendored in `assest/`)

## Hard rules

1. Do not change app code unless a task asks for it. Docs-only changes are the default.
2. Never print or copy credentials found in the code (see "Known issues" in [docs/project-analysis.md](docs/project-analysis.md)). Refer to them by file and line only.
3. Keep folder names as they are (`assest/`, `configaration/`, `failled*.php`). Paths across the app depend on these spellings.
4. The app expects to be served at `/resultsfeb` (see `feb_sitepath()` in `configaration/config.php`). Keep that in mind for any URL.
5. Code comments and technical docs in English.

## Commands

| Task | Command |
|---|---|
| Syntax check all PHP | `find . -name '*.php' -not -path './.git/*' -exec php -l {} \;` |
| Quick local server | `php -S localhost:8000 -t ..` from inside the repo, then open `http://localhost:8000/resultsfeb/` (folder must be named `resultsfeb`) |

There are no tests and no build step.

## Where things are

- Entry: `index.php` (test form, posts to a missing `signup.php`)
- Config: `configaration/config.php` (DB variables, `feb_sitepath()`), `configaration/connect.php` (mysqli connection)
- Installer: `admin/install/` (`index.php` checks DB, `success.php` / `failled.php`, `install.php` form, `install-proccess.php` creates the `admin` table)
- Admin: `admin/admin.php` (login check), `admin/dashboard.php` (placeholder)
- Assets: `assest/css`, `assest/js`, `assest/fonts`
- Author's own structure notes: `resultsfeb.php` (a text file, not PHP code)

## Docs and workflow

- Map of docs: [docs/index.md](docs/index.md)
- Analysis: [docs/project-analysis.md](docs/project-analysis.md)
- Architecture: [docs/architecture.md](docs/architecture.md)
- Full file structure: [docs/structure.md](docs/structure.md)
- Plans: `docs/plans/` ([index](docs/plans/index.md))
- Tasks: [docs/tasks/index.md](docs/tasks/index.md) (open a task file only from the index)
- Logs: [docs/logs/index.md](docs/logs/index.md) (do not read logs unless the index points you to one)
- Skills: `skills/<name>/SKILL.md`

| Skill | Use when |
|---|---|
| [task-log-manage](skills/task-log-manage/SKILL.md) | Starting, updating or finishing a task, or writing a log |
