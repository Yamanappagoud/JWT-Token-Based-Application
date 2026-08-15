# JWT Token Based Application

A PHP-based demo application for implementing JWT authentication, refresh-token flow, CSRF protection, secure cookies, and role-based access checks.

This project is designed as a learning/demo security application and includes a MySQL-backed setup, token blacklist support, audit logging, and a simple browser-based flow.

## Features

- User registration and login
- JWT generation and verification
- Refresh token generation and reuse checks
- Token revocation via blacklist
- CSRF protection with session + cookie pattern
- Role-based authorization helpers
- Secure cookie helper functions
- Audit logging for authentication events
- Simple demo UI for testing flows

## Tech Stack

- PHP
- MySQL / MariaDB
- PDO for database interaction
- Native JWT implementation using HMAC SHA-256

## Project Structure

```text
.
├── README.md
├── README.demo.md
├── README.tests.md
├── config.php
├── init.php
├── sql.php
├── jwt.php
├── csrf.php
├── cookie.php
├── headers.php
├── log.php
├── utils.php
├── test_db.php
├── demo/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── csrf_form.php
│   ├── logout.php
│   ├── refresh.php
│   ├── assets/
│   │   └── style.css
│   └── db/
│       └── schema.sql
├── test/
│   ├── test_harness.php
│   ├── curl_samples.sh
│   ├── run_all.sh
│   └── run_all.bat
└── .gitignore
```

## File Overview

### Core files

- `config.php`  
  Stores database connection settings and token lifetime configuration.

- `init.php`  
  Loads all libraries and initializes the application and PDO connection.

- `sql.php`  
  Contains the PDO wrapper and prepared statement helper.

- `jwt.php`  
  Handles JWT creation, verification, refresh token issuance, revocation, and auth checks.

- `csrf.php`  
  Generates and verifies CSRF tokens.

- `cookie.php`  
  Provides secure cookie helpers and session regeneration.

- `headers.php`  
  Provides CORS and CSP header helpers.

- `log.php`  
  Contains audit logging support and metrics tracking.

- `utils.php`  
  Provides generic helpers such as JSON responses, Bearer token extraction, and HTML escaping.

### Demo app files

- `demo/index.php`  
  Landing page with registration and login forms.

- `demo/register.php`  
  Creates a new user and stores a password hash.

- `demo/login.php`  
  Verifies credentials, issues JWT and refresh token, and sets cookies.

- `demo/dashboard.php`  
  Protected page that checks the user is authenticated and authorized.

- `demo/csrf_form.php`  
  Example form demonstrating CSRF validation.

- `demo/logout.php`  
  Logs out the user and revokes the token/session.

- `demo/refresh.php`  
  Refreshes the access token using a refresh token.

### Database files

- `demo/db/schema.sql`  
  Creates the database and required tables: users, token_blacklist, refresh_tokens, and audit_logs.

### Tests

- `test/test_harness.php`  
  Runs a basic integration test for JWT generation, validation, refresh, revocation, CSRF, SQL safety, and audit logging.

- `test/curl_samples.sh`  
  Sample curl requests to exercise the API/demo endpoints.

## Setup

1. Create a MySQL database and import the schema:

```sql
SOURCE demo/db/schema.sql;
```

2. Update the database settings in `config.php`:

```php
define('DB_DSN', 'mysql:host=127.0.0.1;port=3307;dbname=wbox_security_demo;charset=utf8mb4');
define('DB_USER', 'root');
define('DB_PASS', '');
```

3. Change the secret key in `config.php` to a secure random value.

```php
if (!defined('SECRET_KEY')) define('SECRET_KEY', 'change_this_to_a_secure_random_32_bytes');
```

4. Make sure your PHP environment supports the required extensions and runs on PHP 7.4+.

5. Start a local server and access:

```text
http://localhost/<project-folder>/demo/index.php
```

## Authentication Flow

### 1. Registration
- User submits a registration form.
- Server validates CSRF token.
- Password is hashed using `password_hash()`.
- User record is inserted into the `users` table.

### 2. Login
- User submits login form.
- Credentials are validated against the database.
- If valid, the app creates:
  - an access JWT
  - a refresh token stored in `refresh_tokens`
- Both are stored in secure cookies for the demo app.

### 3. Accessing protected routes
- The server reads the JWT from the Authorization header or cookie.
- It validates the signature and expiry.
- It checks whether the token is in the blacklist.
- If valid, the request continues.

### 4. Refresh flow
- If the access token expires, the refresh token is used.
- Server checks whether the refresh token exists and has not expired.
- A new JWT is generated and returned.

### 5. Logout / revocation
- The app revokes the access token by inserting it into `token_blacklist`.
- The refresh token is deleted from the database.

## Role-Based Authorization

The app supports roles stored as comma-separated values in the `users.roles` column.

Example:

```text
admin,user
```

The helper `requireRole($pdo, 'admin')` checks the JWT payload role list and denies access if the user lacks that role.

## Running Tests

From the project root:

```bash
php test/test_harness.php
```

The harness validates:

- user insertion
- JWT generation and verification
- refresh token issuance
- token revocation
- CSRF generation and verification
- prepared statement safety
- audit log insertion

## Security Notes

- Replace the default `SECRET_KEY` before production use.
- Use HTTPS in production.
- Rotate refresh tokens regularly.
- Restrict cookie domain/path and secure settings for deployment.
- Avoid exposing JWTs to client-side JavaScript unless necessary.

## License

This project is intended for educational and demo purposes.
