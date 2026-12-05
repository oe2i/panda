# Contributing

If you want to contribute to **Panda** itself (or set up an existing repository cloned from Git), follow these steps:

```bash
git clone https://github.com/oe2i/panda.git panda
cd panda
composer setup
```

This runs:
1. `composer install` (including installing `.githooks/pre-commit` into `.git/hooks/`)
2. Copies `.env.example` to `.env` (if missing)
3. `php artisan key:generate`
4. Creates `database/database.sqlite` (if missing)
5. `php artisan migrate --force`
6. `npm install`
7. `npm run build`
