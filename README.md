# feb-rms - February Results Management System

A small, unfinished PHP + MySQL web app for managing school exam results ("FebRMS"). So far it has a database check, a first-admin installer and an admin login stub. Result entry and result search were never built.

- **Made by:** Al Mamun ([asifulmamun](https://github.com/asifulmamun))
- **When:** February 2019 (single commit on 2019-02-12)
- **Built with:** PHP, MySQL (`mysqli`), Bootstrap 3.3.7, jQuery 3.2.1, jQuery UI 1.12.1, Font Awesome 4.7.0, WOW.js

> This is a prototype. It has hardcoded credentials and SQL injection risks, so do not put it on a public server. See [docs/project-analysis.md](docs/project-analysis.md#known-issues).

## Requirements

- PHP 7 or 8 with the `mysqli` extension (checked with PHP 8.3)
- MySQL or MariaDB
- Apache, for example XAMPP, WAMP or Laragon

## Run it locally (XAMPP)

1. Install XAMPP and start **Apache** and **MySQL**.
2. Clone the repo into `htdocs` with the folder name `resultsfeb` (the app expects this name):
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/asifulmamun/feb-rms resultsfeb
   ```
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a database named `resultswkc`.
4. Open `resultsfeb/configaration/config.php` and set your DB server, user, password and database name if they differ from `localhost` / `root` / empty / `resultswkc`.
5. Open `http://localhost/resultsfeb/admin/install/` in the browser. You should see the "Data base Connected Successfully" page.
6. Click **Install Now**, fill in username, password (twice) and PIN, and press **Install**.

Note: step 6 currently fails because of wrong include paths in `admin/install/init.php` (issue 6 in the analysis). Steps 1 to 5 work.

## Run it with PHP's built-in server

```bash
mkdir -p ~/www && cd ~/www
git clone https://github.com/asifulmamun/feb-rms resultsfeb
php -S localhost:8000 -t ~/www
```

Then open `http://localhost:8000/resultsfeb/admin/install/`. You still need a running MySQL with a `resultswkc` database.

## Project layout

| Path | Purpose |
|---|---|
| `configaration/` | DB settings and connection |
| `admin/install/` | DB check and first-admin installer |
| `admin/` | Admin login check and placeholder dashboard |
| `assest/` | CSS, JS and font libraries |
| `index.php` | Test form |
| `resultsfeb.php` | Author's original notes (plain text) |

Full tree: [docs/structure.md](docs/structure.md).

## Docs

- [Project analysis](docs/project-analysis.md): status and known issues
- [Architecture](docs/architecture.md): flows, config, database
- [Docs map](docs/index.md)
- For AI agents: [AGENTS.md](AGENTS.md)
