# Database & Architecture Refactoring Plan

The objective is to analyze the existing Laravel E-Commerce project, refactor the database structure, correct relationship definitions, optimize migrations/seeders, and ensure the project is fully operational on a local environment.

## User Review Required

> [!WARNING]
> This plan involves rewriting the existing database migrations and seeders. If the local database already contains important data, running `php artisan migrate:fresh` will erase it. Since this is an old project being recovered, it is assumed that we should start with a clean state and seed new mock data. 
> Also, prices are currently stored as `double`. I propose changing them to `decimal(10, 2)` for precision as per financial best practices.

## Proposed Changes

### 1. Database Migrations Refactoring

The current migrations contain older syntaxes, missing foreign keys, and unoptimized data types. We will refactor them according to modern Laravel best practices:

*   **Foreign Keys Optimization:** Replace lines like `$table->integer('category_id');` and `$table->foreignId('...')->references('id')->on('...');` with the modern syntax `$table->foreignId('category_id')->constrained()->cascadeOnDelete();` (or `nullOnDelete()` where appropriate).
*   **Data Types:** Change all currency/price fields (e.g., `price`, `offer_price`, `amount` in `products`, `orders`, `transactions`) from `double` to `decimal(10, 2)`.
*   **Soft Deletes & Timestamps:** Add `$table->softDeletes();` to key tables like `users`, `products`, and `orders` to prevent accidental loss of important data.
*   **Indexes:** Add indexes (`$table->index('column');`) to commonly queried columns like `slug`, `sku`, `status`, and `is_approved`.
*   **Typo Fixes:** E.g., change `create_adverisements_table.php` to correctly spell `advertisements` (or fix its structure internally).

### 2. Eloquent Models Update

The models must be updated to reflect the new database structure and relationships:

*   **Traits:** Add `use SoftDeletes;` to `User`, `Product`, and `Order` models.
*   **Relationships:** Ensure all relationships (`belongsTo`, `hasMany`, `hasOne`) explicitly define their constrained foreign keys correctly if they deviate from convention.
*   **Mass Assignment:** Add `$fillable` or `$guarded = []` to prevent mass assignment exceptions.

### 3. Seeders Refactoring

Seeders need to produce valid dummy data without breaking foreign key constraints:

*   **Order of Execution:** Ensure `DatabaseSeeder.php` executes in the correct topological order (e.g., `CategorySeeder` -> `SubCategorySeeder` -> `BrandSeeder` -> `ProductSeeder`).
*   **Foreign Key Integrity:** Fix any seeders (e.g., `ProductSeeder`, `UserSeeder`) that might insert invalid foreign keys.

### 4. Local Environment Setup

To ensure the project works flawlessly on a local environment:

*   **Environment Config:** Prepare `.env.example` to default to `DB_CONNECTION=sqlite` with a placeholder database to allow zero-configuration setup for local development.
*   **Composer Scripts:** Verify that `composer.json` correctly runs the post-install scripts to copy `.env`, touch `database.sqlite`, and generate the key.
*   **Clear Instructions:** Provide the exact bash commands to run after the refactoring is complete so you can test it directly (`composer install`, `npm install`, etc.).

## Verification Plan

### Automated Tests
*   Run `php artisan migrate:fresh --seed` to ensure the migration order and foreign key constraints execute successfully without SQL errors.

### Manual Verification
*   Verify the local `.env` and `database/database.sqlite` are created successfully.
*   Check if the project serves successfully via `php artisan serve`.
*   Confirm the relationships in Laravel Tinker (`php artisan tinker`).
