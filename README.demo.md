# WBox Security — Demo README

## Quick start (XAMPP / local)
1. Import `schema.sql` into MySQL (phpMyAdmin or mysql CLI).
2. Copy `/wbox_security` folder into your web server document root (e.g., `htdocs` for XAMPP).
3. Edit `config.php` to match your DB credentials and change `SECRET_KEY`.
4. Ensure PHP version is 7.4+ and `openssl` extension exists.
5. Open: `http://localhost/wbox_security/demo/index.php`
6. Use Register to create a user, then Login. Dashboard is at `dashboard.php`.

## Tips
- For production: use HTTPS, strong SECRET_KEY, rotate refresh tokens, and consider storing secrets outside webroot.
- Replace default cookie options to tighten domain/path when deploying.
