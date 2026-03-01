# Fatwa Guide - PHP Application Setup

Welcome! This is the converted, functional PHP version of the Fatwa Guide application.
The HTML files have been refactored into PHP views, connected to a MySQL Database via PDO, and routed centrally through `index.php`.

## How to Run This Application Locally

Follow these exact steps to get the application running on your computer.

### Step 1: Install a Local Server (Required)
Since this is now a PHP application, you **cannot** just open the files in Chrome anymore.
1. Download **XAMPP** from https://www.apachefriends.org/ or **Laragon** from https://laragon.org/.
2. Install it on your computer (usually installs to `C:\xampp` or `C:\laragon`).

### Step 2: Move the Files
1. Copy the entire `php-app` folder.
2. If using **XAMPP**: Paste it inside `C:\xampp\htdocs\` (so the path is `C:\xampp\htdocs\php-app`).
3. If using **Laragon**: Paste it inside `C:\laragon\www\` (so the path is `C:\laragon\www\php-app`).

### Step 3: Start the Server
1. Open XAMPP Control Panel (or Laragon).
2. Start the **Apache** service.
3. Start the **MySQL** service.

### Step 4: Setup the Database
1. Open your browser and go to: `http://localhost/phpmyadmin/`
2. Click the **Import** tab at the top.
3. Click "Choose File" and select the `database.sql` file located inside the `php-app` folder.
4. Click the "Import" or "Go" button at the very bottom. This will create the `fatwa_guide` database and all necessary tables.

### Step 5: Test the Live Application!
1. Open your browser and go to: `http://localhost/php-app/`
2. You will see the Home Page load through the PHP router!

---

## Folder Structure

- `index.php` -> The central router. All traffic goes through here.
- `config.php` -> Database connection and settings (`APP_URL`, `DB_USER`, etc.). Update passwords here if needed for Production.
- `database.sql` -> The database schema.
- `views/` -> Contains all the visual pages (`home.php`, `ask-question.php`, `admin-dashboard.php`, etc.).
- `backend/` -> Contains the backend PHP logic scripts.
  - `process-question.php` -> Saves form submissions to the DB.
  - `ai-drafter.php` -> Mocks the LLM API integration.

## Troubleshooting
- **Database Connection Failed?** Check the `config.php` file and make sure the `DB_USER` (usually `root`) and `DB_PASS` (usually empty `''` on localhost) are correct for your XAMPP installation.
- **Pages Not Loading properly?** Ensure the `$base_path` variable inside `index.php` matches the exact folder name you put inside `htdocs`. If you renamed the folder, update the variable!
