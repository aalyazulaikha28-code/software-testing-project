# PlantCare authentication starter
Extract into the existing repository root, preserving folders. Overwrite empty placeholders only. Do not replace global.css, config/database.php, database.sql or seed.php.
Includes a temporary records.php landing page for Member 3 to replace. Keep session guard and the shared nav-password link.
Keep the shared header/footer unless group agrees to change. Each member can set $pageTitle, $activePage ('records', 'add', 'password') and $pageCss, then include website/includes/header.php and footer.php. Database connection is $pdo.
Run the local database on port 3307 as configured, and from the repo root:
  php database/reset-test-user.php
  php -S 127.0.0.1:8000 -t website
Visit http://127.0.0.1:8000/login.php and log in using admin / Admin123 (local demo only).
In a second terminal at repo root:
  mvn -f automation-tests/pom.xml test
First run downloads Maven/Selenium/JUnit dependencies and ChromeDriver. An installed Chrome browser and internet are needed. Tests reset the demo admin password before each test and at the end; do not run against real accounts. Screenshots appear in evidence/authentication and execution results in automation-tests/target/surefire-reports. Screenshots are not proof of a pass without JUnit results. If Maven fails, preserve its actual output.
Manual scenarios: valid credentials, wrong username, wrong password, both wrong; success change and sign in, short new, short confirm, mismatch (8 automated tests).
The full browser/database run must be performed on the user's Windows environment; this package includes source, not fabricated execution results.
