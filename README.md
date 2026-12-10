# QuickPOS – Group 19

[![CI](https://github.com/hashirrafique/QuickPOS-19/actions/workflows/ci.yml/badge.svg)](https://github.com/hashirrafique/QuickPOS-19/actions/workflows/ci.yml)

Responsive PHP landing page for **QuickPOS**, a fictional point-of-sale product for small shops,
cafés and pharmacies. Built for the CS4002 Fundamentals of Software Project Management semester
project at FAST-NUCES CFD (Fall 2026). The page is a marketing site, not a working POS: it has six
sections, a PHP contact form with server-side validation, automated tests and a GitHub Actions pipeline.

| | |
|---|---|
| **Group ID** | 19 |
| **Members** | Muhammad Hashir (22F-3294) · Muhammad Usman Bal (22F-3445) |
| **Jira project** | QuickPOS – 19, key `QP` (https://cfd-team-mowlrqry.atlassian.net/jira/software/c/projects/QP/boards/36) |
| **Repository** | https://github.com/hashirrafique/QuickPOS-19 |

## Technologies

- **PHP 8.1+** (no framework, no Composer, no database)
- **HTML5, CSS3** (custom properties, grid, `clamp()` for fluid type) and a little **vanilla JavaScript**
- Google Fonts: Plus Jakarta Sans and Inter
- **Jira Software (Free)** for the Scrum backlog and sprints, **GitHub** for branches, PRs and reviews
- **GitHub Actions** for CI (PHP lint, unit tests, HTTP smoke test)

## Run it locally

You only need PHP 8.1 or newer.

```bash
git clone https://github.com/hashirrafique/QuickPOS-19.git
cd QuickPOS-19
php -S localhost:8000
```

Open http://localhost:8000. Try the contact form with empty fields, then with a bad email
address, then with valid data. Valid input takes you to `thank-you.php`. Nothing is emailed or
saved: the submission is simulated, as the brief asks.

## Tests

Two kinds of tests live in `tests/`:

| Command | What it checks |
|---|---|
| `php tests/run-tests.php` | 16 unit tests for `src/ContactForm.php`: empty name, invalid email, empty message, valid input accepted, plus edge cases (spaces only, Urdu names, bad plans, escaping…). Exits with code 1 if any test fails. |
| `bash tests/http-smoke.sh` | Starts `php -S`, then uses `curl` to load the page and submit the form: empty, invalid email, valid, missing CSRF token. Needs bash and curl. |

Example output:

```
$ php tests/run-tests.php
ContactFormTest.php
  PASS  empty name is rejected
  PASS  invalid email is rejected
  PASS  empty message is rejected
  PASS  valid input is accepted
  ...
16 tests, 16 passed, 0 failed.
```

## Continuous integration

`.github/workflows/ci.yml` runs on every push to `main`, `feature/**` and `bugfix/**`, and on every
pull request into `main`. It runs one job on `ubuntu-latest`:

1. check out the code and set up PHP 8.2 (`shivammathur/setup-php`)
2. `php -l` on **every** `.php` file found with `find` (any syntax error fails the job)
3. `php tests/run-tests.php` (any failed assertion fails the job)
4. `bash tests/http-smoke.sh`

Runs are visible in the [Actions tab](https://github.com/hashirrafique/QuickPOS-19/actions).

## How the contact form works

```
partials/contact.php  --POST-->  contact.php  --validates with-->  src/ContactForm.php
        ^                            |
        |  303 + errors in session   |  303 on success
        +----------------------------+------------------>  thank-you.php
```

- `src/ContactForm.php` holds only the rules, so it can be tested without a browser.
- `contact.php` checks the CSRF token and a honeypot field, validates, then redirects (Post/Redirect/Get).
- On errors the form shows a summary at the top and a message under each field, and keeps what you typed.

## Project structure

```
index.php              landing page; includes one partial per section
contact.php            form handler (POST only)
thank-you.php          shown after a valid submission
src/ContactForm.php    validation rules (pure PHP, unit tested)
includes/              shared <head>, helpers (e(), CSRF, flash) and session bootstrap
partials/              header, hero, features, pricing, contact, footer
assets/css/            base.css (design tokens) + one stylesheet per section
assets/js/             mobile menu, plan preselect, error-summary focus
tests/                 run-tests.php, ContactFormTest.php, http-smoke.sh
.github/workflows/     ci.yml
```

## Team workflow

- Every change starts from a Jira issue, e.g. `QP-19`.
- Branch names carry the key: `feature/QP-19-...`, `bugfix/QP-40-...`.
- Commit messages start with the key: `QP-19: Validate email format...`.
- Changes reach `main` only through a pull request that the other member reviews, with CI green.

| Member | Main work |
|---|---|
| Muhammad Hashir (22F-3294) | Repo and Jira setup, CI workflow, header and mobile menu, features, contact form, PHP validation, tests, responsive QA and bug fixes, README |
| Muhammad Usman Bal (22F-3445) | Hero section and POS mockup, pricing section and plan preselect, footer, reviews of the other member's pull requests |
