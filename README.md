# Library Book Borrowing Log System

A web-based library management system developed using Laravel and PostgreSQL. It helps organize book collections, manage borrowing transactions, and monitor book availability.

## Features

- **Book Management** – Add, view, edit, and manage library books.
- **Book Borrowing** – Record book borrowing transactions and borrower information.
- **Borrowing Records** – View and filter borrowing records by their status.
- **Book Availability Tracking** – Automatically update available copies when books are borrowed or returned.
- **Return Management** – Record book returns and prevent duplicate return transactions.
- **Overdue Monitoring** – Identify overdue borrowed books.
- **Data Validation** – Validate inputs and prevent invalid transactions.

## Technologies Used

- Laravel
- PHP
- PostgreSQL
- HTML
- CSS
- Bootstrap 5
- JavaScript
- Blade Templates

## Screenshots

### Book Collection
![Book Collection](Screenshots/01-book-collection.png)

### Add a New Book
![Add Book](Screenshots/02-add-book.png)

### Book Details
![Book Details](Screenshots/03-book-details.png)

### Book Borrowing
![Book Borrowing](Screenshots/04-book-borrowing.png)

### Borrowing Records
![Borrowing Records](Screenshots/05-borrowing-records.png)

## Installation and Setup

1. Clone this repository:

   ```bash
   git clone https://github.com/santhia-faye/library-log.git
   ```

2. Navigate to the project directory:

   ```bash
   cd library-log
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Create a PostgreSQL database named `library_log`.

7. Configure your database credentials in the `.env` file.

8. Run database migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

10. Open the application in your browser:

   `http://127.0.0.1:8000`

## Database

The system uses PostgreSQL to store book information and borrowing records.

## Notes

- Make sure PostgreSQL is running before starting the application.
- Never upload your `.env` file or expose your database credentials.
- The screenshots are stored in the `Screenshots` folder.

## Project Developers

1. **Santhia Faye D. Perlado**
2. **Honey Jane E. Panogaling**
3. **Rose Lindy Cabilan**

Information Technology Students