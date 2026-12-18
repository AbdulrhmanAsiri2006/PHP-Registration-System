# PHP Registration & Login System

A simple user registration and login system built using PHP and MySQL.

## Features

- User registration.
- User login and logout.
- Input validation and sanitization.
- Prepared statements to prevent SQL injection.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Session management.
- Protected dashboard.
- Duplicate username and email detection.

## Technologies Used

- HTML
- CSS
- PHP
- MySQL

## Requirements

To run this project locally, you need:

- XAMPP or another local PHP development environment.
- PHP.
- MySQL.
- A web browser.

## Tree Structure
├── database/
│   └── database.sql
├── Register login app/
│   ├── dashboord.php
│   ├── database.php
│   ├── index.php
│   ├── login_action.php
│   ├── login.php
│   ├── logout.php
│   ├── register_action.php
│   └── style.css
└── README.md


## Installation

1. Clone or download this repository.
2. Place the project folder inside the `htdocs` directory of XAMPP.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import the provided SQL file to create the database and table.
6. Open `database.php` and configure the database connection settings according to your local environment.

## Database Configuration

Before running the project, update the database connection settings in `database.php`:

- Server
- Username
- Password
- Database name
- Port

Make sure these settings match your local MySQL configuration.

## Running the Project

Open your browser and navigate to:

`http://localhost/PHP Register login app/`
