# QuickPOS – Group 19

Responsive PHP landing page for **QuickPOS**, a fictional point-of-sale product for small shops.
CS4002 Fundamentals of Software Project Management, semester project, FAST-NUCES CFD (Fall 2026).

| | |
|---|---|
| **Group ID** | 19 |
| **Members** | Muhammad Hashir (22F-3294), Muhammad Usman Bal (22F-3445) |
| **Jira** | QuickPOS – 19 (key `QP`) |
| **Repository** | https://github.com/hashirrafique/QuickPOS-19 |

## Run it locally

You only need PHP 8.1 or newer. There is no database and no Composer step.

```bash
git clone https://github.com/hashirrafique/QuickPOS-19.git
cd QuickPOS-19
php -S localhost:8000
```

Then open http://localhost:8000.

## Project structure

```
index.php          landing page, includes one partial per section
includes/          shared <head>, helpers and session bootstrap
partials/          header, hero, features, pricing, contact, footer
assets/css/        base.css plus one stylesheet per section
assets/js/         small progressive-enhancement scripts
```

## Workflow

* Every change starts from a Jira issue, e.g. `QP-11`.
* Branch names carry the key: `feature/QP-11-header-navigation`, `bugfix/QP-40-...`.
* Commit messages start with the key: `QP-11: Add sticky header`.
* Work reaches `main` only through a pull request reviewed by the other member.
