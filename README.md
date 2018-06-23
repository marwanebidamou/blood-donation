# Blood Donation

A website for organising blood donation in Morocco: "Don du sang". I built it as my final-year project for a professional bachelor's degree in software development, presented in June 2018. The interface is in French.

## Features

**Public site**

- Search for donation centres by city and see them on a map
- Articles on donating blood, with a quiz and an eligibility questionnaire
- Accounts, with a profile page and a list of appointments

**Admin area**

- Donors, employees, roles and permissions
- Fixed centres and mobile drives, with routes placed on a map
- Appointments: create, confirm and cancel

The blood search page shows sample rows, and recording donations was not finished.

## Built with

- PHP 7.1 and Laravel 5.6
- MySQL
- Blade, Bootstrap, jQuery and the Google Maps API

## Running it

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Before running the migrations, set the database details, `GOOGLE_MAPS_API` and `ADMIN_PASSWORD` in `.env`. The seeded administrator is `admin@example.com`.

The admin pages used the Elite Admin theme. It is a commercial theme, so its files are not included and those pages appear without styling. The photos are replaced by simple drawings.
