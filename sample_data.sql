-- Invented expenses for the last 12 months, and a budget for each category.
-- Import into an empty database, after database.sql. It adds rows and removes none.

SET @month = DATE_FORMAT(CURDATE(), '%Y-%m-01');
INSERT INTO expenses (expense_date, category, paid_to, method, amount, note)
SELECT day, category, paid_to, method, amount, note FROM (
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 0 DAY) AS day, 'Rent' AS category, 'Cedar Property' AS paid_to, 'Bank transfer' AS method, 1500.00 AS amount, 'Monthly rent' AS note UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 1 DAY), 'Drinks', 'Fresh Corner', 'Cash', 44.01, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 662.62, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 2 DAY), 'Drinks', 'Fresh Corner', 'Cash', 31.86, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 2 DAY), 'Equipment', 'IronWorks Supply', 'Card', 212.52, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 3 DAY), 'Supplements', 'Peak Nutrition', 'Card', 176.40, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 502.35, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 4 DAY), 'Equipment', 'IronWorks Supply', 'Card', 98.43, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 6 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.20, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 7 DAY), 'Cleaning', 'Bright Clean', 'Cash', 30.50, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 7 DAY), 'Drinks', 'Fresh Corner', 'Cash', 34.69, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 8 DAY), 'Drinks', 'Fresh Corner', 'Cash', 26.59, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 13 DAY), 'Marketing', 'Social ads', 'Card', 108.63, 'Printed flyers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 16 DAY), 'Cleaning', 'Bright Clean', 'Cash', 20.54, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 16 DAY), 'Marketing', 'Social ads', 'Card', 69.39, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 667.99, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 34.67, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 18 DAY), 'Supplements', 'Peak Nutrition', 'Card', 182.17, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 486.30, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 20 DAY), 'Cleaning', 'Bright Clean', 'Cash', 45.01, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 20 DAY), 'Drinks', 'Fresh Corner', 'Cash', 39.85, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 20 DAY), 'Maintenance', 'FixPro Services', 'Cash', 69.57, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 21 DAY), 'Cleaning', 'Bright Clean', 'Cash', 35.45, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 24 DAY), 'Electricity', 'City Power', 'Bank transfer', 412.61, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 26 DAY), 'Maintenance', 'FixPro Services', 'Cash', 169.29, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 27 DAY), 'Drinks', 'Fresh Corner', 'Cash', 39.57, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 11 MONTH), INTERVAL 27 DAY), 'Supplements', 'Peak Nutrition', 'Card', 128.24, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 1 DAY), 'Drinks', 'Fresh Corner', 'Cash', 34.19, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 676.84, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 483.28, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 13.28, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 4 DAY), 'Drinks', 'Fresh Corner', 'Cash', 19.56, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 4 DAY), 'Maintenance', 'FixPro Services', 'Cash', 97.01, 'Shower repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 5 DAY), 'Cleaning', 'Bright Clean', 'Cash', 29.26, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 6 DAY), 'Marketing', 'Social ads', 'Card', 60.90, 'Printed flyers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 7 DAY), 'Drinks', 'Fresh Corner', 'Cash', 17.11, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 7 DAY), 'Supplements', 'Peak Nutrition', 'Card', 69.75, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 8 DAY), 'Cleaning', 'Bright Clean', 'Cash', 26.92, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 8 DAY), 'Maintenance', 'FixPro Services', 'Cash', 41.44, 'Cable machine repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 9 DAY), 'Drinks', 'Fresh Corner', 'Cash', 37.63, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 9 DAY), 'Supplements', 'Peak Nutrition', 'Card', 96.40, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 13 DAY), 'Drinks', 'Fresh Corner', 'Cash', 28.38, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 13 DAY), 'Equipment', 'IronWorks Supply', 'Card', 102.75, 'Bench cover' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 13 DAY), 'Marketing', 'Social ads', 'Card', 75.18, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 14 DAY), 'Cleaning', 'Bright Clean', 'Cash', 22.15, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 14 DAY), 'Drinks', 'Fresh Corner', 'Cash', 12.72, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 15 DAY), 'Supplements', 'Peak Nutrition', 'Card', 101.17, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 684.36, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 476.83, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 21 DAY), 'Equipment', 'IronWorks Supply', 'Card', 152.28, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 22 DAY), 'Electricity', 'City Power', 'Bank transfer', 226.30, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 25 DAY), 'Cleaning', 'Bright Clean', 'Cash', 33.08, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 10 MONTH), INTERVAL 26 DAY), 'Cleaning', 'Bright Clean', 'Cash', 21.59, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 662.91, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 2 DAY), 'Cleaning', 'Bright Clean', 'Cash', 18.27, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 3 DAY), 'Cleaning', 'Bright Clean', 'Cash', 28.26, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 3 DAY), 'Marketing', 'Social ads', 'Card', 79.63, 'Printed flyers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 503.81, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 5 DAY), 'Drinks', 'Fresh Corner', 'Cash', 33.30, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 5 DAY), 'Supplements', 'Peak Nutrition', 'Card', 92.27, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 8 DAY), 'Drinks', 'Fresh Corner', 'Cash', 20.66, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 13 DAY), 'Cleaning', 'Bright Clean', 'Cash', 21.56, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 13 DAY), 'Equipment', 'IronWorks Supply', 'Card', 101.46, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 14 DAY), 'Cleaning', 'Bright Clean', 'Cash', 22.02, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 16 DAY), 'Cleaning', 'Bright Clean', 'Cash', 22.91, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 16 DAY), 'Drinks', 'Fresh Corner', 'Cash', 37.54, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 16 DAY), 'Marketing', 'Social ads', 'Card', 43.31, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 659.88, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 17 DAY), 'Supplements', 'Peak Nutrition', 'Card', 172.53, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 18 DAY), 'Drinks', 'Fresh Corner', 'Cash', 22.45, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 18 DAY), 'Maintenance', 'FixPro Services', 'Cash', 159.75, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 510.96, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 19 DAY), 'Supplements', 'Peak Nutrition', 'Card', 149.02, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 20 DAY), 'Cleaning', 'Bright Clean', 'Cash', 38.46, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 20 DAY), 'Drinks', 'Fresh Corner', 'Cash', 21.82, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 20 DAY), 'Maintenance', 'FixPro Services', 'Cash', 157.00, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 21 DAY), 'Electricity', 'City Power', 'Bank transfer', 342.90, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 21 DAY), 'Drinks', 'Fresh Corner', 'Cash', 19.52, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 9 MONTH), INTERVAL 24 DAY), 'Equipment', 'IronWorks Supply', 'Card', 55.77, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 659.21, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 3 DAY), 'Cleaning', 'Bright Clean', 'Cash', 48.62, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 3 DAY), 'Drinks', 'Fresh Corner', 'Cash', 34.38, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 507.69, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 4 DAY), 'Drinks', 'Fresh Corner', 'Cash', 47.01, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 4 DAY), 'Supplements', 'Peak Nutrition', 'Card', 174.54, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 7 DAY), 'Marketing', 'Social ads', 'Card', 80.47, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 8 DAY), 'Supplements', 'Peak Nutrition', 'Card', 196.02, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 9 DAY), 'Drinks', 'Fresh Corner', 'Cash', 36.53, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 11 DAY), 'Cleaning', 'Bright Clean', 'Cash', 50.97, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 11 DAY), 'Drinks', 'Fresh Corner', 'Cash', 21.81, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 11 DAY), 'Maintenance', 'FixPro Services', 'Cash', 85.25, 'Shower repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 12 DAY), 'Cleaning', 'Bright Clean', 'Cash', 48.37, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 13 DAY), 'Maintenance', 'FixPro Services', 'Cash', 143.34, 'Cable machine repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 14 DAY), 'Drinks', 'Fresh Corner', 'Cash', 19.58, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 16 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.71, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 16 DAY), 'Equipment', 'IronWorks Supply', 'Card', 446.37, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 683.32, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 513.54, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 21 DAY), 'Electricity', 'City Power', 'Bank transfer', 464.71, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 21 DAY), 'Drinks', 'Fresh Corner', 'Cash', 21.97, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 21 DAY), 'Marketing', 'Social ads', 'Card', 116.55, 'Printed flyers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 22 DAY), 'Cleaning', 'Bright Clean', 'Cash', 32.82, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 23 DAY), 'Supplements', 'Peak Nutrition', 'Card', 142.70, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 23 DAY), 'Equipment', 'IronWorks Supply', 'Card', 354.43, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 8 MONTH), INTERVAL 25 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.20, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 671.81, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 2 DAY), 'Cleaning', 'Bright Clean', 'Cash', 29.07, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 3 DAY), 'Cleaning', 'Bright Clean', 'Cash', 41.70, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 492.62, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 27.26, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 4 DAY), 'Supplements', 'Peak Nutrition', 'Card', 148.65, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 6 DAY), 'Cleaning', 'Bright Clean', 'Cash', 34.96, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 7 DAY), 'Equipment', 'IronWorks Supply', 'Card', 103.51, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 9 DAY), 'Cleaning', 'Bright Clean', 'Cash', 25.60, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 9 DAY), 'Drinks', 'Fresh Corner', 'Cash', 37.38, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 9 DAY), 'Equipment', 'IronWorks Supply', 'Card', 149.20, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 10 DAY), 'Drinks', 'Fresh Corner', 'Cash', 15.84, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 10 DAY), 'Maintenance', 'FixPro Services', 'Cash', 75.12, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 12 DAY), 'Drinks', 'Fresh Corner', 'Cash', 29.04, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 13 DAY), 'Marketing', 'Social ads', 'Card', 84.48, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 15 DAY), 'Supplements', 'Peak Nutrition', 'Card', 178.35, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 707.99, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 17 DAY), 'Maintenance', 'FixPro Services', 'Cash', 148.99, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 489.90, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 19 DAY), 'Drinks', 'Fresh Corner', 'Cash', 16.04, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 21 DAY), 'Supplements', 'Peak Nutrition', 'Card', 164.94, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 22 DAY), 'Electricity', 'City Power', 'Bank transfer', 389.70, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 22 DAY), 'Drinks', 'Fresh Corner', 'Cash', 23.30, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 23 DAY), 'Cleaning', 'Bright Clean', 'Cash', 24.48, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 23 DAY), 'Drinks', 'Fresh Corner', 'Cash', 42.43, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 7 MONTH), INTERVAL 26 DAY), 'Marketing', 'Social ads', 'Card', 43.77, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 685.77, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 2 DAY), 'Drinks', 'Fresh Corner', 'Cash', 29.79, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 3 DAY), 'Drinks', 'Fresh Corner', 'Cash', 27.91, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 495.97, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 5 DAY), 'Supplements', 'Peak Nutrition', 'Card', 165.21, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 7 DAY), 'Marketing', 'Social ads', 'Card', 51.01, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 11 DAY), 'Cleaning', 'Bright Clean', 'Cash', 30.15, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 11 DAY), 'Drinks', 'Fresh Corner', 'Cash', 19.85, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 12 DAY), 'Drinks', 'Fresh Corner', 'Cash', 26.16, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 15 DAY), 'Cleaning', 'Bright Clean', 'Cash', 17.28, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 15 DAY), 'Drinks', 'Fresh Corner', 'Cash', 18.49, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 16 DAY), 'Supplements', 'Peak Nutrition', 'Card', 159.41, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 689.03, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 19.94, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 17 DAY), 'Drinks', 'Fresh Corner', 'Cash', 33.88, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 17 DAY), 'Supplements', 'Peak Nutrition', 'Card', 121.15, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 521.10, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 19 DAY), 'Cleaning', 'Bright Clean', 'Cash', 37.82, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 19 DAY), 'Equipment', 'IronWorks Supply', 'Card', 145.60, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 20 DAY), 'Electricity', 'City Power', 'Bank transfer', 295.54, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 20 DAY), 'Maintenance', 'FixPro Services', 'Cash', 55.42, 'Shower repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 20 DAY), 'Marketing', 'Social ads', 'Card', 89.68, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 21 DAY), 'Cleaning', 'Bright Clean', 'Cash', 27.49, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 24 DAY), 'Cleaning', 'Bright Clean', 'Cash', 21.08, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 24 DAY), 'Maintenance', 'FixPro Services', 'Cash', 95.11, 'Cable machine repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 6 MONTH), INTERVAL 25 DAY), 'Equipment', 'IronWorks Supply', 'Card', 96.60, 'Bench cover' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 1 DAY), 'Cleaning', 'Bright Clean', 'Cash', 50.84, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 685.02, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 2 DAY), 'Cleaning', 'Bright Clean', 'Cash', 39.92, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 507.64, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 4 DAY), 'Drinks', 'Fresh Corner', 'Cash', 39.12, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 7 DAY), 'Drinks', 'Fresh Corner', 'Cash', 62.02, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 7 DAY), 'Marketing', 'Social ads', 'Card', 125.24, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 8 DAY), 'Supplements', 'Peak Nutrition', 'Card', 191.62, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 10 DAY), 'Maintenance', 'FixPro Services', 'Cash', 102.73, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 11 DAY), 'Drinks', 'Fresh Corner', 'Cash', 51.91, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 12 DAY), 'Supplements', 'Peak Nutrition', 'Card', 225.18, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 13 DAY), 'Cleaning', 'Bright Clean', 'Cash', 24.96, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 14 DAY), 'Drinks', 'Fresh Corner', 'Cash', 21.73, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 16 DAY), 'Drinks', 'Fresh Corner', 'Cash', 30.41, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 696.80, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 37.21, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 17 DAY), 'Drinks', 'Fresh Corner', 'Cash', 32.99, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 17 DAY), 'Marketing', 'Social ads', 'Card', 101.95, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 18 DAY), 'Cleaning', 'Bright Clean', 'Cash', 32.11, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 18 DAY), 'Equipment', 'IronWorks Supply', 'Card', 111.61, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 496.75, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 20 DAY), 'Electricity', 'City Power', 'Bank transfer', 481.19, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 20 DAY), 'Supplements', 'Peak Nutrition', 'Card', 242.68, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 21 DAY), 'Equipment', 'IronWorks Supply', 'Card', 271.00, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 24 DAY), 'Maintenance', 'FixPro Services', 'Cash', 73.12, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 5 MONTH), INTERVAL 26 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.00, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 688.12, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 526.28, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 59.78, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 4 DAY), 'Drinks', 'Fresh Corner', 'Cash', 28.09, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 4 DAY), 'Equipment', 'IronWorks Supply', 'Card', 280.54, 'Bench cover' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 5 DAY), 'Cleaning', 'Bright Clean', 'Cash', 53.45, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 7 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.23, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 7 DAY), 'Drinks', 'Fresh Corner', 'Cash', 54.15, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 7 DAY), 'Marketing', 'Social ads', 'Card', 114.39, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 11 DAY), 'Maintenance', 'FixPro Services', 'Cash', 94.59, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 12 DAY), 'Drinks', 'Fresh Corner', 'Cash', 47.53, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 14 DAY), 'Marketing', 'Social ads', 'Card', 117.63, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 714.95, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 17 DAY), 'Supplements', 'Peak Nutrition', 'Card', 209.58, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 529.68, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 19 DAY), 'Drinks', 'Fresh Corner', 'Cash', 64.10, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 19 DAY), 'Supplements', 'Peak Nutrition', 'Card', 162.00, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 20 DAY), 'Supplements', 'Peak Nutrition', 'Card', 160.08, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 22 DAY), 'Electricity', 'City Power', 'Bank transfer', 533.00, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 22 DAY), 'Drinks', 'Fresh Corner', 'Cash', 46.49, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 23 DAY), 'Drinks', 'Fresh Corner', 'Cash', 24.18, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 23 DAY), 'Maintenance', 'FixPro Services', 'Cash', 101.97, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 25 DAY), 'Cleaning', 'Bright Clean', 'Cash', 57.57, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 26 DAY), 'Cleaning', 'Bright Clean', 'Cash', 46.29, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 26 DAY), 'Equipment', 'IronWorks Supply', 'Card', 522.08, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 4 MONTH), INTERVAL 27 DAY), 'Cleaning', 'Bright Clean', 'Cash', 32.92, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 1 DAY), 'Cleaning', 'Bright Clean', 'Cash', 48.05, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 725.87, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 2 DAY), 'Supplements', 'Peak Nutrition', 'Card', 227.50, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 516.99, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 37.93, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 5 DAY), 'Drinks', 'Fresh Corner', 'Cash', 48.73, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 6 DAY), 'Cleaning', 'Bright Clean', 'Cash', 35.89, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 7 DAY), 'Maintenance', 'FixPro Services', 'Cash', 73.04, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 8 DAY), 'Supplements', 'Peak Nutrition', 'Card', 144.53, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 8 DAY), 'Marketing', 'Social ads', 'Card', 64.75, 'Printed flyers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 9 DAY), 'Supplements', 'Peak Nutrition', 'Card', 190.90, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 11 DAY), 'Cleaning', 'Bright Clean', 'Cash', 45.29, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 11 DAY), 'Drinks', 'Fresh Corner', 'Cash', 34.20, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 12 DAY), 'Drinks', 'Fresh Corner', 'Cash', 25.31, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 13 DAY), 'Drinks', 'Fresh Corner', 'Cash', 30.01, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 14 DAY), 'Equipment', 'IronWorks Supply', 'Card', 264.13, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 690.60, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 28.85, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 18 DAY), 'Drinks', 'Fresh Corner', 'Cash', 18.30, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 527.61, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 19 DAY), 'Maintenance', 'FixPro Services', 'Cash', 158.31, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 20 DAY), 'Cleaning', 'Bright Clean', 'Cash', 43.40, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 23 DAY), 'Electricity', 'City Power', 'Bank transfer', 469.92, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 24 DAY), 'Marketing', 'Social ads', 'Card', 84.16, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 26 DAY), 'Equipment', 'IronWorks Supply', 'Card', 90.11, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 3 MONTH), INTERVAL 27 DAY), 'Drinks', 'Fresh Corner', 'Cash', 57.72, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 720.81, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 2 DAY), 'Supplements', 'Peak Nutrition', 'Card', 137.02, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 513.54, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 29.37, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 6 DAY), 'Supplements', 'Peak Nutrition', 'Card', 134.92, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 10 DAY), 'Drinks', 'Fresh Corner', 'Cash', 28.13, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 13 DAY), 'Drinks', 'Fresh Corner', 'Cash', 32.22, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 14 DAY), 'Cleaning', 'Bright Clean', 'Cash', 32.21, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 14 DAY), 'Drinks', 'Fresh Corner', 'Cash', 34.91, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 15 DAY), 'Equipment', 'IronWorks Supply', 'Card', 140.83, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 686.66, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 27.80, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 17 DAY), 'Drinks', 'Fresh Corner', 'Cash', 38.48, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 514.18, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 19 DAY), 'Cleaning', 'Bright Clean', 'Cash', 27.79, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 20 DAY), 'Drinks', 'Fresh Corner', 'Cash', 25.72, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 20 DAY), 'Maintenance', 'FixPro Services', 'Cash', 176.08, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 21 DAY), 'Cleaning', 'Bright Clean', 'Cash', 40.48, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 21 DAY), 'Supplements', 'Peak Nutrition', 'Card', 174.69, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 22 DAY), 'Electricity', 'City Power', 'Bank transfer', 362.77, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 24 DAY), 'Marketing', 'Social ads', 'Card', 100.02, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 25 DAY), 'Maintenance', 'FixPro Services', 'Cash', 156.95, 'Shower repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 25 DAY), 'Equipment', 'IronWorks Supply', 'Card', 65.78, 'Dumbbells, 20 kg pair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 26 DAY), 'Drinks', 'Fresh Corner', 'Cash', 42.26, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 26 DAY), 'Marketing', 'Social ads', 'Card', 104.70, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 2 MONTH), INTERVAL 27 DAY), 'Cleaning', 'Bright Clean', 'Cash', 28.97, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 723.80, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 2 DAY), 'Supplements', 'Peak Nutrition', 'Card', 198.72, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 531.20, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 4 DAY), 'Cleaning', 'Bright Clean', 'Cash', 26.04, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 5 DAY), 'Cleaning', 'Bright Clean', 'Cash', 36.54, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 5 DAY), 'Maintenance', 'FixPro Services', 'Cash', 152.21, 'Treadmill belt' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 7 DAY), 'Supplements', 'Peak Nutrition', 'Card', 149.88, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 7 DAY), 'Marketing', 'Social ads', 'Card', 76.10, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 9 DAY), 'Drinks', 'Fresh Corner', 'Cash', 30.62, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 9 DAY), 'Maintenance', 'FixPro Services', 'Cash', 186.55, 'Shower repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 9 DAY), 'Equipment', 'IronWorks Supply', 'Card', 206.24, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 10 DAY), 'Drinks', 'Fresh Corner', 'Cash', 50.02, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 11 DAY), 'Marketing', 'Social ads', 'Card', 58.61, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 12 DAY), 'Cleaning', 'Bright Clean', 'Cash', 42.66, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 12 DAY), 'Drinks', 'Fresh Corner', 'Cash', 44.31, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 15 DAY), 'Cleaning', 'Bright Clean', 'Cash', 33.50, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 697.42, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 17 DAY), 'Cleaning', 'Bright Clean', 'Cash', 53.08, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 17 DAY), 'Drinks', 'Fresh Corner', 'Cash', 30.92, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 524.83, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 19 DAY), 'Equipment', 'IronWorks Supply', 'Card', 174.78, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 20 DAY), 'Drinks', 'Fresh Corner', 'Cash', 27.13, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 21 DAY), 'Electricity', 'City Power', 'Bank transfer', 491.04, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 22 DAY), 'Supplements', 'Peak Nutrition', 'Card', 116.53, 'Protein powder, 12 tubs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 27 DAY), 'Cleaning', 'Bright Clean', 'Cash', 29.32, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 1 MONTH), INTERVAL 27 DAY), 'Drinks', 'Fresh Corner', 'Cash', 40.48, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 0 DAY), 'Rent', 'Cedar Property', 'Bank transfer', 1500.00, 'Monthly rent' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 1 DAY), 'Internet', 'Northline Internet', 'Card', 45.00, 'Fibre line, monthly' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 1 DAY), 'Marketing', 'Social ads', 'Card', 93.18, 'New member offer' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 2 DAY), 'Staff', 'Gym team', 'Bank transfer', 739.96, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 4 DAY), 'Staff', 'Gym team', 'Bank transfer', 542.66, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 5 DAY), 'Cleaning', 'Bright Clean', 'Cash', 38.71, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 8 DAY), 'Supplements', 'Peak Nutrition', 'Card', 190.31, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 9 DAY), 'Cleaning', 'Bright Clean', 'Cash', 27.88, 'Floor cleaner' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 10 DAY), 'Drinks', 'Fresh Corner', 'Cash', 48.67, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 12 DAY), 'Cleaning', 'Bright Clean', 'Cash', 31.96, 'Mirror and glass cleaning' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 12 DAY), 'Supplements', 'Peak Nutrition', 'Card', 212.41, 'Creatine and vitamins' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 12 DAY), 'Equipment', 'IronWorks Supply', 'Card', 106.43, 'Resistance bands' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 12 DAY), 'Marketing', 'Social ads', 'Card', 71.58, 'Instagram campaign' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 13 DAY), 'Cleaning', 'Bright Clean', 'Cash', 36.52, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 15 DAY), 'Drinks', 'Fresh Corner', 'Cash', 19.98, 'Water bottles, 10 packs' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 16 DAY), 'Drinks', 'Fresh Corner', 'Cash', 52.02, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 16 DAY), 'Equipment', 'IronWorks Supply', 'Card', 80.15, 'Yoga mats, 15 pieces' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 17 DAY), 'Staff', 'Gym team', 'Bank transfer', 720.65, 'Trainers' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 19 DAY), 'Staff', 'Gym team', 'Bank transfer', 543.27, 'Reception team' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 19 DAY), 'Drinks', 'Fresh Corner', 'Cash', 20.20, 'Juice bar fruit' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 21 DAY), 'Electricity', 'City Power', 'Bank transfer', 387.38, 'Monthly bill' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 21 DAY), 'Maintenance', 'FixPro Services', 'Cash', 190.12, 'Air conditioner service' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 22 DAY), 'Drinks', 'Fresh Corner', 'Cash', 36.05, 'Coffee beans' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 22 DAY), 'Supplements', 'Peak Nutrition', 'Card', 188.26, 'Protein bars, 6 boxes' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 23 DAY), 'Maintenance', 'FixPro Services', 'Cash', 134.97, 'Cable machine repair' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 24 DAY), 'Cleaning', 'Bright Clean', 'Cash', 45.32, 'Towel laundry' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 27 DAY), 'Cleaning', 'Bright Clean', 'Cash', 35.43, 'Paper and soap' UNION ALL
  SELECT DATE_ADD(DATE_SUB(@month, INTERVAL 0 MONTH), INTERVAL 27 DAY), 'Drinks', 'Fresh Corner', 'Cash', 29.64, 'Water bottles, 10 packs'
) AS sample
WHERE day <= CURDATE();

INSERT IGNORE INTO budgets (category, amount) VALUES
  ('Staff', 2600.00),
  ('Rent', 1500.00),
  ('Supplements', 560.00),
  ('Electricity', 420.00),
  ('Equipment', 350.00),
  ('Maintenance', 280.00),
  ('Cleaning', 250.00),
  ('Drinks', 230.00),
  ('Marketing', 170.00),
  ('Internet', 45.00);
