# Muadh Al Zadjali website 2.0

## Local XAMPP installation

1. Place the project under the XAMPP web root, for example `C:/xampp/htdocs/Maze`. This workspace already uses that location.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/) and create an empty database named `maze` with the `utf8mb4_general_ci` or `utf8mb4_unicode_ci` collation. If a database named `maze` already contains data, back it up and use an isolated database name for the initial import.
4. Select the empty database, choose **Import**, select `db.sql`, keep the format as SQL, and import using UTF-8. The dump creates all 20 tables in dependency order.
5. Confirm that the database name and local connection settings in `db.php` correspond to the database selected in step 3. The supplied configuration remains unchanged. If a different name or port is needed, adjust only a local copy of the configuration. Preserve the production connection settings.
6. Open [http://localhost/Maze/](http://localhost/Maze/) and visit the public pages. The existing admin entry point is [http://localhost/Maze/admin-login.php](http://localhost/Maze/admin-login.php). Use the configured built-in administrator account.
7. From the admin dashboard, open **Branding Settings** to enter the Powered by display name and destination URL. The page creates the new settings table automatically in an existing database if necessary. Leave both fields empty to hide the credit.
8. Populate the site through its existing admin pages or import an authorized production export into the local test database. The supplied dump is a schema and partial seed-data export. Service and contract records are absent from it, and some about/gallery slots are unpopulated. The included uploads have been retained.

## Command-line import alternative

Create an empty database in phpMyAdmin first. From PowerShell use:

```powershell
& C:/xampp/mysql/bin/mysql.exe -u root -p --default-character-set=utf8mb4 maze -e "source C:/xampp/htdocs/Maze/db.sql"
```

Enter the password for your local MySQL account when prompted. For a local account with no password, press Enter. Adjust the user and database name for your own local installation.

## Files and deployment

The PHP URLs, uploads folder, assets, database connection file and backend queries have been retained. Stylesheets and scripts are served from the project root because the original project had no assets directories. All CSS, JavaScript and PHP files are part of the deployment package, along with the existing image and video assets.

The SQL file is for a fresh database. Existing installations can retain their data. The new Branding Settings page creates only the missing site_settings table. The database account needs permission to create that table once, or the site owner can execute the final site_settings CREATE TABLE statement in db.sql. No AWS deployment or production database operation was performed.
