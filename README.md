# Customer Manager

A simple customer registration system built with PHP and PostgreSQL, without any framework.

The goal of this project was to practice building a CRUD application using PHP with PDO for secure database access, clean code organization, and input validation without relying on external libraries.

## Technologies

* PHP 8+
* PostgreSQL
* PDO (PHP Data Objects)
* HTML + CSS (no frameworks)

## Features

* List all customers
* Search customers by name
* Add new customer with validation
* Edit existing customer
* Delete customer
* Duplicate email detection
* Protection against SQL injection via prepared statements
* XSS prevention with `htmlspecialchars`

## Project Structure

```text
customer-crud-php/
├── config/
│   └── database.php        # PDO connection (singleton)
├── src/
│   ├── Customer.php        # Entity with constructor promotion and validation
│   └── CustomerRepository.php  # All database queries
├── public/
│   ├── index.php           # Customer list + search
│   ├── create.php          # Add customer form
│   ├── edit.php            # Edit customer form
│   ├── delete.php          # Delete handler
│   └── style.css
└── sql/
    └── schema.sql          # Table definition
```

## Getting Started

### Prerequisites

* PHP 8.0+
* PostgreSQL 14+
* Web server (Apache, Nginx, or PHP built-in server)

### Database setup

```sql
CREATE DATABASE customerdb;
```

Then run the schema:

```bash
psql -U postgres -d customerdb -f sql/schema.sql
```

### Configuration

The connection uses environment variables with fallback defaults:

| Variable  | Default     |
|-----------|-------------|
| DB_HOST   | localhost   |
| DB_PORT   | 5432        |
| DB_NAME   | customerdb  |
| DB_USER   | postgres    |
| DB_PASS   | postgres    |

### Running locally

```bash
cd public
php -S localhost:8080
```

Open `http://localhost:8080` in your browser.

## Security

* All queries use PDO prepared statements — no raw string interpolation
* All output is escaped with `htmlspecialchars` to prevent XSS
* IDs are validated with `FILTER_VALIDATE_INT` before any database call
* Email uniqueness is checked server-side before insert and update
