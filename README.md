# CyberTech

CyberTech is a Laravel application backed by MySQL.

## Requirements

- Docker with the Compose plugin

## Start the application

```bash
cp .env.example .env
docker compose up --build -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan app:create-super-admin admin@example.com
```

Open [http://localhost:8000](http://localhost:8000).
Open [http://localhost:8080](http://localhost:8080) for phpMyAdmin, then sign
in with the MySQL username and password from `.env`.

Customer accounts can be created from the registration page. Create the first
super-admin with the command above; it prompts for a name and a strong password.
Sign in at `/login`; customers and super-admins are sent to their own responsive
dashboards. Dashboard orders and store metrics are sample UI data, not live
e-commerce records.

The app container installs Composer dependencies and enables `pdo_mysql`. MySQL
8.4 is available to the app at `mysql:3306` and on the host at
`127.0.0.1:3306`. Local development credentials are in `.env`; `.env` is
git-ignored. Change them before using this setup outside local development.

Stop the containers with `docker compose down`. The database is preserved in a
Docker volume; `docker compose down -v` also deletes that data.
