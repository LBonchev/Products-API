# Product API

A high-performance Laravel-based API designed to manage and query a large product catalog with over 100,000 records.

## Features
- **Scalable Architecture:** Uses efficient database indexing and pagination to handle large datasets.
- **Search Capabilities:** Supports filtering by `price`, `title`, and `content`.
- **Relational Data:** Category-Product relationship with optimized database querying.
- **Performance Optimized:** Includes full-text indexing for rapid search results.

## Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Laravel 11.x

## Installation

1. Clone the repository:
   ```bash
   git clone <your-repository-url>
   cd my-product-api
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure your environment:
   Copy the example environment file and update your database credentials:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations and seed the database:
   ```bash
   php artisan migrate:fresh
   php artisan db:seed --class=ProductSeeder
   ```

5. Start the development server:
   ```bash
   php artisan serve
   ```

## API Endpoints

### Products
- `GET /api/products`: Retrieve a paginated list of products.
    - **Query Parameters:**
        - `?price=X` (Filter by exact price)
        - `?title=X` (Search by title)
        - `?content=X` (Search by content)

### Categories
- `GET /api/categories`: Retrieve all categories with a total count of associated products.

## Testing
To run the automated feature tests:
```bash
php artisan test
```
