# Aprik Collado Funeral Services

A responsive funeral-care and memorial site built with PHP 7.4+, MySQL, PDO, semantic HTML, Tailwind CSS CDN utilities, custom CSS, and vanilla JavaScript.

## Project layout

```text
admin/               Staff sign-in, memorial CRUD, moderation, inquiry dashboard
assets/css/site.css  Responsive design system
assets/js/site.js    Navigation, directory filters, delete confirmations
assets/images/       Local memorial placeholder
config/db.php        PDO connection
database/schema.sql  Database tables and sample service options
includes/            Shared bootstrap, header, and footer
uploads/             Memorial portraits; PHP execution is denied by .htaccess
index.php            Home page
obituaries.php       Searchable memorial directory
memorial.php          Memorial details and moderated guestbook
services.php          Service descriptions and pricing
contact.php           Contact and immediate-need information
```

## Setup

1. Install PHP 7.4 or newer with `pdo_mysql`, `fileinfo`, and `mbstring`, and create a MySQL account with access to the site database.
2. Import `database/schema.sql` using a MySQL user permitted to create the database, or change/remove its `CREATE DATABASE` and `USE` lines and import into a database you already created.
3. Configure the web server's PHP process with `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`. Do not put credentials in the web root or source control. Example values:

   ```text
   DB_HOST=127.0.0.1
   DB_NAME=harbor_hearth
   DB_USER=harbor_app
   DB_PASSWORD=use-a-long-unique-secret
   ```

4. From the project root, create a staff login using the PHP CLI (the password must be at least 12 characters):

   ```powershell
   php .\admin\create-admin.php admin@example.com "a-long-unique-password"
   ```

5. Point the web server document root at this directory, or serve the project from a subdirectory beneath the document root, and enable HTTPS. Internal links and assets adjust to the app's installation path. Give the PHP process write access only to `uploads/`; the included Apache `.htaccess` disables directory listings and PHP execution for uploaded files. For Nginx or another server, apply equivalent deny-execution and no-listing rules in the virtual-host configuration.

For a local PHP development server, set the database environment variables in the same terminal first, then run `php -S 127.0.0.1:8000`. Configure the server's environment variables before starting PHP.

## Security and operations

- Database access uses PDO prepared statements, exception mode, `utf8mb4`, and native prepares.
- Forms use session-bound CSRF tokens, input length/format validation, output escaping, and POST/redirect/GET for submissions.
- Admin routes require authentication; passwords are stored with `password_hash()`. Admin account creation is CLI-only.
- Guestbook submissions remain pending until approved. Admin changes and logout require CSRF-protected POST requests.
- Memorial photos are limited to 5 MB and verified by MIME and image decoding; filenames are random, and SVG is not accepted.
- The included Apache rules disable directory listings, deny access to SQL/config-style files, and add baseline response headers; configure equivalent rules for non-Apache deployments.
- Login attempts are capped per session. For an internet-facing deployment, additionally configure edge/server rate limiting, HTTPS/HSTS, secure web-server headers, database backups, monitoring, and a retention policy for inquiry data. Review applicable privacy, accessibility, and funeral-pricing regulations before launch.
- Replace the demonstration phone number, organization name, service data, and sample price language with verified business information. The provided sample services do not represent actual local prices.

The site requires a configured database and reports connection/configuration failures explicitly; it does not silently substitute sample visitor or inquiry data.
