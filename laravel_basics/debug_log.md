# Week 4 Day 4 – Testing and Debugging

## 1. Laravel Logging
- Created a test route `/test-log`.
- Used Laravel's `Log::info()` method.
- Verified the message in `storage/logs/laravel.log`.

## 2. Debugging
- Used Laravel Debugbar to inspect database queries and memory usage.
- Used `dump()` and `dd()` to inspect variable values.
- Removed temporary debugging statements after testing.

## 3. Issue and Solution
- The test-log route was initially missing.
- Added the route to `routes/web.php`.
- Cleared cached files using `php artisan optimize:clear`.
- Started the development server using `php artisan serve`.

## 4. Testing
- Ran `php artisan test`.
- Previous successful result: 25 tests passed with 65 assertions.

## 5. Learning
- Learned how Laravel feature tests verify application behaviour.
- Learned how logging and debugging tools help identify issues.
- Learned the basics of Test-Driven Development (TDD): write a test, run it, implement the code, and run the test again.
