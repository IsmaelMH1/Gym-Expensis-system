# Gym Expenses System

A web system for a gym to record daily expenses, see where the money goes each month and compare it with the month before.

![Overview](docs/overview.png)

## What it does

- **Overview:** this month's spending compared with the same days last month, the last 12 months and the biggest categories
- **Expenses:** every expense grouped by day with a total, like a bank statement. Add, edit, delete, search and filter by category
- **Monthly report:** each category's share, total and change from the month before
- **Export:** CSV files that open in Excel, and a clean page for printing or saving as PDF
- **Accounts:** login with hashed passwords, and protected forms

![Monthly report](docs/monthly.png)

## Built with

PHP (PDO), MySQL, JavaScript and Chart.js. No build step, and it works without an internet connection.

## Run it with XAMPP

You need PHP 7.4 or newer.

1. Put this folder in `C:\xampp\htdocs` and start Apache and MySQL.
2. In phpMyAdmin, create a database named `gym_expenses` and import `database.sql` into it.
3. To try it with invented expenses, import `sample_data.sql` too.
4. Open the folder in the browser, for example `http://localhost/Gym-Expensis-system`, and create your account.

The page that creates an account works only while there are no users, so do step 4 right after putting it online.

## Settings

`config.php` holds the database details, the currency sign and the time zone.
