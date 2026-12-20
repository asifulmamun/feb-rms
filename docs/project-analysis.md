# Project analysis

## What it is

feb-rms is the "February Results Management System" (FebRMS): a plain PHP + MySQL web app meant to store and publish school exam results (the test form in `index.php` takes a class roll and marks for Bangla and English). The installer text points to a Facebook page and group named `febrms` and to a GitHub repo `February-Results-Management-System-febrms`.

## History

| Item | Value |
|---|---|
| Author | Al Mamun (asifulmamun) |
| Commits | 1 ("Initial commit") |
| Date | 2019-02-12, 18:06 (UTC+06:00) |
| Branches | `master` only |

## Status

An early prototype. What exists:

- Database connection check with animated success / failure pages (`admin/install/`)
- First-admin install form with client-side validation and a script that creates the `admin` table and the first `mainAdmin` user
- A login check (`admin/admin.php`) and a placeholder dashboard

What does not exist yet: student and result tables, result entry, result search for students, `signup.php`, `documentation.php` content (empty file), `admin/install/template-part/`, `assest/images/`.

## Stack

Plain PHP (runs under PHP 8.3, `php -l` passes on every file), `mysqli`, MySQL, Apache. Front end: Bootstrap 3.3.7, jQuery 3.2.1, jQuery UI 1.12.1, Font Awesome 4.7.0, Animate.css, WOW.js, all committed in `assest/`.

## Known issues

Recorded only. No code was changed.

1. **Credentials in code.** `admin/admin.php` lines 5 to 7 hardcode an admin username, password and PIN, and log in with them for every visitor. Treat them as exposed; change them anywhere they are still used. Values are not repeated in these docs.
2. **SQL injection.** `admin/install/install-proccess.php` and `admin/admin.php` put request values straight into SQL strings.
3. **Weak hashing.** Passwords are stored as `MD5()`.
4. **Secrets echoed.** `install-proccess.php` prints the submitted username, password and PIN to the page.
5. **PIN mismatch.** The installer stores the PIN as a plain `INT(4)`, but `admin/admin.php` compares it with `MD5(pin)`, so the login query can never match.
6. **Broken include paths.** `admin/install/init.php` sets `$config = '/../../configaration/config.php'` and `$conn2 = '/super-connect.php'`. These are absolute paths from the filesystem root, so `install-proccess.php` cannot load the connection and the install step fails. They likely need `__DIR__ .` in front.
7. **Hardcoded DB name.** The `CREATE TABLE` in `install-proccess.php` names the database `resultswkc` directly instead of using `$databaseName`.
8. **Missing page.** `index.php` posts to `signup.php`, which is not in the repo.
9. **Debug output.** `configaration/connect.php` and `super-connect.php` echo "Connected In Connect.php" on every include, and `connect.php` sends a `header()` after output on failure.
10. **No access control.** `admin/dashboard.php` does not check the session.
11. **Duplicate id.** `admin/install/failled.php` uses `id="failledbar"` twice.

## Fixes (2026-12-20)

- 1: hardcoded admin username, password and PIN removed. `admin/admin.php` is now a login form that checks the `admin` table.
- 2: all queries with user input use prepared statements.
- 3, 5: password and PIN are stored with `password_hash()` and checked with `password_verify()`, so the PIN now matches.
- 4: the installer no longer prints the submitted values; it only says what failed.
- 6: `init.php` and `super-connect.php` use `__DIR__` paths, so Install works.
- 7: `CREATE TABLE IF NOT EXISTS admin` runs on the database from `config.php`, with the `permission` column and a unique username; a second install is refused.
- 9: connection files no longer echo debug text; on failure they stop with a 500 and a short message.
- 10: `dashboard.php` redirects to the login page unless a main admin is logged in. The session no longer holds the password or PIN.
- 11: second progress bar id renamed to `failledbar2`.
- `index.php`: `session_start()` moved before output and the username is escaped.

Still open: 8, `signup.php` does not exist. An old `admin` table made by the earlier installer (MD5 hashes, INT PIN) must be dropped and installed again.
