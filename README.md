# Fitness Gym Expenses System

A web system for a gym to record daily expenses, plan a budget for each category and close every month with a clear report.

![Overview](docs/overview.png)

## What it does

- **Overview:** this month's spending against the same days last month and the budget, the last 12 months, the share of each category and the budgets that are almost used
- **Expenses:** every expense grouped by day, with supplier, payment method and note. Add, edit, delete, filter, or search all months at once
- **Budgets:** a monthly plan for each category, marked when it is almost used or over
- **Monthly report:** each category's share, change from the month before and budget, how it was paid, and the biggest suppliers
- **Export:** CSV files that open in Excel, and a clean page for printing or saving as PDF
- **Accounts:** login with hashed passwords, and protected forms

![Budgets](docs/budgets.png)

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

## Coming from an older version

Replace the files and open the system. It adds the new columns and the budgets table by itself, and keeps every expense.

## Settings

`config.php` holds the database details, the currency sign and the time zone.
