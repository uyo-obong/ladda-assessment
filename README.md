# Backend Technical Assessment

## Requirements
- Laravel 12
- PHP 8.5
- MySQL

## Features
- Secure money transfers
- Concurrency-safe balance updates using row-level locking
- 1.5% commission deduction
- Scalable transaction logging
- Sanctum authentication
- Pagination for transactions
- High performance DB transaction handling

## Setup
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

## API Endpoints
POST /api/register  
POST /api/login  
GET /api/transactions  
POST /api/transactions  
GET /api/balance/{user}

## API Testing
- Header accept application/json
- Except register and login, others accept authorization bearer token

## Architecture Decisions
- Balances stored directly to avoid recalculating from millions of rows.
- Row-level locking prevents race conditions under high concurrency.
- Atomic DB transactions guarantee consistent state.
