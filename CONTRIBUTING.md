# Contributing to Aplikasi Kasir

Thank you for considering contributing! This guide covers everything you need
to get a development environment running and submit a pull request.

## Development Setup

**Prerequisites:** PHP 8.3+, Composer, Node.js 20+, Git.

```bash
# 1. Fork and clone the repository
git clone https://github.com/<your-username>/aplikasi-kasir.git
cd aplikasi-kasir

# 2. Install PHP dependencies
composer install

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file and run migrations
touch database/database.sqlite
php artisan migrate --seed

# 5. Install and build frontend assets
npm install
npm run build

# 6. Start the development server
php artisan serve
```

Then open `http://localhost:8000` and log in with the seeded credentials:

| Role     | Email                 | Password     |
| -------- | --------------------- | ------------ |
| Admin    | `admin@toko.com`      | `admin123`   |
| Cashier  | `cashier@toko.com`    | `cashier123` |

For live asset reloading during frontend development, run `npm run dev` in a
separate terminal instead of `npm run build`.

## Running Tests

```bash
php artisan test
```

Tests use an in-memory SQLite database (configured in `phpunit.xml`) so no
database setup is required. All existing tests must pass before a PR is merged.

If you add new functionality, please include at least one feature test covering
the happy path.

## Branching & Pull Request Rules

1. **Branch from `main`** using a descriptive name:
   - `feature/barcode-scanner-integration`
   - `fix/shift-close-discrepancy-rounding`
   - `docs/update-readme`

2. Keep PRs focused — one logical change per PR.

3. Write a clear PR description explaining **what** changed and **why**.

4. Ensure `php artisan test` passes locally before pushing.

5. Run the code formatter before committing:
   ```bash
   ./vendor/bin/pint
   ```

## Reporting Bugs

Open an issue with:
- Steps to reproduce.
- Expected vs. actual behavior.
- Laravel version (`php artisan --version`) and PHP version (`php -v`).

For security issues, see [SECURITY.md](SECURITY.md).

## Code Style

- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) for PHP.
- Laravel Pint is configured — run it before each commit.
- Keep controllers thin; business logic belongs in service classes or model methods.
- Write Indonesian (`id`) language strings in Blade views (the UI target audience is Indonesian SMBs), and English in code, comments, and documentation.
