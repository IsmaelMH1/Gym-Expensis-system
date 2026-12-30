-- Tables for the Fitness Gym Expenses System.
-- Create a database first (for example gym_expenses), then import this file into it.

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS expenses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  expense_date DATE NOT NULL,
  category VARCHAR(100) NOT NULL,
  paid_to VARCHAR(100) NULL,
  method VARCHAR(20) NULL,
  amount DECIMAL(10,2) NOT NULL,
  note VARCHAR(255) NULL,
  INDEX (expense_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The most the gym plans to spend on a category each month.
CREATE TABLE IF NOT EXISTS budgets (
  category VARCHAR(100) PRIMARY KEY,
  amount DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
