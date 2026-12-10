# QuickPOS Landing Page

Semester project for **CS4002 Fundamentals of Software Project Management** (BCS-9C, Fall 2026), FAST-NUCES Chiniot-Faisalabad Campus.

## Purpose

A responsive marketing landing page for **QuickPOS**, a fictional point-of-sale product. It is a landing page only, not a POS application. The project is managed with Scrum in Jira, built through reviewed pull requests on GitHub and checked by a GitHub Actions CI pipeline.

## Group

| Member | Roll number |
|---|---|
| Sheharyar Shafique | 21F-9649 |
| Shaheryar | 21F-9648 |

Group ID: `21F-9649_21F-9648`

## Technologies

- PHP 8.2 (no framework, no database)
- HTML5, CSS3 (custom styles, no template), a small amount of JavaScript
- GitHub Actions for CI
- Jira Software (Scrum) for planning

## Project structure

```
index.php                  Landing page; includes each section from partials/
contact.php                Contact form handler (POST only)
thank-you.php              Shown after a valid submission
partials/                  One file per section: header, hero, features, pricing, contact, footer
src/ContactValidator.php   Validation logic, shared by contact.php and the tests
assets/css/base.css        Design tokens, typography, buttons
assets/css/sections/       One stylesheet per section
assets/js/nav.js           Mobile menu toggle
tests/                     Automated tests (plain PHP)
.github/workflows/ci.yml   CI pipeline
```

## Run locally

You need PHP 8.1 or newer. On Windows, XAMPP's PHP works (`C:\xampp\php\php.exe`).

```bash
git clone https://github.com/sheharyar-shafique/SPM-final-project.git
cd SPM-final-project
php -S localhost:8000
```

Then open <http://localhost:8000>. No database, email server or login is needed.

## Contact form

The form posts to `contact.php`, which validates the input on the server:

| Field | Rules |
|---|---|
| Name | Required, 2 to 80 characters |
| Email | Required, must be a valid email format |
| Message | Required, 10 to 2000 characters |

- Invalid input returns to the form with a message under each field and keeps what was typed.
- Valid input redirects to `thank-you.php`. The submission is simulated: nothing is emailed or stored.

## Tests

The tests are plain PHP scripts in `tests/`. Run them from the project root:

```bash
php tests/ContactValidatorTest.php
```

Each check prints `PASS` or `FAIL`. The script exits with code 1 if any check fails.

To lint all PHP files the way CI does:

```bash
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
```

## Continuous integration

`.github/workflows/ci.yml` runs on every push to `main`, `feature/**` and `bugfix/**` branches, and on every pull request targeting `main`. It:

1. checks out the code and sets up PHP 8.2 on `ubuntu-latest`,
2. runs `php -l` on every `.php` file and fails on any syntax error,
3. runs every `tests/*Test.php` file and fails if any assertion fails.

Results are in the repository's **Actions** tab.

## Workflow

- Each change is made on a branch named after its Jira issue, for example `feature/POS-15-contact-form`.
- Commit messages and pull request titles start with the Jira key, for example `POS-15: Add server-side email validation`.
- Every pull request is reviewed by the other group member and must pass CI before it is merged into `main`.
