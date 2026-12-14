# Food Waste Management System (PHP + MySQL)

## Requirements
- Windows
- XAMPP (Apache, MySQL, PHP)
- VS Code
- Git

## Run locally
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the `FoodWasteManagementSystem` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose `database/food_waste_db.sql`, and click **Import**.
6. Copy `config/database.example.php` to `config/database.php`. For default XAMPP, database name is `food_waste_db`, username `root`, password empty. The real `database.php` is ignored by Git so credentials are not pushed.
7. Open `http://localhost/FoodWasteManagementSystem/` in Chrome.
8. Register a normal user and a delivery volunteer.
9. Open `http://localhost/FoodWasteManagementSystem/setup_admin.php` once to create the admin.
10. Admin login: `admin@example.com` / `ChangeMe123!`. Delete `setup_admin.php` immediately and change this password before using the site.

## Test the workflow
1. Log in as a normal user and submit a food donation.
2. Log in as admin and approve the donation.
3. Log in as admin and assign it to a delivery volunteer.
4. Log in as that volunteer and mark it picked up, then delivered.
5. Check My donations to see the status.

## GitHub
Run these commands in the project folder:
```bash
git init
git add .
git commit -m "Initial Food Waste Management System"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/food-waste-management-system.git
git push -u origin main
```
Create an empty GitHub repository first and replace YOUR-USERNAME with your GitHub username.

## Important deployment note
GitHub stores your source code; GitHub Pages does not execute PHP or provide MySQL. Deploy the PHP project to a PHP + MySQL hosting provider. Create a production database there, import the SQL file, update `config/database.php` with the host's database credentials, and upload the PHP files using the host's file manager or SFTP. Never commit production passwords or database credentials to GitHub.

## Security and project scope
This is a beginner learning starter. Before real public use, add CSRF protection, rate limiting, admin password management, request approval actions, server-side authorization checks for every action, food safety/expiry fields, and production-grade secrets management. Use prepared SQL statements and HTTPS. Do not use the sample admin password in production.
