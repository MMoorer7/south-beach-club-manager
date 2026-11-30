# South Beach Club Manager

A beginner-friendly SQL course project by Marquentis Moorer. Manage club sections, customers, employees, reservations, and bottle service with a PHP JSON API and MySQL relational database.

## Start here

1. Install XAMPP from https://www.apachefriends.org or use an existing PHP 8.1+ installation with PDO MySQL and MySQL 8.0.16+.
2. MySQL Workbench is a database client. You also need a running MySQL server. If you already use one for class, use that server instead of starting a second server on port 3306.
3. Unzip this project. Open its `club-management` folder in VS Code.
4. In MySQL Workbench, connect to your server. Choose File > Open SQL Script, open `01_DATABASE_IMPORT_IN_MYSQL/01_CREATE_DATABASE_RUN_FIRST.sql`, and execute the entire script using the lightning bolt. This creates a new `club_management` database without deleting existing databases.
5. Open `01_DATABASE_IMPORT_IN_MYSQL/02_ADD_SAMPLE_DATA_RUN_SECOND.sql` and execute it once. It contains fictional sample records. Reimporting it into a populated database will produce duplicate records or errors. The seed is intended for a fresh database.
6. Copy `05_COPY_THIS_FILE_TO_config.php` to `config.php` in the project root. Enter the host, port, MySQL username, and password you use for your local server. Do not put your password in GitHub.
7. In the VS Code terminal, from the project folder, run:

```powershell
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8000 -t 02_WEBSITE_FILES
```

8. Keep the terminal running. Open http://127.0.0.1:8000 in your browser. Use this address for the real database version, with no `?demo=1` suffix.

If PHP is on PATH, `php -S 127.0.0.1:8000 -t 02_WEBSITE_FILES` also works. Stop the server with Ctrl+C.

### Apache alternative

Copy the folder to `C:\xampp\htdocs\club-management`. Start Apache and your chosen database server. Open http://localhost/club-management/02_WEBSITE_FILES/. Never expose the project root as a public site because config.php belongs outside the public directory.

### MySQL versus XAMPP

XAMPP commonly bundles MariaDB, which supports this schema. For a strict MySQL requirement, connect PHP to your actual MySQL server and import with MySQL Workbench. You may use XAMPP for PHP alone.

## Included files

| File | Purpose |
| --- | --- |
| 02_WEBSITE_FILES/index.html | Main screen and edit dialog |
| 02_WEBSITE_FILES/03_COLORS_AND_PAGE_DESIGN.css | Responsive interface styling |
| 02_WEBSITE_FILES/02_BUTTONS_FORMS_AND_SEARCH.js | Forms, navigation, search, and API requests |
| 02_WEBSITE_FILES/04_PHP_DATABASE_CONNECTION_AND_CRUD.php | PHP CRUD endpoints, validation, and transactions |
| 01_DATABASE_IMPORT_IN_MYSQL/01_CREATE_DATABASE_RUN_FIRST.sql | Seven MySQL tables with constraints |
| 01_DATABASE_IMPORT_IN_MYSQL/02_ADD_SAMPLE_DATA_RUN_SECOND.sql | Fictional sample data |
| 01_DATABASE_IMPORT_IN_MYSQL/03_EXAMPLE_QUERIES_FOR_CLASS.sql | JOIN and summary query examples |
| 05_COPY_THIS_FILE_TO_config.php | Safe database configuration template |
| 03_REPORT_AND_PRESENTATION/05_TABLES_AND_RELATIONSHIPS.md | Schema, relationships, and normalization |
| 03_REPORT_AND_PRESENTATION/06_HOW_THE_BACKEND_WORKS.md | API routes and JSON examples |
| 03_REPORT_AND_PRESENTATION/01_REPORT_ADD_YOUR_SCREENSHOTS.docx | Editable report with screenshot spaces |
| 03_REPORT_AND_PRESENTATION/03_PRESENTATION_OPEN_IN_BROWSER.html | Short presentation, opens in a browser |
| 03_REPORT_AND_PRESENTATION/04_WHAT_TO_SAY_IN_CLASS.md | Simple presentation talking points |
| 03_REPORT_AND_PRESENTATION/07_TESTING_STATUS_AND_CHECKS.md | Checks performed and checks to run locally |
| 04_TEST_AFTER_DATABASE_SETUP/01_TEST_REAL_DATABASE_APP.py | HTTP integration test for a running PHP/MySQL app |

## Main features

- Dashboard shows today's bookings, quoted booking value, active employees, and sections.
- Add, view, edit, delete, and search customers, sections, bottles, employees, reservations, and reservation bottle selections.
- Choose an employee role: Bartender, DJ, Cook, Security, or Host.
- Each reservation has one customer, one section, an optional assigned employee, a date, and a guest count.
- One active booking per section per date. This classroom model reserves a section for the entire date, rather than time slots.
- Capacity checks prevent oversized guest counts.
- Bottle service records connect multiple bottles to one reservation. Each line has a quantity and quoted unit price.
- Section and bottle quotes remain unchanged when catalog prices change.
- Deleting a reservation removes its bottle selections. Deleting a referenced customer, section, employee, or bottle is blocked until related records are removed or reassigned.

## Real app and independent preview

Normal mode sends requests to PHP and persists records in MySQL. `?demo=1` is a separate UI preview with fictional data saved in browser localStorage. It does not connect to MySQL and is not evidence of working database APIs. This preview is useful before the PHP server is configured.

## Testing

First check PHP syntax:

```powershell
& 'C:\xampp\php\php.exe' -l 02_WEBSITE_FILES/04_PHP_DATABASE_CONNECTION_AND_CRUD.php
```

With the application running, use Python 3 to run:

```powershell
python 04_TEST_AFTER_DATABASE_SETUP/01_TEST_REAL_DATABASE_APP.py --base-url http://127.0.0.1:8000
```

The test creates clearly named test records and removes the records it creates. Use your classroom database. See 03_REPORT_AND_PRESENTATION/07_TESTING_STATUS_AND_CHECKS.md for coverage and verification limits.

## GitHub repository and submission

This package is ready to upload but has not been published to a GitHub account.

1. Sign in to https://github.com and create a new repository named `south-beach-club-manager`.
2. Select Add file > Upload files. Upload the project contents, preserving the folders. Do not upload `config.php`, personal credentials, or real guest information.
3. Confirm README.md appears on the repository home page.
4. Copy your actual repository URL from the address bar. Paste it into the highlighted repository field in 03_REPORT_AND_PRESENTATION/01_REPORT_ADD_YOUR_SCREENSHOTS.docx.
5. Run the real app, then add your screenshots to the report: dashboard, reservation form/list, employees, bottle service, and successful CRUD confirmation.
6. Submit the report and any requested project files through Canvas. Present using 03_REPORT_AND_PRESENTATION/03_PRESENTATION_OPEN_IN_BROWSER.html and the running app.

Optional Git CLI commands, after Git is installed:

```text
git init
git add .
git commit -m "Add South Beach club management project"
git branch -M main
git remote add origin YOUR_ACTUAL_GITHUB_REPOSITORY_URL
git push -u origin main
```

## Classroom scope

This is a local classroom application with no login system. Bind the development server to 127.0.0.1. It does not process payments, track bottle inventory, calculate taxes or tips, schedule employee shifts, or manage multiple venues. Booked value means quoted section and bottle charges, not collected revenue. Add authentication, authorization, HTTPS, and deployment controls before considering real business use.

## Troubleshooting

- Connection failed: start MySQL and check config.php. Workbench credentials and PHP credentials must point to the same server.
- Could not find driver: enable pdo_mysql in php.ini and restart PHP.
- Unknown database or missing table: execute schema.sql on the server configured in config.php.
- Port 8000 already in use: change the server command to 8001 and open the matching URL.
- Code displayed as text: PHP is not serving the page. Use the PHP server command, not a static preview server.
- Empty dashboard after seed data gets old: seed.sql uses the import date. Change a reservation date to today to demonstrate today's metrics.
- Duplicate booking error: use an unbooked section, choose a different date, or cancel the existing reservation.
