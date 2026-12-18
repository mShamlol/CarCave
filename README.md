# CarCave – Car Rental Management System

CarCave is a web-based car rental platform built with PHP and Maria Database. It provides customers with a convenient way to browse vehicles and make reservations, while offering administrators and employees tools to manage rental operations.

## Features

### Customer Features
- Create an account and log in securely.
- Browse available vehicles and explore different car categories.
- View vehicle details and rental information.
- Make reservations by selecting pickup and drop-off details.
- Complete the checkout and booking confirmation process.
- View and cancel reservations.
- Manage personal profile information.
- Submit feedback and contact inquiries.

### Administrator Features
- Dedicated administrator dashboard.
- View system statistics and recent reservations.
- Manage customer accounts.
- Manage employee accounts.
- Monitor reservations and customer inquiries.

### Employee Features
- Dedicated employee dashboard.
- Manage vehicle listings and availability.
- View and manage reservations.
- Handle customer inquiries.

## Technologies Used

- **PHP** – Server-side logic and application functionality.
- **Maria Database** – Database management.
- **HTML5** – Website structure.
- **CSS3** – Styling and responsive layouts.
- **JavaScript** – Client-side functionality.
- **PDO** – PHP database connectivity.

## Project Structure

```text
CarCave/
├── admin/                  # Administrator and employee pages
├── about.html              # About the project
├── booking.php             # Booking functionality
├── cars.php                # Vehicle listings
├── car-details.php         # Vehicle details
├── checkout.php            # Checkout process
├── confirmation.php        # Booking confirmation
├── contact.php             # Customer inquiries
├── dashboard.php            # Customer dashboard
├── database.php.example    # Database configuration template
├── database.sql            # Database export file 
├── index.php               # Homepage
├── login.php               # Customer login
├── signup.php              # Customer registration
├── reservations.php        # Customer reservations
├── profile.php             # Customer profile
├── script.js               # JavaScript functionality
├── style.css               # Main stylesheet
└── README.md
```

## Installation and Setup

### Requirements
- PHP
- Any PHP-compatible DBMS
- Apache or another PHP-compatible web server
- PHP PDO MySQL extension

### 1. Clone the Repository

```bash
git clone https://github.com/mShamlol/CarCave.git
cd CarCave
```

### 2. Create the Database

Create a MySQL database named:

```sql
CREATE DATABASE car_cave;
```

The database schema and initial data must also be imported before running the application. The SQL database export is not currently included in this repository.

### 3. Configure Database Credentials

Create your local database configuration file from the provided template:

```bash
cp database.php.example database.php
```

Edit `database.php` and enter your own MySQL credentials:

```php
$host = "localhost";
$dbname = "car_cave";
$username = "your_username";
$password = "your_password";
```

### 4. Run the Application

Place the project in your web server's document root, configure your database, and start Apache and MySQL.
Import the database.sql file and ensure database connectivity is working
Open the website in your browser using your local server address, for example:

```text
http://localhost/CarCave/
```

## Security Notes

- The actual `database.php` configuration file is excluded from Git.

## Project Purpose

CarCave was developed as a web development project to apply practical concepts in server-side programming, database integration, user authentication, and full-stack web application development.

---

**Repository:** [github.com/mShamlol/CarCave](https://github.com/mShamlol/CarCave)
