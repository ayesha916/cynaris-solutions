# Laravel Blog & Portfolio CMS

A full-stack content management system built using Laravel. It allows authenticated users to manage portfolio posts through a web application and REST API.

## Features

- User registration, login and authentication.
- Secure API authentication using Laravel Sanctum.
- Create, read, update and delete portfolio posts.
- REST API endpoints for post management.
- Database relationships between users, posts and comments.
- Form validation and protected routes.
- Responsive frontend using Laravel Blade and Tailwind CSS.
- Laravel Debugbar for development debugging.
- Automated feature testing.

## Technology Stack

- PHP
- Laravel 13
- MySQL
- Laravel Sanctum
- Blade
- Tailwind CSS
- Vite
- PHPUnit

## Database Relationships

- A User can have multiple Posts.
- A Post belongs to a User.
- A Post can have multiple Comments.
- A Comment belongs to a Post.

## REST API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/login` | User login |
| POST | `/api/logout` | User logout |
| GET | `/api/posts` | List posts |
| POST | `/api/posts` | Create a post |
| GET | `/api/posts/{post}` | View a post |
| PUT | `/api/posts/{post}` | Update a post |
| DELETE | `/api/posts/{post}` | Delete a post |

Post endpoints require Sanctum authentication.

## Installation and Setup

1. Clone the repository.
2. Open the Laravel project folder.
3. Install PHP dependencies:

   `composer install`

4. Create the environment file:

   `copy .env.example .env`

5. Generate the application key:

   `php artisan key:generate`

6. Configure your database details in `.env`.
7. Run migrations:

   `php artisan migrate`

8. Install frontend dependencies:

   `npm install`

9. Start the frontend development build:

   `npm run dev`

10. Start Laravel:

    `php artisan serve`

11. Open `http://127.0.0.1:8000`.

## Testing

Run the automated test suite:

`php artisan test`

Latest verified result: **30 tests passed (75 assertions).**

Five dedicated Post API feature tests cover creating, deleting, listing, viewing and updating posts.

## Screenshots

Project screenshots are available in the `screenshots` folder. Add screenshots of the login, dashboard and post management pages here.

## Live Demo

Deployment is pending. A live demo URL will be added after successful deployment.

## Project Purpose

This project was developed as a full-stack development capstone to practise Laravel authentication, REST API development, database relationships, CRUD operations, responsive frontend development and automated testing.

## Author

Ayesha Siddika

GitHub: https://github.com/ayesha916/cynaris-solutions