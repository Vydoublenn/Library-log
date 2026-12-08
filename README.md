# Library Book Borrowing Log

## Group Members

- Sean Henri Gumanit
- Katsumi Mae Ikeda
- Van Kristel Villarino

## Setup Instructions

1. Clone the repository:
    ```
    git clone https://github.com/Vydoublenn/Library-log
    cd library-log
    ```
2. Install dependencies:
    ```
    composer install
    ```
3. Create the environment file and app key:
    ```
    copy .env.example .env
    php artisan key:generate
    ```
4. Create a PostgreSQL database named `library_log`, then update these values in `.env`:
    ```
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=library_log
    DB_USERNAME=postgres
    DB_PASSWORD=your_password
    APP_TIMEZONE=Asia/Manila
    ```
5. Run the migrations and seed the sample data:
    ```
    php artisan migrate --seed
    ```
6. Start the server:
    ```
    php artisan serve
    ```
7. Open http://127.0.0.1:8000 in your browser.

## Screenshots

### Books List

(public\screenshots\Book.png)

### Add Book

(public\screenshots\AddBook.png)

### Borrowing Log

(public\screenshots\BorrowLog.png)

### Borrow

(public\screenshots\Borrow.png)
