# Library Book Borrowing Log

A web-based library management system developed using Laravel and PostgreSQL. It helps manage the library's book collection, record borrowing transactions, monitor due dates, and track returned and overdue books.

## Features

### 1. Book Management
- View the library's book collection.
- Add new books.
- Edit book information.
- View complete book details.
- Track available copies.
- Prevent deletion of books with borrowing history.
- Validate unique ISBN numbers.

### 2. Book Borrowing
- Select books with available copies.
- Record the borrower's name and ID number.
- Record borrowed dates and due dates.
- Automatically decrease available copies when a book is borrowed.
- Prevent borrowing when no copies are available.

### 3. Borrowing Records
- View all borrowing transactions.
- Monitor borrowed, returned, and overdue books.
- Filter records by borrowing status.
- Highlight overdue transactions.

### 4. Book Returning
- Record book returns.
- Automatically increase available copies after a return.
- Prevent duplicate returns.

## Technologies Used

- **Backend:** PHP and Laravel
- **Database:** PostgreSQL
- **Frontend:** HTML, CSS, Bootstrap 5, and Blade
- **Development Environment:** Visual Studio Code
- **Local Server:** Laravel Artisan Development Server

## Requirements

Before installing the project, make sure you have:

- PHP 8.2 or later
- Composer
- PostgreSQL
- Visual Studio Code (recommended)

## Installation and Setup

1. Clone or download this repository.

2. Open the project folder in Visual Studio Code.

3. Open the terminal and install the dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Create a PostgreSQL database named:

   `library_log`

7. Configure your `.env` file with your PostgreSQL credentials:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=library_log
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```

   Replace `your_password` with your own PostgreSQL password.

8. Run the database migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

10. Open the application in your browser:

    `http://127.0.0.1:8000`

## Project Structure

```text
library-log/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── BookController.php
│   │       └── BorrowingController.php
│   └── Models/
│       ├── Book.php
│       └── Borrowing.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── books/
│       ├── borrowings/
│       └── layouts/
├── routes/
│   └── web.php
└── README.md
```

## Database Relationships

- One book can have multiple borrowing records.
- Each borrowing record belongs to one book.

## Notes

- The application uses PostgreSQL as its database.
- Available book copies are automatically updated during borrowing and returning transactions.
- Books with borrowing history cannot be deleted to preserve transaction records.
- The `.env` file contains local database credentials and should not be uploaded to GitHub.

## Developer

Developed as an academic project for a Laravel web development activity.