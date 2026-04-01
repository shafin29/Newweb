# InsperteInsights – Premium Expert Network (Core PHP)

## Features delivered
- Premium SaaS-style website with responsive UI, modern palette, subtle animations, and trust-first messaging.
- Pages: Home, About, Contact, Become an Expert, FAQ, Privacy, Terms, Cookies.
- AJAX forms with spinner + success/error messages.
- Secure backend with PDO prepared statements, CSRF checks, input validation, and session management.
- Admin panel (`/admin`) with login, dashboard stats, CRUD for FAQ, legal pages editor, experts delete, and data lists.
- CSV export for experts, contacts, and unsubscribers.
- Unsubscribe flow stores data and triggers email notification to `moienabbas14@gmail.com`.

## Folder structure
- `index.php`, `about.php`, `contact.php`, `become-expert.php`, `faq.php`, `privacy.php`, `terms.php`, `cookies.php`
- `assets/css/style.css`, `assets/js/main.js`
- `includes/header.php`, `includes/footer.php`
- `config/config.php`, `config/db.php`
- `api/submit_expert.php`, `api/submit_contact.php`, `api/unsubscribe.php`
- `admin/*.php` (panel + export)
- `sql/schema.sql`

## Setup (local)
1. Create DB and tables: import `sql/schema.sql`.
2. Update DB credentials in `config/config.php`.
3. Run with PHP server:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000`.
5. Admin login: `/admin/login.php`
   - Username: `admin`
   - Password: `Admin@123` (change immediately in production)

## Hostinger deployment guide
1. In hPanel, create MySQL database + user.
2. Import `sql/schema.sql` from phpMyAdmin.
3. Upload project files to `public_html/`.
4. Update `config/config.php` with Hostinger DB host/user/pass/database.
5. Ensure PHP Mail is enabled (for unsubscribe email notifications).
6. Set secure admin password:
   - Generate hash: `php -r "echo password_hash('NEW_PASSWORD', PASSWORD_DEFAULT);"`
   - Update `admin_users.password` in DB.
7. Test forms, admin login, CSV export, and legal content editor.

## Security checklist
- Use HTTPS.
- Rotate admin credentials.
- Restrict `/admin` via additional htaccess/IP allowlist if needed.
- Set regular DB backup schedule.
