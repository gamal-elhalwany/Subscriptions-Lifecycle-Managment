# Subscription Lifecycle Engine

After reading the task carefully, I started by designing the database first, as it's the foundation of everything else. Once I had a clear structure, the rest was straightforward to build on top of it.

## What this project is about

A Laravel 12 API that manages subscription plans and handles the full subscription lifecycle, from trialing to cancellation, including a grace period when payment fails.

## How to run it

Clone the repo, then:

```bash
composer install
cp .env.example .env
```

Update your database info in `.env`, then:

```bash
php artisan migrate --seed
php artisan install:api
php artisan serve
```

That's it.

## Test accounts

After seeding you'll have two users:

- gamal@example.com / password
- admin@example.com / password

Or You can use the authentication routes via postman.

And three plans: Basic (no trial), Pro (14-day trial), Enterprise (30-day trial), each with AED, USD and EGP pricing.

## How subscriptions work

When a user subscribes, the system checks if the plan has a trial. If yes, status starts as `trialing`. If no, it goes straight to `active`.

When a payment fails, instead of canceling immediately, the status becomes `past_due` and the user gets a 3-day grace period. If no payment comes in during those 3 days, the subscription gets canceled automatically.

## The cron job

There's a scheduled command that runs daily and handles two things: moving expired trials to `past_due`, and canceling subscriptions that passed their grace period.

To run it manually:

```bash
php artisan subscriptions:process
```````

To set it up on a server, just add this to crontab:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Endpoints

All subscription endpoints require a Bearer token from login.

```
POST /api/register
POST /api/login
POST /api/logout

GET    /api/plans
POST   /api/plans
GET    /api/plans/{id}
PUT    /api/plans/{id}
DELETE /api/plans/{id}

GET  /api/subscriptions
POST /api/subscriptions/subscribe
POST /api/subscriptions/cancel
POST /api/subscriptions/payment/success
POST /api/subscriptions/payment/fail
```

I hope you will like my work.