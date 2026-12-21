# CampusFind

**Lost it? Found it? Let's reconnect.**

Takoradi Technical University's campus lost and found project for the Agile Methodologies assignment. Our objectives are to make reports searchable, protect ownership evidence and track each handover.

[GitHub repository](https://github.com/Jheneral-77/CampusFind) · Live website URL pending

## Phase 1

Implemented shared PHP layout, responsive styles, temporary status page, security helpers, PDO connection and MySQL schema. All user workflows below are planned.

|Member|Branch|Planned work and reserved routes|
|---|---|---|
|1|feature/authentication|Registration, login, logout and sessions under /auth/register.php, /auth/login.php and /auth/logout.php|
|2|feature/dashboard|Replace temporary /index.php, build /dashboard/index.php, /dashboard/search.php?q=&category=&item_type= and /dashboard/item.php?id= for browsing, filtering and details|
|3|feature/lost-items|Reports, images and personal management under /lost/create.php, /lost/mine.php and /lost/edit.php?id=|
|4|feature/found-items|Reports, images and personal management under /found/create.php, /found/mine.php and /found/edit.php?id=|
|5|feature/claims-admin|Ownership requests at /claims/create.php?item_id=, admin queue at /admin/index.php and decisions and returns via /admin/review.php and /admin/return.php|

## Group members

1. [Full Name] – [Index Number]
2. [Full Name] – [Index Number]
3. [Full Name] – [Index Number]
4. [Full Name] – [Index Number]
5. [Full Name] – [Index Number]

## Stack and layout

HTML5, CSS3, JavaScript, Bootstrap 5, PHP 8+, PDO, MySQL, Git and GitHub.

- public/ is the only web root. It holds assets, the status page and reserved modules.
- includes/ provides shared templates and helpers.
- config/ contains the connection template and ignored local settings.
- database/ contains the [schema](docs/DATABASE.md).
- storage/uploads/ holds private files outside the web root.
- docs/ holds team guides and [module contracts](docs/MODULE_CONTRACTS.md).

## Getting started

Clone with `git clone https://github.com/Jheneral-77/CampusFind.git` after the foundation is published. Follow [Windows setup](docs/SETUP.md) to copy the example configuration, import database/schema.sql with the MySQL client, configure the application account and run `php -S 127.0.0.1:8000 -t public`.

## Team workflow

Use [three proposed Scrum sprints](docs/SCRUM.md). Select GitHub issues at planning, update the board daily and review tested work each sprint. Each member branches from updated main, commits and pushes their own work, requests review and deploys their own approved feature. See [contributing](docs/CONTRIBUTING.md).

For deployment verify hosting support, point the domain to public/, provision MySQL and private configuration, enable HTTPS and follow the [release checklist](docs/DEPLOYMENT.md).
