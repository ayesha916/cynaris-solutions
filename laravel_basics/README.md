
# Laravel REST API Integration

## Project Overview
This project demonstrates REST API development using Laravel 13 and Laravel Sanctum.

It provides secure API authentication and CRUD operations for managing posts.

## Technologies Used
- PHP 8.4
- Laravel 13
- Laravel Sanctum
- MySQL / SQLite
- JavaScript Fetch API
- HTML and CSS

## Authentication

The API uses Laravel Sanctum Bearer Token authentication.

### Login

- Method: POST
- URL: `/api/login`
- Authentication: Not required

Request Body:
```json
{
    "email": "user@example.com",
    "password": "your_password"
}
```

Response: 200 OK

Returns an authentication token.

Use this token in the Authorization header for protected endpoints:

`Authorization: Bearer YOUR_TOKEN`

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | /api/login | Login and generate token |
| POST | /api/logout | Logout |
| GET | /api/posts | Get all posts |
| POST | /api/posts | Create a post |
| GET | /api/posts/{id} | Get a single post |
| PUT | /api/posts/{id} | Update a post |
| DELETE | /api/posts/{id} | Delete a post |

All endpoints except login require Bearer Token authentication.

## Create Post

Method: POST

URL: `/api/posts`

Request Body:
```json
{
    "title": "My First Post",
    "description": "Testing Laravel REST API"
}
```

Response: 201 Created

## Update Post

Method: PUT

URL: `/api/posts/{id}`

Request Body:
```json
{
    "title": "Updated Post",
    "description": "Updated description"
}
```

Response: 200 OK

## Delete Post

Method: DELETE

URL: `/api/posts/{id}`

Response: 200 OK

## HTTP Status Codes

- 200 – Successful request
- 201 – Resource created
- 401 – Unauthorized
- 404 – Resource not found
- 422 – Validation error

## Frontend Integration

The frontend uses JavaScript Fetch API to communicate with the Laravel REST API.

Features:
- API login
- Token storage using localStorage
- Display all posts
- Create new posts

## CORS Configuration

CORS is configured in `config/cors.php` to control allowed origins, methods and headers.

## Installation

1. Clone the repository.
2. Install dependencies:

   `composer install`

3. Configure the `.env` file.
4. Generate application key:

   `php artisan key:generate`

5. Run migrations:

   `php artisan migrate`

6. Start Laravel:

   `php artisan serve`

7. Start Vite:

   `npm run dev`
## Deployment Guide (Hostinger)

### 1. Production Environment
- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL` to the actual live website URL.
- Configure the production database credentials in the server's `.env` file.
- Keep the `.env` file private. Never commit it to GitHub.

### 2. Install Dependencies
Run these commands on the hosting server:

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Build Frontend Assets
Build frontend assets before uploading:

```bash
npm install
npm run build
```

### 4. Laravel Optimization
Run on the hosting server:

```bash
php artisan optimize
```

### 5. Storage Permissions
Ensure the `storage` and `bootstrap/cache` directories are writable by the web server.

### 6. Database Setup
Configure the production database and run:

```bash
php artisan migrate --force
```

### 7. Live Testing
- Open the production website URL.
- Test registration and login.
- Test email verification configuration.
- Test API login and post operations.
- Check that pages and frontend assets load correctly.

**Note:** Actual Hostinger deployment requires a configured hosting account, domain, and server access.