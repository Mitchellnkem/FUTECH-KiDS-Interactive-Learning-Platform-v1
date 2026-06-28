# FUTECH KiDS — Interactive Learning Platform

A fun, kid-friendly learning website with educational content and interactive
mini-games. Built with plain PHP and a small amount of vanilla JavaScript and CSS.

## Features

- **Accounts** — register, log in, log out (passwords hashed with `password_hash`).
- **Learning Center** — math, science and language topics plus a featured lesson.
- **4 playable mini-games**, each saving scores for logged-in players:
  - 🔢 **Math Quiz** — multiple-choice arithmetic.
  - 🧠 **Memory Match** — flip-and-match card game.
  - 🔤 **Word Builder** — unscramble letters to spell a word.
  - 🔬 **Science Explorer** — science fact quiz.
- **Progress & profile** — real games-played / points / badges and recent
  activity pulled from the database, with achievements that unlock as you play.

## Tech stack

- PHP 8+ (PDO)
- MySQL/MariaDB (production) or SQLite (zero-config local development)
- Vanilla JavaScript & CSS (no build step)

## Quick start (local, zero config)

Requires PHP 8+ with the `pdo_sqlite` extension. By default the app uses a local
SQLite database that is created automatically on first run.

```bash
cp .env.example .env       # optional; defaults already use SQLite
php -S localhost:8000
```

Then open <http://localhost:8000>. Register an account and start playing — the
SQLite file is created at `data/futech_kids.sqlite`.

## Running with MySQL

1. Create the database and tables:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. Copy `.env.example` to `.env` and set:

   ```ini
   DB_DRIVER=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=futech_kids
   DB_USER=your_user
   DB_PASS=your_password
   ```

3. Serve the app with PHP's built-in server, Apache, or Nginx.

## Configuration

All configuration is read from environment variables (see `.env.example`):

| Variable         | Description                                       | Default                      |
| ---------------- | ------------------------------------------------- | ---------------------------- |
| `DB_DRIVER`      | `sqlite` or `mysql`                               | `sqlite`                     |
| `DB_HOST`        | MySQL host                                        | `localhost`                  |
| `DB_PORT`        | MySQL port                                        | `3306`                       |
| `DB_NAME`        | MySQL database name                               | `futech_kids`                |
| `DB_USER`        | MySQL user                                        | `root`                       |
| `DB_PASS`        | MySQL password                                    | _(empty)_                    |
| `DB_SQLITE_PATH` | SQLite file path (when `DB_DRIVER=sqlite`)        | `data/futech_kids.sqlite`    |
| `APP_DEBUG`      | Show detailed error messages (development only)   | `false`                      |

## Project structure

```
.
├── api/save-score.php        # JSON endpoint that records game scores
├── assets/css/style.css      # Styles
├── assets/js/script.js       # Site-wide JS (nav, animations)
├── assets/js/games.js        # Shared game helpers (shuffle, score saving)
├── config/                   # App config + database connection
├── database/                 # MySQL & SQLite schema files
├── games/                    # The four mini-games
├── includes/                 # Header, footer, helpers, game bootstrap
├── index.php, learning.php, games.php, profile.php
└── login.php, register.php, logout.php
```

## Security notes

- All user-supplied output is HTML-escaped (`e()` helper) to prevent XSS.
- All forms and the score API are protected with per-session CSRF tokens.
- Passwords are hashed; sessions use HttpOnly/SameSite cookies and are
  regenerated on login.
- Database queries use prepared statements throughout.
- Secrets live in `.env` (git-ignored), not in source.
