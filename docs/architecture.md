# Architecture

## Shape

No framework, no router. Every `.php` file is its own page, reached by its path under the install folder. The app expects that folder to be `resultsfeb` (`feb_sitepath()` in `configaration/config.php` returns `http://localhost/resultsfeb`).

```
browser -> Apache -> /resultsfeb/<file>.php -> include config/connect -> mysqli -> MySQL (resultswkc)
```

## Config

`configaration/config.php` holds four variables (`$serverName`, `$databaseUserName`, `$databasePassword`, `$databaseName`, default `localhost` / `root` / empty / `resultswkc`) and `feb_sitepath()`.

Two connection files build `$conn` from them:

- `configaration/connect.php` - used by `admin/admin.php`
- `admin/install/super-connect.php` - used by the installer, loaded through the paths in `admin/install/init.php`

## Install flow

```
admin/install/index.php
  -> connects with config.php
  -> OK:   success.php  (progress bar, "Install Now")  -> install.php
  -> fail: failled.php  (progress bar, help text)

install.php  (form: username, password x2, PIN; validated by install-js.php)
  -> POST install-proccess.php
       1. CREATE TABLE admin (useridmainadmin, usernamemainadmin, passwordmainadmin, pinmainadmin)
       2. INSERT first admin, password as MD5
       3. ALTER TABLE admin ADD permission
       4. UPDATE row 1 SET permission = 'mainAdmin'
       Any failure after step 1 drops the table.
```

`header.php` and `footer.php` wrap the installer pages. `footer.php` picks the page's script (`success-js.php`, `failled-js.php`, `install-js.php`) from `$page_name`.

## Admin flow

`admin/admin.php` starts a session, queries `admin` for a fixed user (see Known issues), stores username, password, PIN and role in `$_SESSION`, and redirects to `dashboard.php`. `dashboard.php` is a placeholder. `admin/index.php` only echoes text.

## Database

One table so far, created by the installer:

| Column | Type | Notes |
|---|---|---|
| `useridmainadmin` | INT(1) AUTO_INCREMENT, PK | |
| `usernamemainadmin` | VARCHAR(50) | |
| `passwordmainadmin` | VARCHAR(200) | MD5 |
| `pinmainadmin` | INT(4) | stored plain |
| `permission` | VARCHAR(20) | added after insert, `mainAdmin` for row 1 |

## Front end

Bootstrap 3 grid and components, Font Awesome icons, jQuery for the fade and slide effects on the result pages, plain JS for the progress bars and form checks. `assest/css/style.css` and `admin/style.css` hold small helper classes (`feb_*`).
